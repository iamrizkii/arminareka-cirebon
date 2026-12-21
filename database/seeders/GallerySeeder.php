<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Photos (terbaru ditampilkan paling depan)
            [
                'title' => 'Umroh Keluarga di Pelataran Masjid Nabawi',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-13.jpeg',
                'caption' => 'Kebahagiaan keluarga jamaah Arminareka Perdana Cirebon berfoto dengan latar Kubah Hijau Masjid Nabawi, Madinah.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Kebersamaan Jamaah Berseragam Arminareka',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-14.jpeg',
                'caption' => 'Momen ziarah penuh kehangatan jamaah keluarga dengan seragam biru resmi Arminareka Perdana di Tanah Suci.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Gerakan Umroh Bersama 433 Jamaah Team Al-Hikmah',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-01.jpeg',
                'caption' => 'Kebersamaan rombongan besar Team Al-Hikmah Cirebon dipimpin Ibu Herlinah, S.Sos saat ziarah kebun kurma Madinah.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Kekhusyukan Jamaah di Pelataran Masjid Nabawi',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-02.jpeg',
                'caption' => 'Momen persiapan ibadah rombongan jamaah Arminareka Perdana Cirebon di Tanah Suci.',
                'sort_order' => 4,
            ],
            [
                'title' => 'Kebersamaan Jamaah Team Al-Hikmah Cirebon',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-03.jpeg',
                'caption' => 'Foto bersama jamaah dengan seragam kebanggaan Arminareka Perdana yang kompak dan penuh kekeluargaan.',
                'sort_order' => 5,
            ],
            [
                'title' => 'Munajat Langsung di Depan Ka\'bah Baitullah',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-04.jpeg',
                'caption' => 'Momen haru jamaah saat thawaf dan berdoa langsung di sisi Ka\'bah Al-Musyarrafah.',
                'sort_order' => 6,
            ],
            [
                'title' => 'Ziarah Kota Madinah Al-Munawwarah',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-05.jpeg',
                'caption' => 'Pendampingan penuh tour leader & pembimbing selama rangkaian city tour sejarah Islam.',
                'sort_order' => 7,
            ],
            [
                'title' => 'Rombongan Umroh Syawal Team Al-Hikmah Cirebon',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-06.jpeg',
                'caption' => 'Jamaah Umroh Syawal 12 Hari bersama pembimbing Ibu Herlinah, S.Sos.',
                'sort_order' => 8,
            ],
            [
                'title' => 'Persiapan Thawaf & Sa\'i di Masjidil Haram',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-07.jpeg',
                'caption' => 'Jamaah berpakaian ihram siap melaksanakan rangkaian rukun umroh dengan tertib dan aman.',
                'sort_order' => 9,
            ],
            [
                'title' => 'Umroh Safar Team Al-Hikmah Cirebon',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-08.jpeg',
                'caption' => 'Suasana ceria rombongan jamaah Umroh Safar didampingi langsung oleh Ibu Herlinah, S.Sos.',
                'sort_order' => 10,
            ],
            [
                'title' => 'Lobby Hotel Dallah Taibah Ring 1 Madinah',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-09.jpeg',
                'caption' => 'Akomodasi hotel nyaman dekat Masjid Nabawi sehingga memudahkan jamaah lansia maupun keluarga.',
                'sort_order' => 11,
            ],
            [
                'title' => 'Keberangkatan & Kebersamaan Jamaah',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-10.jpeg',
                'caption' => 'Pelayanan terkoordinasi dari keberangkatan hingga kembali ke tanah air.',
                'sort_order' => 12,
            ],
            [
                'title' => 'Momen Syiar & Silaturahmi Jamaah Cirebon',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-11.jpeg',
                'caption' => 'Ikatan silaturahmi hangat antar jamaah Arminareka Cabang 008 Cirebon.',
                'sort_order' => 13,
            ],
            [
                'title' => 'Umroh Keluarga Bahagia di Depan Ka\'bah',
                'type' => 'photo',
                'file_path' => 'uploads/gallery/photos/galeri-jamaah-12.jpeg',
                'caption' => 'Beribadah umroh bersama anak dan keluarga tercinta terasa nyaman dan terlindungi.',
                'sort_order' => 14,
            ],

            // Videos (terbaru ditampilkan paling depan)
            [
                'title' => 'Dokumentasi Terbaru Perjalanan Jamaah',
                'type' => 'video',
                'file_path' => 'uploads/gallery/videos/video-dokumentasi-07.mp4',
                'caption' => 'Momen kebersamaan dan suasana ibadah terbaru jamaah Arminareka Perdana Cirebon di Tanah Suci.',
                'sort_order' => 15,
            ],
            [
                'title' => 'Dokumentasi Perjalanan & Bimbingan Jamaah',
                'type' => 'video',
                'file_path' => 'uploads/gallery/videos/video-dokumentasi-01.mp4',
                'caption' => 'Cuplikan kegiatan perjalanan ibadah jamaah Arminareka Perdana Cirebon.',
                'sort_order' => 16,
            ],
            [
                'title' => 'Suasana Ibadah di Tanah Suci Makkah & Madinah',
                'type' => 'video',
                'file_path' => 'uploads/gallery/videos/video-dokumentasi-02.mp4',
                'caption' => 'Dokumentasi langsung ketenangan dan kekhusyukan jamaah saat berada di Tanah Suci.',
                'sort_order' => 17,
            ],
            [
                'title' => 'Kebersamaan Rombongan Team Al-Hikmah',
                'type' => 'video',
                'file_path' => 'uploads/gallery/videos/video-dokumentasi-03.mp4',
                'caption' => 'Momen kebersamaan penuh kehangatan jamaah Cirebon selama di Saudi Arabia.',
                'sort_order' => 18,
            ],
            [
                'title' => 'Manasik & Pendampingan Jamaah Cirebon',
                'type' => 'video',
                'file_path' => 'uploads/gallery/videos/video-dokumentasi-04.mp4',
                'caption' => 'Persiapan ibadah yang terstruktur agar setiap jamaah beribadah sesuai sunnah.',
                'sort_order' => 19,
            ],
            [
                'title' => 'Perjalanan Ziarah & Akomodasi Hotel Ring 1',
                'type' => 'video',
                'file_path' => 'uploads/gallery/videos/video-dokumentasi-05.mp4',
                'caption' => 'Fasilitas hotel dekat masjid dan pelayanan makan fullboard untuk kenyamanan jamaah.',
                'sort_order' => 20,
            ],
            [
                'title' => 'Testimoni & Doa Jamaah Arminareka Cirebon',
                'type' => 'video',
                'file_path' => 'uploads/gallery/videos/video-dokumentasi-06.mp4',
                'caption' => 'Ungkapan syukur dan kebahagiaan jamaah setelah menunaikan ibadah umroh.',
                'sort_order' => 21,
            ],
        ];

        foreach ($items as $item) {
            Gallery::query()->updateOrCreate(
                ['file_path' => $item['file_path']],
                array_merge(['is_active' => true], $item)
            );
        }
    }
}
