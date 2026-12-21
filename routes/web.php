<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\LegalityController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['admin'])->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('packages', PackageController::class)->except(['show']);
        Route::patch('packages/{package}/toggle', [PackageController::class, 'toggleActive'])->name('packages.toggle');

        Route::resource('galleries', GalleryController::class)->except(['show']);
        Route::patch('galleries/{gallery}/toggle', [GalleryController::class, 'toggleActive'])->name('galleries.toggle');

        Route::resource('testimonials', TestimonialController::class)->except(['show']);
        Route::patch('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggleActive'])->name('testimonials.toggle');

        Route::resource('legalities', LegalityController::class)->except(['show']);
        Route::patch('legalities/{legality}/toggle', [LegalityController::class, 'toggleActive'])->name('legalities.toggle');

        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });
});
