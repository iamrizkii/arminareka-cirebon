<?php

namespace Database\Seeders;

use App\Models\Legality;
use Illuminate\Database\Seeder;

class LegalitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Izin Resmi PPIU Kementerian Agama RI',
                'number_year' => 'Keputusan Menteri Agama RI Nomor U.511 Tahun 2021',
                'issued_date' => '08 November 2021',
                'description' => 'PT. Arminareka Perdana terdaftar resmi sebagai Penyelenggara Perjalanan Ibadah Umrah (PPIU) dengan Direktur Utama Ir. Hj. Darnely Guril Darmi, M.Sc. Kantor Pusat: Gedung Menara Salemba Lt. 5, Jl. Salemba Raya No. 5, Senen, Jakarta Pusat.',
                'badge_text' => 'Izin Resmi Kemenag RI',
                'icon_name' => 'shield-check',
                'file_path' => 'uploads/legalities/sk-ppiu-armina-2021.pdf',
                'sort_order' => 1,
            ],
            [
                'title' => 'Komitmen 5 Pasti Umroh Kemenag',
                'number_year' => 'Pasti Travel • Jadwal • Terbang • Hotel • Visa',
                'issued_date' => 'Standar Mutu Arminareka',
                'description' => 'Memenuhi 5 prinsip kepastian ibadah: Pasti Travelnya Berizin, Pasti Jadwalnya, Pasti Tiket & Maskapainya, Pasti Hotelnya Dekat Masjid, dan Pasti Visanya Resmi.',
                'badge_text' => '5 Pasti Umroh',
                'icon_name' => 'badge-check',
                'file_path' => null,
                'sort_order' => 2,
            ],
            [
                'title' => 'Berpengalaman Sejak Tahun 1990 (36+ Tahun)',
                'number_year' => 'Rekam Jejak Lebih dari 3 Dekade',
                'issued_date' => 'Berdiri Sejak 1990',
                'description' => 'Salah satu biro perjalanan Umroh & Haji Khusus tertua dan terbesar di Indonesia dengan rekam jejak memberangkatkan ratusan ribu jamaah tanpa pernah gagal berangkat.',
                'badge_text' => 'Sejak 1990',
                'icon_name' => 'award',
                'file_path' => null,
                'sort_order' => 3,
            ],
            [
                'title' => 'Cabang Resmi 008 — Team Al-Hikmah Cirebon',
                'number_year' => 'PIC Resmi: Ibu Herlinah, S.Sos',
                'issued_date' => 'Layanan Wilayah Cirebon & Sekitarnya',
                'description' => 'Pelayanan konsultasi tatap muka, pengurusan paspor & manasik, serta pengantaran perlengkapan jamaah langsung dari kantor perwakilan Sumber, Kab. Cirebon.',
                'badge_text' => 'Cabang Resmi Cirebon',
                'icon_name' => 'map-pin',
                'file_path' => null,
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            Legality::query()->updateOrCreate(
                ['title' => $item['title']],
                array_merge(['is_active' => true], $item)
            );
        }
    }
}
