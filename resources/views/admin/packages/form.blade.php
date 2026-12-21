@extends('admin.layouts.app')

@section('title', $package->exists ? 'Edit Paket' : 'Tambah Paket')
@section('page_title', $package->exists ? 'Edit Paket Umroh / Promo' : 'Tambah Paket Baru')
@section('page_subtitle', 'Catatan Pemilik: Jangan mencantumkan tanggal keberangkatan di deskripsi teks kartu.')

@section('content')
    <div class="max-w-4xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
        <form action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($package->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Judul Paket *</label>
                    <input type="text" name="title" value="{{ old('title', $package->title) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kategori *</label>
                    <select name="category" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $package->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Badge / Label Singkat</label>
                    <input type="text" name="badge" value="{{ old('badge', $package->badge) }}" placeholder="Contoh: Best Seller, Direct Madinah"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Durasi</label>
                    <input type="text" name="duration" value="{{ old('duration', $package->duration) }}" placeholder="Contoh: 12 Hari"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Maskapai</label>
                    <input type="text" name="airline" value="{{ old('airline', $package->airline) }}" placeholder="Contoh: Garuda Indonesia (Direct)"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hotel Makkah</label>
                    <input type="text" name="hotel_makkah" value="{{ old('hotel_makkah', $package->hotel_makkah) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Hotel Madinah</label>
                    <input type="text" name="hotel_madinah" value="{{ old('hotel_madinah', $package->hotel_madinah) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kota Keberangkatan</label>
                    <input type="text" name="departure_city" value="{{ old('departure_city', $package->departure_city) }}" placeholder="Contoh: Jakarta (CGK)"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $package->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nominal Harga Mulai (Angka Rupiah)</label>
                    <input type="number" name="starting_price" min="0" value="{{ old('starting_price', $package->starting_price) }}" placeholder="Contoh: 36800000"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Label Harga Utama (Opsional)</label>
                    <input type="text" name="price_label" value="{{ old('price_label', $package->price_label) }}" placeholder="Contoh: Mulai Rp 36,8 Jt"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Harga Quad (Ber-4)</label>
                    <input type="text" name="price_quad" value="{{ old('price_quad', $package->price_quad) }}" placeholder="Contoh: Rp 36.800.000"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Harga Triple (Ber-3)</label>
                    <input type="text" name="price_triple" value="{{ old('price_triple', $package->price_triple) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Harga Double (Ber-2)</label>
                    <input type="text" name="price_double" value="{{ old('price_double', $package->price_double) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Info DP / Booking Seat</label>
                    <input type="text" name="dp_info" value="{{ old('dp_info', $package->dp_info) }}" placeholder="Contoh: DP Booking Seat Rp 15 Jt"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Deskripsi Fasilitas (TANPA Tanggal Keberangkatan)
                    </label>
                    <textarea name="facilities" rows="4"
                              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('facilities', $package->facilities) }}</textarea>
                    <p class="text-xs text-amber-700 mt-1">Aturan pemilik: jangan tuliskan tanggal keberangkatan pada kolom ini.</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Pesan WhatsApp Khusus (Opsional)</label>
                    <input type="text" name="whatsapp_message" value="{{ old('whatsapp_message', $package->whatsapp_message) }}"
                           placeholder="Kosongkan untuk memakai template pesan otomatis paket ini"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Upload Poster Paket {{ $package->exists ? '(Kosongkan jika tidak diganti)' : '*' }}
                    </label>
                    @if($package->poster_path)
                        <div class="mb-3">
                            <img src="{{ asset($package->poster_path) }}" alt="{{ $package->title }}" class="h-44 rounded-xl border border-slate-200 object-contain bg-slate-50">
                        </div>
                    @endif
                    <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp" {{ $package->exists ? '' : 'required' }}
                           class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-navy-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-navy-900">
                </div>

                <div class="md:col-span-2 flex flex-wrap gap-6 pt-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active ?? true)) class="rounded border-slate-300 text-navy-800">
                        <span>Tampilkan di Website Publik</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured)) class="rounded border-slate-300 text-navy-800">
                        <span>Tandai Paket Unggulan</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-semibold px-6 py-2.5 text-sm cursor-pointer">
                    {{ $package->exists ? 'Simpan Perubahan' : 'Simpan Paket' }}
                </button>
                <a href="{{ route('admin.packages.index') }}" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-2.5 text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
