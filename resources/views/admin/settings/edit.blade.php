@extends('admin.layouts.app')

@section('title', 'Pengaturan Situs')
@section('page_title', 'Pengaturan Situs & Kontak')
@section('page_subtitle', 'Ubah identitas travel, headline hero, nomor WhatsApp, alamat kantor, titik Google Maps, serta link media sosial.')

@section('content')
    <div class="max-w-4xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- Identitas --}}
            <div>
                <h2 class="text-base font-bold text-navy-900 pb-2 border-b border-slate-200 mb-4">1. Identitas & Logo Perusahaan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nama Perusahaan / Travel *</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nama Cabang / Tim</label>
                        <input type="text" name="branch_name" value="{{ old('branch_name', $settings['branch_name']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Tagline</label>
                        <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nama PIC / Pemilik *</label>
                        <input type="text" name="pic_name" value="{{ old('pic_name', $settings['pic_name']) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Logo Website</label>
                        <div class="flex items-center gap-4 mb-2">
                            <img src="{{ asset($settings['logo_path']) }}" alt="Logo" class="h-12 bg-slate-50 border rounded-lg p-1">
                            <input type="file" name="logo_file" accept=".png,.jpg,.jpeg,.webp,.svg"
                                   class="text-sm text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-navy-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hero & Banner --}}
            <div>
                <h2 class="text-base font-bold text-navy-900 pb-2 border-b border-slate-200 mb-4">2. Teks Hero & Banner CTA</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Badge Pengalaman Hero</label>
                        <input type="text" name="experience_badge" value="{{ old('experience_badge', $settings['experience_badge']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Headline Hero (Bagian 1) *</label>
                        <input type="text" name="hero_title_part1" value="{{ old('hero_title_part1', $settings['hero_title_part1']) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Headline Hero (Highlight Emas)</label>
                        <input type="text" name="hero_title_highlight" value="{{ old('hero_title_highlight', $settings['hero_title_highlight']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Sub-judul Hero *</label>
                        <textarea name="hero_subtitle" rows="3" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Judul Banner CTA Penutup</label>
                        <input type="text" name="cta_banner_title" value="{{ old('cta_banner_title', $settings['cta_banner_title']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Sub-teks Banner CTA Penutup</label>
                        <textarea name="cta_banner_subtitle" rows="2" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('cta_banner_subtitle', $settings['cta_banner_subtitle']) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Kontak, Alamat & Google Maps --}}
            <div>
                <h2 class="text-base font-bold text-navy-900 pb-2 border-b border-slate-200 mb-4">3. Kontak WhatsApp, Alamat & Google Maps</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nomor WhatsApp (Format 628...) *</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Nomor Tampil di Website *</label>
                        <input type="text" name="whatsapp_display" value="{{ old('whatsapp_display', $settings['whatsapp_display']) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Alamat Kantor Cirebon *</label>
                        <textarea name="office_address" rows="2" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('office_address', $settings['office_address']) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Info Kantor Pusat</label>
                        <textarea name="head_office_info" rows="2" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('head_office_info', $settings['head_office_info']) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Link Google Maps</label>
                        <input type="url" name="maps_url" value="{{ old('maps_url', $settings['maps_url']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        <p class="text-xs text-slate-500 mt-1">Ubah URL dan koordinat di bawah ini kapan saja saat titik lokasi rumah No. 5 sudah diperbarui.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Koordinat Latitude</label>
                        <input type="text" name="maps_lat" value="{{ old('maps_lat', $settings['maps_lat']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Koordinat Longitude</label>
                        <input type="text" name="maps_lng" value="{{ old('maps_lng', $settings['maps_lng']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Deskripsi Footer</label>
                        <textarea name="footer_description" rows="2" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('footer_description', $settings['footer_description']) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Media Sosial --}}
            <div>
                <h2 class="text-base font-bold text-navy-900 pb-2 border-b border-slate-200 mb-4">4. Tautan Media Sosial</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">URL Instagram</label>
                        <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">URL Facebook</label>
                        <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1.5">URL TikTok</label>
                        <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url']) }}" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200">
                <button type="submit" class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-semibold px-7 py-3 text-sm shadow-sm cursor-pointer">
                    Simpan Semua Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection
