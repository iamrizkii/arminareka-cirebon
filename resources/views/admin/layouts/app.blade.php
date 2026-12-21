<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — Arminareka Perdana Cirebon</title>
    <link rel="icon" type="image/png" href="{{ asset('uploads/site/logo-armi.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar --}}
        <aside class="w-full lg:w-68 bg-navy-950 text-slate-200 shrink-0 flex flex-col">
            <div class="p-5 border-b border-white/10 flex items-center justify-between gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="bg-white rounded-xl p-1.5">
                        <img src="{{ asset('uploads/site/logo-armi.png') }}" alt="Arminareka" class="h-8 w-auto">
                    </div>
                    <div class="leading-tight">
                        <p class="text-white font-bold text-sm">Admin Panel</p>
                        <p class="text-[11px] text-gold-400">Arminareka Cirebon</p>
                    </div>
                </a>
                <button type="button" onclick="document.getElementById('adminNav').classList.toggle('hidden')"
                        class="lg:hidden px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold">
                    Menu
                </button>
            </div>

            <nav id="adminNav" class="hidden lg:flex flex-col gap-1 p-4 flex-1 text-sm">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.packages.index', 'pattern' => 'admin.packages.*', 'label' => 'Paket Umroh & Promo'],
                        ['route' => 'admin.galleries.index', 'pattern' => 'admin.galleries.*', 'label' => 'Galeri Foto & Video'],
                        ['route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'label' => 'Testimoni / Review'],
                        ['route' => 'admin.legalities.index', 'pattern' => 'admin.legalities.*', 'label' => 'Legalitas Perusahaan'],
                        ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'label' => 'Pengaturan Situs'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="px-4 py-2.5 rounded-xl font-medium transition {{ $active ? 'bg-gold-500 text-navy-950 font-bold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="mt-auto pt-4 border-t border-white/10 space-y-2">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                       class="block text-center rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold py-2.5 transition">
                        Lihat Website Publik ↗
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-xl bg-rose-600/90 hover:bg-rose-600 text-white font-semibold py-2.5 transition cursor-pointer">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-navy-900">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-xs text-slate-500 mt-0.5">@yield('page_subtitle')</p>
                    @endif
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-600">
                    <span class="rounded-full bg-slate-100 px-3 py-1.5 font-semibold text-navy-900">
                        {{ auth()->user()->name }}
                    </span>
                </div>
            </header>

            <main class="p-6 flex-1">
                @if(session('success'))
                    <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                        <p class="font-bold mb-1">Periksa kembali isian berikut:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
