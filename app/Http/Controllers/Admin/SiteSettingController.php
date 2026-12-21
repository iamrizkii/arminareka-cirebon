<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::getAllMap();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:160'],
            'branch_name' => ['nullable', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'pic_name' => ['required', 'string', 'max:120'],
            'experience_badge' => ['nullable', 'string', 'max:160'],
            'hero_title_part1' => ['required', 'string', 'max:200'],
            'hero_title_highlight' => ['nullable', 'string', 'max:120'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'whatsapp_display' => ['required', 'string', 'max:40'],
            'office_address' => ['required', 'string', 'max:500'],
            'head_office_info' => ['nullable', 'string', 'max:500'],
            'maps_url' => ['nullable', 'url', 'max:1000'],
            'maps_lat' => ['nullable', 'string', 'max:40'],
            'maps_lng' => ['nullable', 'string', 'max:40'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'tiktok_url' => ['nullable', 'url', 'max:500'],
            'cta_banner_title' => ['nullable', 'string', 'max:255'],
            'cta_banner_subtitle' => ['nullable', 'string', 'max:500'],
            'footer_description' => ['nullable', 'string', 'max:600'],
            'logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:3072'],
        ]);

        unset($validated['logo_file']);
        $validated['whatsapp_number'] = preg_replace('/\D+/', '', $validated['whatsapp_number']);

        if ($request->hasFile('logo_file')) {
            $current = SiteSetting::getAllMap()['logo_path'] ?? null;
            if ($current && $current !== 'uploads/site/logo-armi.png') {
                PublicUpload::delete($current);
            }
            $validated['logo_path'] = PublicUpload::store($request->file('logo_file'), 'site', 'logo');
        }

        SiteSetting::setMany($validated);

        return back()->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
