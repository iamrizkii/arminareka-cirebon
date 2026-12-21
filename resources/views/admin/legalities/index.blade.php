@extends('admin.layouts.app')

@section('title', 'Legalitas Perusahaan')
@section('page_title', 'Legalitas & Izin Resmi')
@section('page_subtitle', 'Kelola dokumen SK PPIU Kemenag RI, komitmen 5 Pasti Umroh, dan identitas legalitas cabang.')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.legalities.create') }}"
           class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-5 py-2.5">
            + Tambah Legalitas
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5">Judul & Nomor</th>
                        <th class="px-5 py-3.5">Dokumen</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($legalities as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-bold text-slate-500">{{ $item->sort_order }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-navy-900">{{ $item->title }}</p>
                                <p class="text-xs text-gold-600 font-semibold">{{ $item->number_year ?: '—' }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $item->description }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if($item->file_path)
                                    <a href="{{ asset($item->file_path) }}" target="_blank" class="text-xs font-semibold text-navy-800 hover:underline">Lihat File ↗</a>
                                @else
                                    <span class="text-xs text-slate-400">Tidak ada file</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <form action="{{ route('admin.legalities.toggle', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-full px-3 py-1 text-xs font-bold cursor-pointer {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.legalities.edit', $item) }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold px-3 py-1.5">Edit</a>
                                <form action="{{ route('admin.legalities.destroy', $item) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus data legalitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold px-3 py-1.5 cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada data legalitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
