@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Ringkasan')
@section('page_subtitle', 'Kelola seluruh paket umroh, galeri foto & video, testimoni, legalitas, dan pengaturan situs.')

@section('content')
    {{-- Owner Rule Reminder --}}
    <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-300/80 px-5 py-4 text-sm text-amber-950">
        <p class="font-bold">Pengingat Aturan Pemilik:</p>
        <p class="mt-0.5 text-xs sm:text-sm">
            Semua poster paket dapat diunggah dan ditampilkan, namun pada kolom deskripsi/fasilitas paket <strong>jangan mencantumkan tanggal keberangkatan</strong>. Tombol <em>Cek Jadwal Keberangkatan</em> otomatis mengarahkan pengunjung ke WhatsApp PIC.
        </p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Paket Umroh & Promo</p>
            <p class="text-3xl font-extrabold text-navy-900 mt-1">{{ $stats['packages_active'] }} <span class="text-sm font-medium text-slate-500">/ {{ $stats['packages_total'] }} total</span></p>
            <a href="{{ route('admin.packages.index') }}" class="inline-block mt-3 text-xs font-semibold text-navy-800 hover:text-gold-600">Kelola Paket →</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Galeri Foto & Video</p>
            <p class="text-3xl font-extrabold text-navy-900 mt-1">{{ $stats['photos_total'] }} Foto <span class="text-sm font-medium text-slate-500">• {{ $stats['videos_total'] }} Video</span></p>
            <a href="{{ route('admin.galleries.index') }}" class="inline-block mt-3 text-xs font-semibold text-navy-800 hover:text-gold-600">Kelola Galeri →</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Testimoni & Legalitas</p>
            <p class="text-3xl font-extrabold text-navy-900 mt-1">{{ $stats['testimonials_total'] }} Review <span class="text-sm font-medium text-slate-500">• {{ $stats['legalities_total'] }} Legalitas</span></p>
            <div class="flex gap-4 mt-3 text-xs font-semibold text-navy-800">
                <a href="{{ route('admin.testimonials.index') }}" class="hover:text-gold-600">Testimoni →</a>
                <a href="{{ route('admin.legalities.index') }}" class="hover:text-gold-600">Legalitas →</a>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8">
        <h2 class="text-base font-bold text-navy-900 mb-4">Aksi Cepat</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.packages.create') }}" class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-4 py-2.5">+ Tambah Paket Baru</a>
            <a href="{{ route('admin.galleries.create') }}" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5">+ Upload Foto / Video</a>
            <a href="{{ route('admin.testimonials.create') }}" class="rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 text-sm font-bold px-4 py-2.5">+ Tambah Testimoni</a>
            <a href="{{ route('admin.settings.edit') }}" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-semibold px-4 py-2.5">Edit Kontak, Alamat & Google Maps</a>
        </div>
    </div>

    {{-- Recent Packages --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-navy-900">Urutan Teratas Katalog Paket</h2>
            <a href="{{ route('admin.packages.index') }}" class="text-xs font-semibold text-navy-800 hover:underline">Lihat Semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($recentPackages as $pkg)
                <div class="px-6 py-3.5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ asset($pkg->poster_path) }}" alt="{{ $pkg->title }}" class="w-12 h-12 rounded-lg object-cover shrink-0 border border-slate-200">
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-navy-900 truncate">{{ $pkg->title }}</p>
                            <p class="text-xs text-slate-500">{{ $pkg->category }} • {{ $pkg->displayStartingPrice() }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.packages.edit', $pkg) }}" class="text-xs font-semibold text-navy-800 hover:text-gold-600 shrink-0">Edit</a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
