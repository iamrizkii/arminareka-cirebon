@extends('admin.layouts.app')

@section('title', $legality->exists ? 'Edit Legalitas' : 'Tambah Legalitas')
@section('page_title', $legality->exists ? 'Edit Data Legalitas' : 'Tambah Data Legalitas')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
        <form action="{{ $legality->exists ? route('admin.legalities.update', $legality) : route('admin.legalities.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($legality->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Judul Legalitas *</label>
                <input type="text" name="title" value="{{ old('title', $legality->title) }}" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nomor / Tahun SK</label>
                    <input type="text" name="number_year" value="{{ old('number_year', $legality->number_year) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Ditetapkan / Info</label>
                    <input type="text" name="issued_date" value="{{ old('issued_date', $legality->issued_date) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Badge Label</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $legality->badge_text) }}" placeholder="Contoh: Izin Resmi Kemenag RI"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $legality->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('description', $legality->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">File Dokumen PDF / Gambar (Opsional)</label>
                @if($legality->file_path)
                    <p class="text-xs text-slate-500 mb-2">File saat ini: <a href="{{ asset($legality->file_path) }}" target="_blank" class="text-navy-800 underline">{{ $legality->file_path }}</a></p>
                @endif
                <input type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png,.webp"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-navy-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white">
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $legality->is_active ?? true)) class="rounded border-slate-300 text-navy-800">
                <span>Tampilkan di Website Publik</span>
            </label>

            <div class="pt-4 border-t border-slate-200 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white font-semibold px-6 py-2.5 text-sm cursor-pointer">
                    Simpan
                </button>
                <a href="{{ route('admin.legalities.index') }}" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-2.5 text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
