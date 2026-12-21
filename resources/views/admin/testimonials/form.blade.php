@extends('admin.layouts.app')

@section('title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')
@section('page_title', $testimonial->exists ? 'Edit Testimoni Jamaah' : 'Tambah Testimoni Jamaah')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
        <form action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($testimonial->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Jamaah *</label>
                <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Rombongan / Program / Asal Daerah</label>
                <input type="text" name="program_label" value="{{ old('program_label', $testimonial->program_label) }}"
                       placeholder="Contoh: Jamaah Umroh Syawal — Sumber, Cirebon"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Rating Bintang (1–5) *</label>
                    <select name="rating" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" @selected((int) old('rating', $testimonial->rating) === $r)>{{ $r }} Bintang</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Isi Ulasan / Testimoni *</label>
                <textarea name="quote" rows="4" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('quote', $testimonial->quote) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Foto Jamaah (Opsional)</label>
                @if($testimonial->photo_path)
                    <img src="{{ asset($testimonial->photo_path) }}" alt="{{ $testimonial->name }}" class="w-16 h-16 rounded-full object-cover mb-2 border">
                @endif
                <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-navy-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white">
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active ?? true)) class="rounded border-slate-300 text-navy-800">
                <span>Tampilkan di Website Publik</span>
            </label>

            <div class="pt-4 border-t border-slate-200 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-semibold px-6 py-2.5 text-sm cursor-pointer">
                    Simpan
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-2.5 text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
