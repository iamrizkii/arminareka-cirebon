@extends('admin.layouts.app')

@section('title', 'Galeri Foto & Video')
@section('page_title', 'Galeri Foto & Video Dokumentasi')
@section('page_subtitle', 'Kelola dokumentasi foto jamaah dan video perjalanan ibadah (.mp4).')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.galleries.index') }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold {{ !request('type') ? 'bg-navy-800 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                Semua
            </a>
            <a href="{{ route('admin.galleries.index', ['type' => 'photo']) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold {{ request('type') === 'photo' ? 'bg-navy-800 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                Foto
            </a>
            <a href="{{ route('admin.galleries.index', ['type' => 'video']) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold {{ request('type') === 'video' ? 'bg-navy-800 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                Video
            </a>
        </div>

        <a href="{{ route('admin.galleries.create') }}"
           class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-5 py-2.5">
            + Upload Foto / Video
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($galleries as $item)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs flex flex-col">
                <div class="aspect-video bg-slate-900 relative overflow-hidden">
                    @if($item->type === 'photo')
                        <img src="{{ asset($item->file_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                    @else
                        <video controls preload="metadata" class="w-full h-full object-cover">
                            <source src="{{ asset($item->file_path) }}" type="video/mp4">
                        </video>
                    @endif
                    <span class="absolute top-3 left-3 rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $item->type === 'video' ? 'bg-emerald-500 text-white' : 'bg-gold-500 text-navy-950' }}">
                        {{ $item->type === 'video' ? 'Video' : 'Foto' }}
                    </span>
                </div>

                <div class="p-4 flex-1 flex flex-col">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <h3 class="font-bold text-navy-900 text-sm">{{ $item->title }}</h3>
                        <span class="text-xs text-slate-400 font-bold">#{{ $item->sort_order }}</span>
                    </div>
                    @if($item->caption)
                        <p class="text-xs text-slate-600 line-clamp-2 mb-4">{{ $item->caption }}</p>
                    @endif

                    <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <form action="{{ route('admin.galleries.toggle', $item) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-full px-2.5 py-1 text-[11px] font-bold cursor-pointer {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                {{ $item->is_active ? 'Tampil' : 'Tersembunyi' }}
                            </button>
                        </form>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.galleries.edit', $item) }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold px-3 py-1.5">Edit</a>
                            <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold px-3 py-1.5 cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                Belum ada item galeri.
            </div>
        @endforelse
    </div>

    @if($galleries->hasPages())
        <div class="mt-6">
            {{ $galleries->links() }}
        </div>
    @endif
@endsection
