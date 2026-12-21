<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Legality;
use App\Models\Package;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'packages_total' => Package::query()->count(),
            'packages_active' => Package::query()->active()->count(),
            'photos_total' => Gallery::query()->where('type', 'photo')->count(),
            'videos_total' => Gallery::query()->where('type', 'video')->count(),
            'testimonials_total' => Testimonial::query()->count(),
            'legalities_total' => Legality::query()->count(),
        ];

        $recentPackages = Package::query()->ordered()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPackages'));
    }
}
