<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Legality;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\PublicUpload;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PublicAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_renders_seeded_content_and_owner_rules(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Arminareka Perdana Cirebon');
        $response->assertSee('Cabang 008 • Team Al-Hikmah Cirebon');
        $response->assertDontSee('Team Ar Rahman');
        $response->assertDontSee('Ar-Rahman');
        $response->assertSee('Herlinah, S.Sos');
        $response->assertSee('6285320515551');
        $response->assertSee('U.511 Tahun 2021');
        $response->assertSee('Cek Jadwal Keberangkatan (via WA)');
        $response->assertSee('grid-cols-2 lg:grid-cols-3', false);
        $response->assertSee('id="floatingBottomNav"', false);
        $response->assertSee('lg:hidden bg-white/95', false);
        $response->assertSee('Umroh 12 Hari Paket Mina (Umroh Serasa Haji)');
        $response->assertSeeInOrder([
            'Umroh Milad Arminareka (Arofa B, Mina & Muzdalifah)',
            'Umroh Syawal (9 Hari)',
            'Umroh Ramadhan Lailatul Qodar (16 Hari)',
            'Program Voucher DP Umroh Rp 3,5 Juta & Haji Plus Rp 5 Juta',
            'Harga Paket Anak & Bayi Periode 1448 H',
            'Promo Spesial Diskon Haji Plus USD 200',
            'Koper & Perlengkapan Lengkap Jamaah Umroh',
        ], false);
        $response->assertSee('uploads/gallery/photos/galeri-jamaah-13.jpeg');
        $response->assertSee('uploads/gallery/photos/galeri-jamaah-14.jpeg');
        $response->assertSee('uploads/gallery/videos/video-dokumentasi-07.mp4');
        $response->assertSee('Galeri Foto & Video Perjalanan Ibadah', false);
        $response->assertSee('id="heroTypingText"', false);
        $response->assertSee('id="heroSlideshow"', false);
        $response->assertSee('uploads/slides/1.mp4');
        $response->assertSee('uploads/slides/2.jpg');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/packages')->assertRedirect('/admin/login');
        $this->get('/admin/settings')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/admin/login', [
            'email' => 'admin@arminarekacirebon.id',
            'password' => 'AdminArmina2026!',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Dashboard Ringkasan');

        $this->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    public function test_admin_crud_packages_works_and_cleans_up_files(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        $fakePoster = UploadedFile::fake()->image('poster-test.jpg', 600, 800);

        $this->post('/admin/packages', [
            'title' => 'Paket Umroh Uji Coba',
            'category' => 'Umroh Reguler',
            'badge' => 'Terbaru',
            'poster' => $fakePoster,
            'duration' => '9 Hari',
            'airline' => 'Garuda Indonesia',
            'hotel_makkah' => 'Makkah Tower',
            'hotel_madinah' => 'Dallah Taibah',
            'starting_price' => 38000000,
            'price_quad' => 'Rp 38.000.000',
            'facilities' => 'Hotel dekat masjid tanpa tanggal keberangkatan.',
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect('/admin/packages');

        $package = Package::query()->where('title', 'Paket Umroh Uji Coba')->firstOrFail();
        $this->assertFileExists(public_path($package->poster_path));

        $this->put("/admin/packages/{$package->id}", [
            'title' => 'Paket Umroh Uji Coba Update',
            'category' => 'Umroh Plus',
            'duration' => '12 Hari',
            'is_active' => '1',
            'sort_order' => 2,
        ])->assertRedirect('/admin/packages');

        $package->refresh();
        $this->assertSame('Paket Umroh Uji Coba Update', $package->title);
        $this->assertSame('Umroh Plus', $package->category);

        $this->patch("/admin/packages/{$package->id}/toggle")->assertRedirect();
        $this->assertFalse($package->fresh()->is_active);

        $posterPath = $package->poster_path;
        $this->delete("/admin/packages/{$package->id}")->assertRedirect('/admin/packages');
        $this->assertDatabaseMissing('packages', ['id' => $package->id]);
        $this->assertFileDoesNotExist(public_path($posterPath));
    }

    public function test_admin_crud_galleries_testimonials_legalities_and_settings(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        // Gallery photo CRUD
        $fakePhoto = UploadedFile::fake()->image('galeri-test.jpg', 800, 600);
        $this->post('/admin/galleries', [
            'title' => 'Foto Uji Coba',
            'type' => 'photo',
            'media_file' => $fakePhoto,
            'caption' => 'Caption uji coba',
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect('/admin/galleries');

        $gallery = Gallery::query()->where('title', 'Foto Uji Coba')->firstOrFail();
        $this->assertFileExists(public_path($gallery->file_path));
        $galleryPath = $gallery->file_path;
        $this->delete("/admin/galleries/{$gallery->id}")->assertRedirect('/admin/galleries');
        $this->assertFileDoesNotExist(public_path($galleryPath));

        // Testimonial CRUD
        $this->post('/admin/testimonials', [
            'name' => 'Jamaah Test',
            'program_label' => 'Umroh Syawal',
            'rating' => 5,
            'quote' => 'Pelayanan sangat memuaskan.',
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect('/admin/testimonials');

        $testimonial = Testimonial::query()->where('name', 'Jamaah Test')->firstOrFail();
        $this->put("/admin/testimonials/{$testimonial->id}", [
            'name' => 'Jamaah Test Edited',
            'rating' => 4,
            'quote' => 'Sangat baik.',
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect('/admin/testimonials');
        $this->assertSame('Jamaah Test Edited', $testimonial->fresh()->name);
        $this->delete("/admin/testimonials/{$testimonial->id}")->assertRedirect('/admin/testimonials');

        // Legality CRUD
        $this->post('/admin/legalities', [
            'title' => 'Izin Uji Coba',
            'number_year' => 'No. 123/2026',
            'description' => 'Dokumen resmi.',
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect('/admin/legalities');
        $legality = Legality::query()->where('title', 'Izin Uji Coba')->firstOrFail();
        $this->delete("/admin/legalities/{$legality->id}")->assertRedirect('/admin/legalities');

        // Site Settings update (including Google Maps coordinates)
        $this->put('/admin/settings', [
            'company_name' => 'Arminareka Perdana Cirebon',
            'pic_name' => 'Herlinah, S.Sos',
            'hero_title_part1' => 'Wujudkan Niat Suci Menuju',
            'hero_title_highlight' => 'Baitullah',
            'hero_subtitle' => 'Subtitle baru',
            'whatsapp_number' => '6285320515551',
            'whatsapp_display' => '0853-2051-5551',
            'office_address' => 'Jln. Pangeran Kejaksan No. 5 Cirebon',
            'maps_lat' => '-6.7645000',
            'maps_lng' => '108.4857000',
        ])->assertRedirect();

        $map = SiteSetting::getAllMap();
        $this->assertSame('-6.7645000', $map['maps_lat']);
        $this->assertSame('Jln. Pangeran Kejaksan No. 5 Cirebon', $map['office_address']);
    }

    public function test_public_upload_delete_ignores_paths_outside_uploads(): void
    {
        PublicUpload::delete('../.env');
        $this->assertFileExists(base_path('.env'));
    }
}
