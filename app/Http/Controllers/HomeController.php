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
}
