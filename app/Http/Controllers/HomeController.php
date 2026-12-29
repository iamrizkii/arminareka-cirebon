<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Legality;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::getAllMap();
        $packages = Package::query()->active()->orderedByPrice()->get();
        $availableCategories = $packages->pluck('category')->unique();
        $categories = collect(Package::CATEGORIES)
            ->filter(fn (string $category) => $availableCategories->contains($category))
            ->merge($availableCategories->diff(Package::CATEGORIES))
            ->values();

        $galleries = Gallery::query()->active()->ordered()->get();
        $photos = $galleries->where('type', 'photo')->values();
        $videos = $galleries->where('type', 'video')->values();

        $testimonials = Testimonial::query()->active()->ordered()->get();
        $legalities = Legality::query()->active()->ordered()->get();
        $heroSlides = $this->loadHeroSlides();
        $educationItems = $this->loadEducationItems();
        $educationCategories = collect($educationItems)->pluck('category')->unique()->values();

        $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '6285320515551');
        $defaultWaUrl = 'https://wa.me/'.$waNumber.'?text='.rawurlencode(
            "Assalamu'alaikum Ibu Herlinah, saya ingin konsultasi gratis mengenai paket Umroh / Haji Plus Arminareka Perdana Cirebon."
        );

        return view('home', compact(
            'settings',
            'packages',
            'categories',
            'photos',
            'videos',
            'testimonials',
            'legalities',
            'heroSlides',
            'educationItems',
            'educationCategories',
            'waNumber',
            'defaultWaUrl'
        ));
    }

    private function loadHeroSlides(): array
    {
        $slideDir = public_path('uploads/slides');
        if (! File::isDirectory($slideDir)) {
            return [];
        }

        $allowedImages = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedVideos = ['mp4', 'webm', 'mov'];

        $files = collect(File::files($slideDir))
            ->sortBy(fn ($file) => $file->getFilename(), SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $slides = [];
        $firstImagePath = null;

        foreach ($files as $file) {
            $ext = strtolower($file->getExtension());
            $path = 'uploads/slides/'.$file->getFilename();

            if (in_array($ext, $allowedImages, true)) {
                $firstImagePath ??= $path;
                $slides[] = ['type' => 'image', 'path' => $path];
            } elseif (in_array($ext, $allowedVideos, true)) {
                $slides[] = ['type' => 'video', 'path' => $path];
            }
        }

        foreach ($slides as &$slide) {
            if ($slide['type'] === 'video' && $firstImagePath) {
                $slide['poster'] = $firstImagePath;
            }
        }

        return $slides;
    }

    private function loadEducationItems(): array
    {
        return [
            [
                'title' => 'Kota Mekkah',
                'category' => 'Kota Makkah',
                'image' => 'uploads/education/kota-mekkah.jpeg',
                'description' => 'Kota suci penuh sejarah tempat lahirnya Islam. Menggapai keberkahan di Tanah Suci bersama Arminareka Perdana.',
            ],
            [
                'title' => 'Masjidil Haram',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/masjidil-haram.jpeg',
                'description' => 'Pusat ibadah umat Islam di seluruh dunia yang berada di jantung Kota Makkah Al-Mukarramah.',
            ],
            [
                'title' => 'Hajar Aswad',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/hajar-aswad.jpeg',
                'description' => 'Batu mulia berwarna hitam yang berada di sudut Ka\'bah. Disunnahkan untuk mencium atau menyentuhnya ketika thawaf, sesuai kemampuan.',
            ],
            [
                'title' => 'Multazam',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/multazam.jpeg',
                'description' => 'Area di antara Hajar Aswad dan pintu Ka\'bah yang merupakan tempat mustajab untuk berdoa.',
            ],
            [
                'title' => 'Maqom Ibrahim',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/maqom-ibrahim.jpeg',
                'description' => 'Tempat berdirinya Nabi Ibrahim AS saat membangun Ka\'bah.',
            ],
            [
                'title' => 'Hijr Ismail',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/hijr-ismail.jpeg',
                'description' => 'Area berbentuk setengah lingkaran di sisi utara Ka\'bah. Area ini termasuk bagian dari bangunan Ka\'bah.',
            ],
            [
                'title' => 'Talang Emas',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/talang-emas.jpeg',
                'description' => 'Saluran pembuangan air hujan di atap Ka\'bah, terbuat dari emas murni dengan ukiran kaligrafi yang indah.',
            ],
            [
                'title' => 'Bukit Shafa',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/bukit-shafa.jpeg',
                'description' => 'Salah satu bukit di Masjidil Haram yang menjadi titik awal dimulainya sa\'i, yaitu berjalan bolak-balik antara Bukit Shafa dan Marwah.',
            ],
            [
                'title' => 'Bukit Marwah',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/bukit-marwah.jpeg',
                'description' => 'Bukit di Masjidil Haram yang menjadi titik akhir ibadah sa\'i, yaitu berjalan bolak-balik antara Bukit Shafa dan Marwah sebanyak 7 kali.',
            ],
            [
                'title' => 'Mas\'a',
                'category' => 'Masjidil Haram',
                'image' => 'uploads/education/masa.jpeg',
                'description' => 'Area ibadah berjalan kaki bolak-balik antara Bukit Shafa dan Bukit Marwah sebanyak 7 kali sebagai bagian dari rangkaian ibadah Umroh.',
            ],
            [
                'title' => 'Muzdalifah',
                'category' => 'Kota Makkah',
                'image' => 'uploads/education/muzdalifah.jpeg',
                'description' => 'Tempat bermabit (bermalam sejenak) setelah wukuf di Arafah untuk mengumpulkan batu kerikil sebagai persiapan melontar jumrah di Mina.',
            ],
            [
                'title' => 'Mina',
                'category' => 'Kota Makkah',
                'image' => 'uploads/education/mina.jpeg',
                'description' => 'Kawasan di Makkah yang menjadi tempat bermalam (mabit) bagi jamaah haji pada tanggal 8, 9, dan 10 Dzulhijjah, serta lokasi pelaksanaan lempar jumrah.',
            ],
            [
                'title' => 'Jabal Rahmah',
                'category' => 'Kota Makkah',
                'image' => 'uploads/education/jabal-rahmah.jpeg',
                'description' => 'Bukit bersejarah di Arafah, tempat pertemuan Nabi Adam AS dan Siti Hawa setelah diturunkan ke bumi.',
            ],
            [
                'title' => 'Jabal Tsur',
                'category' => 'Kota Makkah',
                'image' => 'uploads/education/jabal-tsur.jpeg',
                'description' => 'Bukit bersejarah yang memiliki Gua Tsur, tempat Rasulullah SAW bersama Abu Bakar Ash-Shiddiq bersembunyi dari kejaran kaum Quraisy saat hijrah ke Madinah.',
            ],
        ];
    }
}
