@extends('admin.layouts.app')

@section('title', 'Kelola Paket Umroh & Promo')
@section('page_title', 'Paket Umroh & Promo')
@section('page_subtitle', 'Tambah, ubah poster, atur harga, dan kelola urutan tampilan katalog paket.')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.packages.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, maskapai, hotel..."
                   class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-800">
            <select name="category" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 cursor-pointer">Filter</button>
            @if(request()->hasAny(['q', 'category']) && (request('q') || request('category')))
                <a href="{{ route('admin.packages.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 px-2">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.packages.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-5 py-2.5 shadow-xs">
            + Tambah Paket
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5">Poster & Judul</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Maskapai & Durasi</th>
                        <th class="px-5 py-3.5">Harga Mulai</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($packages as $package)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-bold text-slate-500">{{ $package->sort_order }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset($package->poster_path) }}" alt="{{ $package->title }}" class="w-14 h-16 rounded-lg object-cover border border-slate-200 shrink-0">
                                    <div>
                                        <p class="font-bold text-navy-900">{{ $package->title }}</p>
                                        @if($package->badge)
                                            <span class="inline-block mt-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-semibold px-2.5 py-0.5">{{ $package->badge }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $package->category }}</td>
                            <td class="px-5 py-4 text-slate-600">
                                <p class="font-medium text-slate-800">{{ $package->airline ?: '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $package->duration ?: '—' }}</p>
                            </td>
                            <td class="px-5 py-4 font-semibold text-navy-900">{{ $package->displayStartingPrice() }}</td>
                            <td class="px-5 py-4">
                                <form action="{{ route('admin.packages.toggle', $package) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-full px-3 py-1 text-xs font-bold cursor-pointer {{ $package->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $package->is_active ? 'Tampil' : 'Disembunyikan' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.packages.edit', $package) }}" class="inline-block rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-3 py-1.5">Edit</a>
                                <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold px-3 py-1.5 cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">Belum ada data paket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($packages->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
@endsection
