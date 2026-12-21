@extends('admin.layouts.app')

@section('title', $gallery->exists ? 'Edit Galeri' : 'Upload Galeri')
@section('page_title', $gallery->exists ? 'Edit Item Galeri' : 'Upload Foto / Video Galeri')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
        <form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($gallery->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Judul *</label>
                <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tipe Media *</label>
                    <select name="type" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                        <option value="photo" @selected(old('type', $gallery->type) === 'photo')>Foto (JPG/PNG/WEBP)</option>
                        <option value="video" @selected(old('type', $gallery->type) === 'video')>Video (MP4)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Caption / Keterangan</label>
                <textarea name="caption" rows="3" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('caption', $gallery->caption) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    File Foto / Video (.mp4 maks 50MB) {{ $gallery->exists ? '(Opsional jika tidak diganti)' : '*' }}
                </label>
                @if($gallery->file_path)
                    <p class="text-xs text-slate-500 mb-2">File saat ini: <span class="font-mono">{{ $gallery->file_path }}</span></p>
                @endif
                <input type="file" name="media_file" accept=".jpg,.jpeg,.png,.webp,.mp4,.mov" {{ $gallery->exists ? '' : 'required' }}
                       class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-navy-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Thumbnail Video (Opsional, khusus tipe Video)</label>
                <input type="file" name="thumbnail_file" accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-slate-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white">
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $gallery->is_active ?? true)) class="rounded border-slate-300 text-navy-800">
                <span>Tampilkan di Website Publik</span>
            </label>

            <div class="pt-4 border-t border-slate-200 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-semibold px-6 py-2.5 text-sm cursor-pointer">
                    Simpan
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-2.5 text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
