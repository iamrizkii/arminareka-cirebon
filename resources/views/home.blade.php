<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['company_name'] }} — {{ $settings['tagline'] }}</title>
    <meta name="description" content="Tour & Travel Umroh dan Haji Khusus Resmi PT. Arminareka Perdana Cabang Cirebon ({{ $settings['branch_name'] }}) bersama {{ $settings['pic_name'] }}. Berpengalaman sejak 1990, SK PPIU Kemenag RI No. U.511 Tahun 2021.">
    <link rel="icon" type="image/png" href="{{ asset($settings['logo_path']) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased overflow-x-hidden selection:bg-gold-400/30 selection:text-navy-900">

    {{-- Top Sticky Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="#beranda" class="flex items-center gap-3 shrink-0">
                    <img src="{{ asset($settings['logo_path']) }}" alt="{{ $settings['company_name'] }}" class="h-11 sm:h-12 w-auto object-contain">
                    <div class="hidden sm:block leading-tight border-l border-slate-200 pl-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-navy-800">{{ $settings['company_name'] }}</p>
                        <p class="text-[11px] font-medium text-gold-600">{{ $settings['branch_name'] }}</p>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-slate-700">
                    <a href="#beranda" data-scroll-link class="hover:text-navy-800 transition">Beranda</a>
                    <a href="#paket" data-scroll-link class="hover:text-navy-800 transition">Paket</a>
                    <a href="#legal" data-scroll-link class="hover:text-navy-800 transition">Legalitas</a>
                    <a href="#galeri" data-scroll-link class="hover:text-navy-800 transition">Galeri</a>
                    <a href="#edukasi" data-scroll-link class="hover:text-navy-800 transition">Edukasi</a>
                    <a href="#review" data-scroll-link class="hover:text-navy-800 transition">Review</a>
                    <a href="#kontak" data-scroll-link class="hover:text-navy-800 transition">Kontak</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ $defaultWaUrl }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold px-4 sm:px-5 py-2.5 shadow-sm transition">
                        <x-whatsapp-icon class="w-4 h-4 shrink-0" />
                        <span>Konsultasi WA</span>
                    </a>

                    <button id="mobileMenuBtn" type="button" aria-label="Buka Menu"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobileMenu" class="hidden lg:hidden pb-4 border-t border-slate-100">
                <div class="flex flex-col gap-1 pt-3 text-sm font-medium">
                    <a href="#beranda" class="px-3 py-2 rounded-lg hover:bg-slate-100">Beranda</a>
                    <a href="#paket" class="px-3 py-2 rounded-lg hover:bg-slate-100">Katalog Paket</a>
                    <a href="#legal" class="px-3 py-2 rounded-lg hover:bg-slate-100">Legalitas Resmi</a>
                    <a href="#galeri" class="px-3 py-2 rounded-lg hover:bg-slate-100">Galeri Foto & Video</a>
                    <a href="#edukasi" class="px-3 py-2 rounded-lg hover:bg-slate-100">Edukasi Tanah Suci</a>
                    <a href="#review" class="px-3 py-2 rounded-lg hover:bg-slate-100">Testimoni Jamaah</a>
                    <a href="#kontak" class="px-3 py-2 rounded-lg hover:bg-slate-100">Alamat & Kontak</a>
                </div>
            </div>
        </div>
    </header>

    {{-- Section 1: Hero (#beranda) with Dynamic Photo & Video Background Slideshow --}}
    <section id="beranda" class="relative overflow-hidden bg-navy-950 text-white">
        {{-- Background Slideshow Layer --}}
        @if(!empty($heroSlides))
            <div id="heroSlideshow" class="absolute inset-0 overflow-hidden pointer-events-none select-none">
                @foreach($heroSlides as $idx => $slide)
                    <div data-hero-slide
                         data-slide-type="{{ $slide['type'] }}"
                         class="absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}">
                        @if($slide['type'] === 'video')
                            <video muted playsinline preload="metadata"
                                   @if(!empty($slide['poster'])) poster="{{ asset($slide['poster']) }}" @endif
                                   class="w-full h-full object-cover">
                                <source src="{{ asset($slide['path']) }}" type="video/mp4">
                            </video>
                        @else
                            <img src="{{ asset($slide['path']) }}"
                                 alt="Suasana Tanah Suci Baitullah"
                                 class="w-full h-full object-cover {{ $idx === 0 ? 'hero-slide-active-img' : '' }}">
                        @endif
                    </div>
                @endforeach

                {{-- Cinematic Navy Gradient Overlay for crisp text readability --}}
                <div class="absolute inset-0 z-20 bg-gradient-to-r from-navy-950/90 via-navy-950/75 to-navy-950/55"></div>
                <div class="absolute inset-0 z-20 bg-gradient-to-t from-navy-950/85 via-transparent to-navy-950/45"></div>
            </div>
        @else
            <div class="absolute inset-0 islamic-pattern"></div>
        @endif

        <div class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14 lg:pt-14 lg:pb-18">
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2.5 rounded-full bg-navy-950/60 border border-gold-400/50 px-4 py-1.5 backdrop-blur-md">
                        <span class="w-2.5 h-2.5 rounded-full bg-gold-400 animate-pulse"></span>
                        <span class="text-xs sm:text-sm font-semibold text-gold-400">{{ $settings['experience_badge'] }}</span>
                    </div>

                    @php
                        $primaryHighlight = $settings['hero_title_highlight'] ?: 'Baitullah';
                        $typingPhrases = array_values(array_unique([
                            $primaryHighlight,
                            'Tanah Suci Makkah',
                            'Masjid Nabawi Madinah',
                            'Umroh Nyaman & Mabrur',
                        ]));
                    @endphp

                    <h1 class="font-serif text-3xl sm:text-5xl lg:text-[52px] font-bold leading-[1.15] tracking-tight drop-shadow-md">
                        <span class="block">{{ $settings['hero_title_part1'] }}</span>
                        <span class="inline-block min-h-[2.4em] sm:min-h-[1.2em] text-gold-400 mt-1">
                            <span id="heroTypingText" data-phrases='@json($typingPhrases)'>{{ $primaryHighlight }}</span><span class="typing-cursor" aria-hidden="true"></span>
                        </span>
                    </h1>

                    <p class="text-slate-100 text-base sm:text-lg leading-relaxed max-w-2xl drop-shadow-xs">
                        {{ $settings['hero_subtitle'] }}
                    </p>

                    {{-- Highlight Pills from Owner Notes --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs sm:text-sm text-slate-100 pt-1">
                        <div class="flex items-center gap-2 bg-navy-950/50 backdrop-blur-sm rounded-xl px-3.5 py-2.5 border border-white/15">
                            <span class="text-gold-400 font-bold">✓</span>
                            <span>3 Pilihan Paket: <strong>Muzdalifah, Mina & Arafah</strong></span>
                        </div>
                        <div class="flex items-center gap-2 bg-navy-950/50 backdrop-blur-sm rounded-xl px-3.5 py-2.5 border border-white/15">
                            <span class="text-gold-400 font-bold">✓</span>
                            <span>Hotel <strong>Ring 1</strong> Paling Dekat Masjid</span>
                        </div>
                        <div class="flex items-center gap-2 bg-navy-950/50 backdrop-blur-sm rounded-xl px-3.5 py-2.5 border border-white/15">
                            <span class="text-gold-400 font-bold">✓</span>
                            <span>Makan <strong>Fullboard</strong> Resto Hotel & Direct Saudi</span>
                        </div>
                        <div class="flex items-center gap-2 bg-navy-950/50 backdrop-blur-sm rounded-xl px-3.5 py-2.5 border border-white/15">
                            <span class="text-gold-400 font-bold">✓</span>
                            <span><strong>All In</strong> Tanpa Biaya Tambahan Apapun</span>
                        </div>
                    </div>

                    {{-- Dual Main CTAs --}}
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ $defaultWaUrl }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2.5 rounded-full bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold px-7 py-3.5 shadow-lg shadow-gold-500/30 transition transform hover:-translate-y-0.5">
                            <x-whatsapp-icon class="w-5 h-5 shrink-0" />
                            <span>Konsultasi via WhatsApp</span>
                        </a>

                        <a href="#paket"
                           class="inline-flex items-center gap-2 rounded-full bg-white/15 hover:bg-white/25 backdrop-blur-sm text-white font-semibold px-7 py-3.5 border border-white/30 transition">
                            <span>Cek Paket Umroh</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                    </div>

                    {{-- Subtle Slideshow Controls --}}
                    @if(count($heroSlides) > 1)
                        <div class="flex items-center gap-3 pt-2">
                            <button id="heroSlidePrev" type="button" aria-label="Slide Sebelumnya"
                                    class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 flex items-center justify-center text-white text-sm transition cursor-pointer">
                                ‹
                            </button>
                            <div class="flex items-center gap-1.5">
                                @foreach($heroSlides as $idx => $slide)
                                    <button type="button" data-hero-dot aria-label="Slide {{ $idx + 1 }}"
                                            class="h-2 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-7 bg-gold-400' : 'w-2.5 bg-white/40 hover:bg-white/70' }}"></button>
                                @endforeach
                            </div>
                            <button id="heroSlideNext" type="button" aria-label="Slide Berikutnya"
                                    class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 flex items-center justify-center text-white text-sm transition cursor-pointer">
                                ›
                            </button>
                        </div>
                    @endif
                </div>

                {{-- Hero Right Visual Card --}}
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl bg-white/12 p-3 border border-white/20 backdrop-blur-md shadow-2xl">
                        <div class="relative rounded-2xl overflow-hidden aspect-[4/3.8]">
                            <img src="{{ asset('uploads/gallery/photos/galeri-jamaah-12.jpeg') }}"
                                 alt="Jamaah Arminareka Perdana Cirebon di Baitullah"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-navy-950/20 to-transparent"></div>
                            <div class="absolute bottom-0 inset-x-0 p-5">
                                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-500/95 text-white text-xs font-semibold px-3 py-1 mb-2">
                                    <span>Kantor Perwakilan Resmi Cirebon</span>
                                </div>
                                <p class="text-white font-bold text-lg">{{ $settings['pic_name'] }}</p>
                                <p class="text-gold-400 text-sm font-semibold">{{ $settings['branch_name'] }} • WA {{ $settings['whatsapp_display'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3 Icon Box Highlights --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-10">
                <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-xs p-5 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gold-500/20 text-gold-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-base">Izin Resmi Kemenag RI</h3>
                        <p class="text-slate-300 text-sm mt-1">SK PPIU Nomor U.511 Tahun 2021 atas nama PT. Arminareka Perdana.</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-xs p-5 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gold-500/20 text-gold-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-base">Pasti Berangkat (5 Pasti Umroh)</h3>
                        <p class="text-slate-300 text-sm mt-1">Pasti travelnya, jadwalnya, terbangnya, hotelnya, serta visanya resmi.</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-xs p-5 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gold-500/20 text-gold-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-base">Pembimbing Berpengalaman</h3>
                        <p class="text-slate-300 text-sm mt-1">Didampingi langsung Ibu {{ $settings['pic_name'] }} & tim pembimbing ibadah profesional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Katalog Paket (#paket) --}}
    <section id="paket" class="py-16 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <span class="inline-block rounded-full bg-navy-800/10 text-navy-800 font-bold text-xs uppercase tracking-wider px-4 py-1.5 mb-3">
                    Katalog Program Resmi
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy-900">
                    Pilihan Paket Umroh, Ramadhan & Program DP
                </h2>
                <p class="text-slate-600 mt-3 text-base">
                    Klik poster untuk memperbesar detail brosur, atau klik <strong>Cek Jadwal Keberangkatan</strong> untuk terhubung langsung via WhatsApp bersama {{ $settings['pic_name'] }}.
                </p>
            </div>

            {{-- Category Filter Tabs --}}
            @if($categories->isNotEmpty())
                <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2.5 mb-6 sm:mb-10">
                    <button type="button" data-package-filter="all"
                            class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-semibold bg-navy-800 text-white shadow-md transition cursor-pointer">
                        Semua Paket ({{ $packages->count() }})
                    </button>
                    @foreach($categories as $category)
                        <button type="button" data-package-filter="{{ $category }}"
                                class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:border-navy-800 transition cursor-pointer">
                            {{ $category }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Grid 3 columns desktop, 2 tablet & mobile --}}
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5 lg:gap-7">
                @foreach($packages as $package)
                    <article data-package-card data-category="{{ $package->category }}"
                             class="group bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col min-w-0">

                        {{-- Poster Image (Clickable Lightbox) --}}
                        <div class="relative bg-slate-100 aspect-[3/4] sm:aspect-[4/4.6] overflow-hidden">
                            <a href="{{ asset($package->poster_path) }}"
                               data-lightbox-group="packages"
                               data-src="{{ asset($package->poster_path) }}"
                               data-title="{{ $package->title }}"
                               data-caption="{{ $package->category }} • {{ $package->displayStartingPrice() }}"
                               class="block w-full h-full cursor-zoom-in">
                                <img src="{{ asset($package->poster_path) }}"
                                     alt="{{ $package->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition-transform duration-500">
                                <span class="absolute bottom-2 right-2 sm:bottom-3 sm:right-3 inline-flex items-center gap-1 sm:gap-1.5 rounded-full bg-navy-950/80 text-white text-[10px] sm:text-xs font-medium px-2 py-1 sm:px-3 sm:py-1.5 backdrop-blur-xs">
                                    <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                                    </svg>
                                    <span class="sm:hidden">Zoom</span>
                                    <span class="hidden sm:inline">Perbesar Poster</span>
                                </span>
                            </a>

                            <div class="absolute top-2 left-2 right-2 sm:top-3 sm:left-3 sm:right-auto flex flex-wrap gap-1 sm:gap-1.5 pointer-events-none">
                                <span class="rounded-full bg-navy-900/90 text-white text-[9px] sm:text-[11px] font-semibold px-2 py-0.5 sm:px-3 sm:py-1 shadow-xs leading-tight max-w-full truncate">
                                    {{ $package->category }}
                                </span>
                                @if($package->badge)
                                    <span class="rounded-full bg-gold-500 text-navy-950 text-[9px] sm:text-[11px] font-bold px-2 py-0.5 sm:px-3 sm:py-1 shadow-xs leading-tight max-w-full truncate">
                                        {{ $package->badge }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-3 sm:p-5 lg:p-6 flex-1 flex flex-col min-w-0">
                            <h3 class="font-bold text-xs sm:text-base lg:text-lg text-navy-900 leading-snug mb-2 sm:mb-3 line-clamp-2 sm:line-clamp-none">
                                {{ $package->title }}
                            </h3>

                            {{-- Owner Special Rule: Direct WhatsApp CTA for departure schedule check --}}
                            <a href="{{ $package->whatsappScheduleUrl($waNumber) }}" target="_blank" rel="noopener"
                               class="mb-2.5 sm:mb-4 inline-flex items-center justify-center gap-1 sm:gap-2 rounded-lg sm:rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-300/80 text-amber-900 text-[10px] sm:text-xs lg:text-sm font-bold px-2 py-1.5 sm:px-3.5 sm:py-2.5 transition text-center leading-tight">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="sm:hidden">Cek Jadwal WA</span>
                                <span class="hidden sm:inline">Cek Jadwal Keberangkatan (via WA)</span>
                            </a>

                            {{-- Iconic Specs --}}
                            <div class="space-y-1.5 sm:space-y-2.5 text-[10px] sm:text-sm text-slate-600 border-t border-slate-100 pt-2 sm:pt-3.5 mb-2.5 sm:mb-4">
                                @if($package->duration)
                                    <div class="flex items-start gap-1.5 sm:gap-2.5">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-navy-700 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="line-clamp-1 sm:line-clamp-none"><strong class="hidden sm:inline text-slate-800">Durasi:</strong> {{ $package->duration }}</span>
                                    </div>
                                @endif
                                @if($package->airline)
                                    <div class="flex items-start gap-1.5 sm:gap-2.5">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-navy-700 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        </svg>
                                        <span class="line-clamp-1 sm:line-clamp-none"><strong class="hidden sm:inline text-slate-800">Maskapai:</strong> {{ $package->airline }}</span>
                                    </div>
                                @endif
                                @if($package->hotel_makkah)
                                    <div class="hidden sm:flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-navy-700 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                        </svg>
                                        <span><strong class="text-slate-800">Hotel Makkah:</strong> {{ $package->hotel_makkah }}</span>
                                    </div>
                                @endif
                                @if($package->hotel_madinah)
                                    <div class="hidden sm:flex items-start gap-2.5">
                                        <svg class="w-4 h-4 text-navy-700 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"/>
                                        </svg>
                                        <span><strong class="text-slate-800">Hotel Madinah:</strong> {{ $package->hotel_madinah }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($package->facilities)
                                <p class="hidden sm:block text-xs text-slate-500 leading-relaxed mb-4 line-clamp-3">
                                    {{ $package->facilities }}
                                </p>
                            @endif

                            {{-- Price Summary --}}
                            <div class="mt-auto rounded-xl sm:rounded-2xl bg-slate-50 border border-slate-200/80 p-2.5 sm:p-4 mb-2.5 sm:mb-4">
                                <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-0.5 sm:gap-2">
                                    <span class="text-[9px] sm:text-xs font-medium text-slate-500 uppercase tracking-wide">Harga Paket</span>
                                    <span class="text-xs sm:text-lg font-extrabold text-navy-900 leading-tight break-words">{{ $package->displayStartingPrice() }}</span>
                                </div>
                                @if($package->price_quad || $package->price_triple || $package->price_double)
                                    <div class="hidden sm:block mt-2 pt-2 border-t border-slate-200/70 space-y-1 text-xs text-slate-600">
                                        @if($package->price_quad)
                                            <div><span class="font-semibold text-slate-700">Quad:</span> {{ $package->price_quad }}</div>
                                        @endif
                                        @if($package->price_triple)
                                            <div><span class="font-semibold text-slate-700">Triple:</span> {{ $package->price_triple }}</div>
                                        @endif
                                        @if($package->price_double)
                                            <div><span class="font-semibold text-slate-700">Double:</span> {{ $package->price_double }}</div>
                                        @endif
                                    </div>
                                @endif
                                @if($package->dp_info)
                                    <p class="mt-1 sm:mt-2 text-[9px] sm:text-[11px] font-semibold text-emerald-700 leading-tight line-clamp-1 sm:line-clamp-none">{{ $package->dp_info }}</p>
                                @endif
                            </div>

                            <a href="{{ $package->whatsappConsultUrl($waNumber) }}" target="_blank" rel="noopener"
                               class="w-full inline-flex items-center justify-center gap-1.5 sm:gap-2 rounded-xl sm:rounded-2xl bg-navy-800 hover:bg-navy-900 text-white font-semibold py-2 sm:py-3 px-2 sm:px-4 text-[11px] sm:text-sm transition shadow-xs">
                                <x-whatsapp-icon class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-400 shrink-0" />
                                <span class="sm:hidden">Konsultasi</span>
                                <span class="hidden sm:inline">Konsultasi Gratis</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="packagesEmptyState" class="hidden text-center py-12 text-slate-500">
                Belum ada paket pada kategori ini.
            </div>
        </div>
    </section>

    {{-- Section 3: Legalitas Perusahaan (#legal) --}}
    <section id="legal" class="py-16 lg:py-24 bg-white border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="inline-block rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs uppercase tracking-wider px-4 py-1.5 mb-3">
                    Legalitas & Rekam Jejak Terpercaya
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy-900">
                    Penyelenggara Umroh & Haji Khusus Berizin Resmi
                </h2>
                <p class="text-slate-600 mt-3 text-base">
                    Beribadah dengan tenang bersama biro perjalanan resmi di bawah naungan <strong>PT. Arminareka Perdana</strong> yang berpengalaman sejak tahun 1990 dan tidak pernah gagal memberangkatkan jamaah.
                </p>
            </div>

            {{-- Featured SK PPIU Highlight Card --}}
            <div class="rounded-3xl bg-gradient-to-br from-navy-900 via-navy-800 to-navy-950 text-white p-7 sm:p-10 shadow-xl mb-10 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-72 h-72 bg-gold-400/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative grid lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-8 space-y-3">
                        <div class="inline-flex items-center gap-2 rounded-full bg-gold-500/20 border border-gold-400/40 px-3.5 py-1 text-xs font-bold text-gold-400">
                            SK PPIU Resmi Kementerian Agama RI
                        </div>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold">
                            PT. Arminareka Perdana — Nomor U.511 Tahun 2021
                        </h3>
                        <p class="text-slate-200 text-sm sm:text-base leading-relaxed">
                            Ditetapkan tanggal <strong>08 November 2021</strong> sebagai Penyelenggara Perjalanan Ibadah Umrah (PPIU).
                            Direktur Utama: <strong>Ir. Hj. Darnely Guril Darmi, M.Sc.</strong>
                        </p>
                        <p class="text-xs sm:text-sm text-slate-300">
                            {{ $settings['head_office_info'] }}
                        </p>
                    </div>
                    <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                        <a href="{{ asset('uploads/legalities/sk-ppiu-armina-2021.pdf') }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold px-5 py-3.5 shadow-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Lihat / Unduh SK PPIU (PDF)</span>
                        </a>
                        <a href="{{ $defaultWaUrl }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-semibold px-5 py-3 border border-white/20 transition text-sm">
                            <span>Tanya Legalitas ke PIC Cirebon</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Dynamic Legalities Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                @foreach($legalities as $legality)
                    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-navy-800/10 text-navy-800 text-xs font-bold px-3 py-1">
                                    {{ $legality->badge_text ?: 'Legalitas Resmi' }}
                                </span>
                                @if($legality->issued_date)
                                    <span class="text-xs text-slate-500 font-medium">{{ $legality->issued_date }}</span>
                                @endif
                            </div>
                            <h3 class="font-bold text-lg text-navy-900">{{ $legality->title }}</h3>
                            @if($legality->number_year)
                                <p class="text-sm font-semibold text-gold-600 mt-1">{{ $legality->number_year }}</p>
                            @endif
                            @if($legality->description)
                                <p class="text-sm text-slate-600 mt-2.5 leading-relaxed">{{ $legality->description }}</p>
                            @endif
                        </div>

                        @if($legality->file_path)
                            <div class="mt-4 pt-3 border-t border-slate-200">
                                <a href="{{ asset($legality->file_path) }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-800 hover:text-gold-600">
                                    <span>Buka Dokumen Resmi</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3h7v7m0-7L10 14"/>
                                    </svg>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- 5 Pasti Umroh Strip --}}
            <div class="rounded-3xl bg-amber-50/70 border border-amber-200 p-6 sm:p-8">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div>
                        <h4 class="font-bold text-navy-900 text-lg">Standar 5 Pasti Umroh Kementerian Agama RI</h4>
                        <p class="text-sm text-slate-600 mt-1">Berpengalaman Sejak 1990 (36+ Tahun) • Tidak Pernah Gagal Memberangkatkan Jamaah</p>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach(['1. Pasti Travelnya', '2. Pasti Jadwalnya', '3. Pasti Terbangnya', '4. Pasti Hotelnya', '5. Pasti Visanya'] as $pasti)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white border border-amber-300 px-3.5 py-1.5 text-xs font-bold text-navy-900 shadow-2xs">
                                <span class="text-emerald-600">✓</span> {{ $pasti }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4: Dokumentasi & Galeri (#galeri) --}}
    <section id="galeri" class="py-16 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="inline-block rounded-full bg-navy-800/10 text-navy-800 font-bold text-xs uppercase tracking-wider px-4 py-1.5 mb-3">
                    Dokumentasi Jamaah
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy-900">
                    Galeri Foto & Video Perjalanan Ibadah
                </h2>
                <p class="text-slate-600 mt-3 text-base">
                    Momen nyata keberangkatan, kekhusyukan ibadah di Masjidil Haram & Masjid Nabawi, serta kehangatan rombongan Team Al-Hikmah Cirebon.
                </p>
            </div>

            {{-- Photos Grid --}}
            @if($photos->isNotEmpty())
                <div class="mb-14">
                    <h3 class="text-xl font-bold text-navy-900 mb-5 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-gold-500"></span>
                        <span>Dokumentasi Foto Jamaah</span>
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($photos as $photo)
                            <a href="{{ asset($photo->file_path) }}"
                               data-lightbox-group="gallery"
                               data-src="{{ asset($photo->file_path) }}"
                               data-title="{{ $photo->title }}"
                               data-caption="{{ $photo->caption }}"
                               class="group relative rounded-2xl overflow-hidden bg-slate-200 aspect-[4/3] shadow-xs hover:shadow-lg transition cursor-zoom-in">
                                <img src="{{ asset($photo->file_path) }}" alt="{{ $photo->title }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-navy-950/85 via-navy-950/15 to-transparent opacity-80 group-hover:opacity-100 transition"></div>
                                <div class="absolute bottom-0 inset-x-0 p-3.5">
                                    <p class="text-white text-xs sm:text-sm font-semibold line-clamp-2">{{ $photo->title }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Videos Grid --}}
            @if($videos->isNotEmpty())
                <div>
                    <h3 class="text-xl font-bold text-navy-900 mb-5 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span>Video Dokumentasi Perjalanan</span>
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($videos as $video)
                            <button type="button"
                                    data-video-trigger
                                    data-video-src="{{ asset($video->file_path) }}"
                                    data-video-title="{{ $video->title }}"
                                    data-video-caption="{{ $video->caption }}"
                                    class="group text-left bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-xl transition cursor-pointer">
                                <div class="relative aspect-video bg-navy-950 overflow-hidden">
                                    @if($video->thumbnail_path)
                                        <img src="{{ asset($video->thumbnail_path) }}" alt="{{ $video->title }}" class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition duration-500">
                                    @else
                                        <video preload="metadata" muted playsinline class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition duration-500">
                                            <source src="{{ asset($video->file_path) }}#t=0.5" type="video/mp4">
                                        </video>
                                    @endif
                                    <div class="absolute inset-0 bg-navy-950/35 group-hover:bg-navy-950/20 transition flex items-center justify-center">
                                        <span class="relative play-ripple w-16 h-16 rounded-full bg-gold-500 text-navy-950 flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                            <svg class="w-7 h-7 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="p-5">
                                    <h4 class="font-bold text-navy-900 text-base line-clamp-1">{{ $video->title }}</h4>
                                    @if($video->caption)
                                        <p class="text-slate-600 text-sm mt-1 line-clamp-2">{{ $video->caption }}</p>
                                    @endif
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Section 5: Edukasi Kota Makkah & Masjidil Haram (#edukasi) --}}
    @if(!empty($educationItems))
        <section id="edukasi" class="py-16 lg:py-24 bg-white border-t border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <span class="inline-block rounded-full bg-gold-500/15 text-gold-600 font-bold text-xs uppercase tracking-wider px-4 py-1.5 mb-3">
                        Wawasan & Panduan Tanah Suci
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy-900">
                        Edukasi Kota Makkah & Masjidil Haram
                    </h2>
                    <p class="text-slate-600 mt-3 text-base">
                        Kenali tempat-tempat bersejarah dan lokasi mustajab di Kota Makkah serta area Masjidil Haram sebagai bekal persiapan ibadah Umroh & Haji Anda. Klik gambar untuk memperbesar poster.
                    </p>
                </div>

                {{-- Category Filter Tabs --}}
                <div class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2.5 mb-6 sm:mb-10">
                    <button type="button" data-education-filter="all"
                            class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-semibold bg-navy-800 text-white shadow-md transition cursor-pointer">
                        Semua ({{ count($educationItems) }})
                    </button>
                    @foreach($educationCategories as $eduCategory)
                        <button type="button" data-education-filter="{{ $eduCategory }}"
                                class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:border-navy-800 transition cursor-pointer">
                            {{ $eduCategory }} ({{ collect($educationItems)->where('category', $eduCategory)->count() }})
                        </button>
                    @endforeach
                </div>

                {{-- Poster Grid --}}
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach($educationItems as $item)
                        <article data-education-card data-category="{{ $item['category'] }}"
                                 class="group bg-slate-50 rounded-2xl border border-slate-200/90 shadow-2xs hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col min-w-0">
                            <a href="{{ asset($item['image']) }}"
                               data-lightbox-group="education"
                               data-src="{{ asset($item['image']) }}"
                               data-title="{{ $item['title'] }} ({{ $item['category'] }})"
                               data-caption="{{ $item['description'] }}"
                               class="relative block aspect-square bg-navy-950 overflow-hidden cursor-zoom-in">
                                <img src="{{ asset($item['image']) }}"
                                     alt="{{ $item['title'] }} — {{ $item['category'] }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500">
                                <span class="absolute top-2 left-2 rounded-full {{ $item['category'] === 'Masjidil Haram' ? 'bg-navy-900/90 text-white' : 'bg-gold-500 text-navy-950' }} text-[9px] sm:text-[11px] font-bold px-2 py-0.5 sm:px-2.5 sm:py-1 shadow-xs leading-tight">
                                    {{ $item['category'] }}
                                </span>
                                <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 rounded-full bg-navy-950/80 text-white text-[10px] font-medium px-2 py-1 backdrop-blur-xs opacity-90 group-hover:opacity-100">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                                    </svg>
                                    <span class="hidden sm:inline">Perbesar</span>
                                </span>
                            </a>
                            <div class="p-3 sm:p-4 flex-1 flex flex-col">
                                <h3 class="font-bold text-xs sm:text-base text-navy-900 leading-snug">{{ $item['title'] }}</h3>
                                <p class="text-[11px] sm:text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-3">{{ $item['description'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Section 6: Review & Testimoni + Banner CTA (#review) --}}
    <section id="review" class="py-16 lg:py-24 bg-slate-50 border-t border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="inline-block rounded-full bg-amber-50 text-amber-700 font-bold text-xs uppercase tracking-wider px-4 py-1.5 mb-3">
                    Testimoni & Pengalaman Jamaah
                </span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-navy-900">
                    Kata Mereka yang Telah Berangkat Bersama Kami
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                @foreach($testimonials as $testimonial)
                    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 flex flex-col justify-between shadow-2xs">
                        <div>
                            <div class="flex items-center gap-1 text-gold-500 mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $testimonial->rating ? 'fill-current' : 'text-slate-300 fill-current' }}" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-slate-700 text-sm leading-relaxed italic">
                                "{{ $testimonial->quote }}"
                            </p>
                        </div>

                        <div class="flex items-center gap-3 mt-5 pt-4 border-t border-slate-200/80">
                            @if($testimonial->photo_path)
                                <img src="{{ asset($testimonial->photo_path) }}" alt="{{ $testimonial->name }}" class="w-11 h-11 rounded-full object-cover">
                            @else
                                <div class="w-11 h-11 rounded-full bg-navy-800 text-white font-bold flex items-center justify-center text-sm shrink-0">
                                    {{ mb_substr($testimonial->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-bold text-navy-900 text-sm">{{ $testimonial->name }}</p>
                                @if($testimonial->program_label)
                                    <p class="text-xs text-slate-500">{{ $testimonial->program_label }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Closing CTA Banner --}}
            <div class="rounded-3xl islamic-pattern text-white p-8 sm:p-12 text-center shadow-2xl relative overflow-hidden">
                <div class="relative max-w-3xl mx-auto space-y-5">
                    <h3 class="font-serif text-2xl sm:text-4xl font-bold leading-snug">
                        {{ $settings['cta_banner_title'] }}
                    </h3>
                    <p class="text-slate-200 text-base sm:text-lg">
                        {{ $settings['cta_banner_subtitle'] }}
                    </p>
                    <div class="pt-2">
                        <a href="{{ $defaultWaUrl }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-white font-bold px-5 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base shadow-xl transition transform hover:-translate-y-0.5">
                            <x-whatsapp-icon class="w-5 h-5 shrink-0" />
                            <span>Konsultasi Gratis lewat WhatsApp ({{ $settings['whatsapp_display'] }})</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 6: Footer & Kontak (#kontak) --}}
    <footer id="kontak" class="bg-navy-950 text-slate-300 pt-16 pb-24 lg:pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
                {{-- Brand & Profile --}}
                <div class="lg:col-span-4 space-y-4">
                    <div class="inline-block bg-white rounded-2xl px-4 py-2.5">
                        <img src="{{ asset($settings['logo_path']) }}" alt="{{ $settings['company_name'] }}" class="h-10 w-auto object-contain">
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg">{{ $settings['company_name'] }}</h3>
                        <p class="text-gold-400 text-sm font-semibold">{{ $settings['branch_name'] }}</p>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        {{ $settings['footer_description'] }}
                    </p>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $settings['head_office_info'] }}
                    </p>
                </div>

                {{-- Contact & Social Media --}}
                <div class="lg:col-span-4 space-y-4">
                    <h4 class="text-white font-bold text-base">Hubungi Kantor Perwakilan Cirebon</h4>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-slate-400 text-xs uppercase font-semibold tracking-wider">PIC / Pembimbing</p>
                            <p class="text-white font-semibold">{{ $settings['pic_name'] }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-xs uppercase font-semibold tracking-wider">WhatsApp & Telepon</p>
                            <a href="{{ $defaultWaUrl }}" target="_blank" rel="noopener" class="text-emerald-400 hover:text-emerald-300 font-bold text-base">
                                {{ $settings['whatsapp_display'] }}
                            </a>
                        </div>
                        <div>
                            <p class="text-slate-400 text-xs uppercase font-semibold tracking-wider">Alamat Kantor Cirebon</p>
                            <p class="text-slate-200 leading-relaxed">{{ $settings['office_address'] }}</p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <p class="text-slate-400 text-xs uppercase font-semibold tracking-wider mb-2.5">Media Sosial Resmi</p>
                        <div class="flex flex-wrap items-center gap-3">
                            @if(!empty($settings['instagram_url']))
                                <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-pink-600 text-white px-3.5 py-2 text-xs font-semibold transition">
                                    Instagram
                                </a>
                            @endif
                            @if(!empty($settings['facebook_url']))
                                <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-blue-600 text-white px-3.5 py-2 text-xs font-semibold transition">
                                    Facebook
                                </a>
                            @endif
                            @if(!empty($settings['tiktok_url']))
                                <a href="{{ $settings['tiktok_url'] }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-slate-700 text-white px-3.5 py-2 text-xs font-semibold transition">
                                    TikTok
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Google Maps --}}
                <div class="lg:col-span-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <h4 class="text-white font-bold text-base">Lokasi Kantor Sumber, Cirebon</h4>
                        @if(!empty($settings['maps_url']))
                            <a href="{{ $settings['maps_url'] }}" target="_blank" rel="noopener" class="text-xs font-semibold text-gold-400 hover:underline">
                                Buka Google Maps →
                            </a>
                        @endif
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-navy-900 h-56">
                        <iframe
                            title="Lokasi {{ $settings['company_name'] }}"
                            src="https://maps.google.com/maps?q={{ $settings['maps_lat'] }},{{ $settings['maps_lng'] }}&hl=id&z=17&output=embed"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    @if(!empty($settings['maps_url']))
                        <a href="{{ $settings['maps_url'] }}" target="_blank" rel="noopener"
                           class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold py-2.5 transition">
                            Petunjuk Arah via Google Maps
                        </a>
                    @endif
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>© {{ date('Y') }} {{ $settings['company_name'] }} ({{ $settings['branch_name'] }}). Seluruh hak cipta dilindungi.</p>
                <a href="{{ route('admin.login') }}" class="hover:text-gold-400 transition">Admin Panel</a>
            </div>
        </div>
    </footer>

    {{-- Mobile & Tablet Bottom Navigation Bar (disembunyikan di desktop lg+) --}}
    <nav id="floatingBottomNav" aria-label="Navigasi Bawah"
         class="fixed bottom-0 inset-x-0 z-40 lg:hidden bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-[0_-4px_20px_rgba(10,22,56,0.08)] pb-[env(safe-area-inset-bottom)]">
        <div class="grid grid-cols-6 gap-1 px-1.5 py-1.5 max-w-xl mx-auto">
            <a href="#beranda" data-scroll-link data-float-pill
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-xl text-[10px] font-semibold bg-navy-800 text-white transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"/>
                </svg>
                <span class="leading-none truncate max-w-full">Beranda</span>
            </a>
            <a href="#paket" data-scroll-link data-float-pill
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-navy-800 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span class="leading-none truncate max-w-full">Paket</span>
            </a>
            <a href="#legal" data-scroll-link data-float-pill
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-navy-800 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span class="leading-none truncate max-w-full">Legal</span>
            </a>
            <a href="#galeri" data-scroll-link data-float-pill
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-navy-800 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="leading-none truncate max-w-full">Galeri</span>
            </a>
            <a href="#review" data-scroll-link data-float-pill
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-navy-800 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                <span class="leading-none truncate max-w-full">Review</span>
            </a>
            <a href="#kontak" data-scroll-link data-float-pill
               class="flex flex-col items-center justify-center gap-0.5 py-1.5 px-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-navy-800 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span class="leading-none truncate max-w-full">Kontak</span>
            </a>
        </div>
    </nav>

    {{-- Floating WhatsApp Button (dinaikkan di mobile/tablet agar tidak menutupi navbar bawah) --}}
    <a href="{{ $defaultWaUrl }}" target="_blank" rel="noopener" aria-label="Konsultasi WhatsApp"
       class="fixed bottom-20 right-4 lg:bottom-5 lg:right-5 z-40 inline-flex items-center gap-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-3.5 shadow-2xl transition transform hover:scale-105">
        <x-whatsapp-icon class="w-6 h-6 shrink-0" />
        <span class="hidden sm:inline text-sm">Chat {{ $settings['pic_name'] }}</span>
    </a>

    {{-- Lightbox Modal --}}
    <div id="lightboxModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 p-4">
        <button id="lightboxClose" type="button" aria-label="Tutup"
                class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-2xl cursor-pointer">
            ×
        </button>
        <button id="lightboxPrev" type="button" aria-label="Sebelumnya"
                class="absolute left-3 sm:left-6 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-xl cursor-pointer">
            ‹
        </button>
        <div class="max-w-4xl w-full flex flex-col items-center">
            <img id="lightboxImg" src="" alt="" class="max-h-[80vh] w-auto rounded-2xl shadow-2xl object-contain">
            <div class="text-center mt-4 px-4">
                <p id="lightboxTitle" class="text-white font-bold text-base"></p>
                <p id="lightboxCaption" class="text-slate-300 text-sm mt-1"></p>
            </div>
        </div>
        <button id="lightboxNext" type="button" aria-label="Berikutnya"
                class="absolute right-3 sm:right-6 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-xl cursor-pointer">
            ›
        </button>
    </div>

    {{-- Video Modal Player --}}
    <div id="videoModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 p-4">
        <button id="videoModalClose" type="button" aria-label="Tutup Video"
                class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-2xl cursor-pointer">
            ×
        </button>
        <div class="max-w-3xl w-full bg-navy-950 rounded-3xl overflow-hidden border border-white/15 shadow-2xl">
            <video id="videoPlayer" controls playsinline class="w-full max-h-[72vh] bg-black"></video>
            <div class="p-5">
                <h4 id="videoModalTitle" class="text-white font-bold text-lg"></h4>
                <p id="videoModalCaption" class="text-slate-300 text-sm mt-1"></p>
            </div>
        </div>
    </div>

</body>
</html>
