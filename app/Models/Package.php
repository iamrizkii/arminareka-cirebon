<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Package extends Model
{
    public const CATEGORIES = [
        'Umroh Reguler',
        'Umroh Ramadhan',
        'Umroh Plus',
        'Promo & Program',
        'Perlengkapan & Anak',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'badge',
        'poster_path',
        'duration',
        'hotel_makkah',
        'hotel_madinah',
        'airline',
        'departure_city',
        'starting_price',
        'price_label',
        'price_quad',
        'price_triple',
        'price_double',
        'dp_info',
        'facilities',
        'whatsapp_message',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'starting_price' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Package $package): void {
            if (blank($package->slug)) {
                $package->slug = static::generateUniqueSlug($package->title, $package->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'paket-umroh';
        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeOrderedByPrice(Builder $query): Builder
    {
        return $query
            ->orderByRaw("CASE WHEN category IN ('Promo & Program', 'Perlengkapan & Anak') THEN 1 ELSE 0 END ASC")
            ->orderByRaw('CASE WHEN starting_price IS NULL OR starting_price <= 0 THEN 1 ELSE 0 END ASC')
            ->orderBy('starting_price', 'asc')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc');
    }

    public function displayStartingPrice(): string
    {
        if ($this->price_label) {
            return $this->price_label;
        }

        if ($this->starting_price) {
            return 'Rp '.number_format($this->starting_price, 0, ',', '.');
        }

        return 'Hubungi Kami';
    }

    public function whatsappScheduleUrl(string $waNumber): string
    {
        $text = "Assalamu'alaikum Ibu Herlinah, saya ingin cek jadwal keberangkatan untuk paket *{$this->title}* (Arminareka Perdana Cirebon).";

        return 'https://wa.me/'.preg_replace('/\D+/', '', $waNumber).'?text='.rawurlencode($text);
    }

    public function whatsappConsultUrl(string $waNumber): string
    {
        $text = $this->whatsapp_message
            ?: "Assalamu'alaikum Ibu Herlinah, saya ingin konsultasi gratis mengenai paket *{$this->title}* dari Arminareka Perdana Cirebon.";

        return 'https://wa.me/'.preg_replace('/\D+/', '', $waNumber).'?text='.rawurlencode($text);
    }
}
