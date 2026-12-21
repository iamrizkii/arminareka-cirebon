@extends('admin.layouts.app')

@section('title', 'Testimoni / Review Jamaah')
@section('page_title', 'Testimoni & Review Jamaah')
@section('page_subtitle', 'Kelola ulasan jamaah yang tampil di halaman depan.')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.testimonials.create') }}"
           class="rounded-xl bg-navy-800 hover:bg-navy-900 text-white text-sm font-semibold px-5 py-2.5">
            + Tambah Testimoni
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5">Nama Jamaah</th>
                        <th class="px-5 py-3.5">Rating</th>
                        <th class="px-5 py-3.5">Ulasan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($testimonials as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-bold text-slate-500">{{ $item->sort_order }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-navy-900">{{ $item->name }}</p>
                                <p class="text-xs text-slate-500">{{ $item->program_label ?: '—' }}</p>
                            </td>
                            <td class="px-5 py-4 font-bold text-amber-500">{{ str_repeat('★', $item->rating) }}</td>
                            <td class="px-5 py-4 text-slate-600 max-w-md">
                                <p class="line-clamp-2">{{ $item->quote }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <form action="{{ route('admin.testimonials.toggle', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-full px-3 py-1 text-xs font-bold cursor-pointer {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.testimonials.edit', $item) }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold px-3 py-1.5">Edit</a>
                                <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus testimoni ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold px-3 py-1.5 cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data testimoni.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($testimonials->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">{{ $testimonials->links() }}</div>
        @endif
    </div>
@endsection
