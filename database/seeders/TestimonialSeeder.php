<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'H. Ahmad Fauzi & Keluarga',
                'program_label' => 'Jamaah Umroh 12 Hari Paket Mina — Sumber, Cirebon',
                'rating' => 5,
                'quote' => 'Alhamdulillah perjalanan umroh keluarga kami bersama Ibu Herlinah sangat nyaman. Hotel benar-benar dekat pelataran masjid, makanan cocok di lidah, dan pembimbingnya sabar mendampingi orang tua kami.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Hj. Siti Aminah',
                'program_label' => 'Jamaah Umroh Syawal — Kab. Cirebon',
                'rating' => 5,
                'quote' => 'Dari mulai pendaftaran DP, pengurusan dokumen, perlengkapan koper, sampai pulang lagi ke Cirebon semuanya jelas dan amanah. Tidak ada biaya tambahan mendadak sesuai janji.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Bpk. Dedi Kurniawan',
                'program_label' => 'Jamaah Umroh Ramadhan — Kota Cirebon',
                'rating' => 5,
                'quote' => 'Berangkat umroh saat Ramadhan bersama Team Al-Hikmah pengalaman spiritual yang luar biasa. Maskapai direct sangat membantu kami tidak kelelahan di perjalanan.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Ibu Ratna Sari & Suami',
                'program_label' => 'Program Voucher DP Umroh — Kuningan / Cirebon',
                'rating' => 5,
                'quote' => 'Awalnya kami niat dulu lewat Voucher DP Rp 3,5 Juta dan menabung bertahap. Alhamdulillah dimudahkan Allah bisa berangkat bersama rombongan Arminareka Cabang 008.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Drs. H. Maman Abdurahman',
                'program_label' => 'Jamaah Umroh Plus Turkiye — Majalengka / Cirebon',
                'rating' => 5,
                'quote' => 'Pelayanan luar biasa, jadwal ibadah tertata rapi, hotel di Makkah, Madinah, hingga Istanbul semuanya memuaskan. Rekomendasi terbaik untuk warga Ciayumajakuning.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Ibu Nurhayati',
                'program_label' => 'Jamaah Umroh Milad — Plered, Cirebon',
                'rating' => 5,
                'quote' => 'Saya berangkat sendiri tapi terasa seperti bersama keluarga besar sendiri. Pembimbing Ibu Herlinah sangat perhatian memastikan seluruh jamaah sehat dan khusyuk beribadah.',
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::query()->updateOrCreate(
                ['name' => $item['name'], 'program_label' => $item['program_label']],
                array_merge(['is_active' => true], $item)
            );
        }
    }
}
