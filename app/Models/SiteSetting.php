<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public const CACHE_KEY = 'site_settings.all';

    public static function defaults(): array
    {
        return [
            'company_name' => 'Arminareka Perdana Cirebon',
            'branch_name' => 'Cabang 008 • Team Al-Hikmah Cirebon',
            'tagline' => 'Antara Anda dan Baitullah',
            'pic_name' => 'Herlinah, S.Sos',
            'experience_badge' => 'Berpengalaman Lebih dari 36 Tahun (Sejak 1990)',
            'hero_title_part1' => 'Wujudkan Niat Suci Menuju',
            'hero_title_highlight' => 'Baitullah',
            'hero_subtitle' => 'Tersedia 3 pilihan paket unggulan: Muzdalifah, Mina & Arafah. Hotel Ring 1 paling dekat dengan masjid, makan fullboard resto hotel, maskapai direct Saudi, akomodasi aman & nyaman All In tanpa tambahan biaya apapun.',
            'whatsapp_number' => '6285320515551',
            'whatsapp_display' => '0853-2051-5551',
            'office_address' => 'Jln. Pangeran Kejaksan, Gg. Melati 2, RT.04 RW.04, Kel. Sumber, Kec. Sumber, Kab. Cirebon, Kode Pos 45611',
            'head_office_info' => 'PT. Arminareka Perdana (Pusat): Gedung Menara Salemba Lt. 5, Jl. Salemba Raya No. 5, Senen, Jakarta Pusat • Telp: (021) 8651704 • sekretariat@arminarekaperdana.com • www.arminarekaperdana.com',
            'maps_url' => "https://www.google.com/maps/place/6%C2%B045'52.2%22S+108%C2%B029'08.5%22E/@-6.7644884,108.4831247,17z/data=!3m1!4b1!4m4!3m3!8m2!3d-6.7644884!4d108.4856996",
            'maps_lat' => '-6.7644884',
            'maps_lng' => '108.4856996',
            'instagram_url' => 'https://www.instagram.com/herlinahmunadi?utm_source=ig_web_button_share_sheet&lqvp=ZDNlZDc0MzIxNw==',
            'facebook_url' => 'https://www.facebook.com/share/1J8jpqWi1T/?mibextid=wwXIfr',
            'tiktok_url' => 'https://www.tiktok.com/@herlinahmunadi?_r=1&_t=ZS-9C1VPsmVBSC',
            'logo_path' => 'uploads/site/logo-armi.png',
            'cta_banner_title' => 'Siap Berangkat Menuju Baitullah Bersama Arminareka Perdana Cirebon?',
            'cta_banner_subtitle' => 'Konsultasikan rencana ibadah Umroh & Haji Plus keluarga Anda langsung bersama Ibu Herlinah, S.Sos (Cabang 008 / Team Al-Hikmah Cirebon).',
            'footer_description' => 'Mitra resmi PT. Arminareka Perdana wilayah Cirebon & sekitarnya (Cabang 008 / Team Al-Hikmah). Melayani pendaftaran Umroh Reguler, Umroh Ramadhan, Umroh Plus, Haji Plus, dan Program DP Umroh.',
        ];
    }

    public static function getAllMap(): array
    {
        $stored = Cache::rememberForever(self::CACHE_KEY, function (): array {
            return static::query()->pluck('value', 'key')->all();
        });

        return array_merge(static::defaults(), array_filter(
            $stored,
            static fn ($val) => $val !== null && $val !== ''
        ));
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }
}
