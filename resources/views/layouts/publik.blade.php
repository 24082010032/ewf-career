<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - EWF CAREER</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#001835',
                        'primary-container': '#142d4e',
                        secondary: '#3d6188',
                        'tertiary-fixed': '#ffb4c0',
                        'tertiary-fixed-dim': '#f0627c',
                        'on-tertiary-container': '#c23a56',
                        'primary-fixed-dim': '#b0c8f1',
                        surface: '#f9f9ff',
                        'surface-container-low': '#f1f3ff',
                        'surface-container': '#e8eeff',
                        'surface-container-high': '#e3e8f9',
                        'on-surface': '#161c27',
                        'on-surface-variant': '#44474e',
                        outline: '#74777f',
                        error: '#ba1a1a',
                        'error-container': '#ffdad6',
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                },
            },
        };
    </script>
    <style>
        html { scroll-behavior: smooth; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400; }
        .material-symbols-outlined.fill { font-variation-settings: 'FILL' 1, 'wght' 400; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .faq-icon { transform: rotate(180deg); }

        /* Teks berjalan */
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .marquee-track { display: flex; width: max-content; animation: marquee 38s linear infinite; }
        .marquee:hover .marquee-track { animation-play-state: paused; }

        /* Muncul halus saat di-scroll */
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.tampil { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            .marquee-track { animation: none; }
        }
    </style>
    @stack('head')
</head>
<body class="bg-surface font-sans text-on-surface antialiased">

@php
    $masuk = auth()->check();

    // [label, alamat, aktif?] - setiap menu adalah halaman sendiri
    $nav = [
        ['Beranda',        $masuk ? route('home') : route('beranda'), request()->routeIs('beranda', 'home')],
        ['Tentang',        route('tentang'),   request()->routeIs('tentang')],
        ['Lowongan',       route('lowongan'),  request()->routeIs('lowongan')],
        ['Program Magang', route('magang'),    request()->routeIs('magang')],
        ['Legalitas',      route('legalitas'), request()->routeIs('legalitas')],
    ];

    // Data kantor footer: pakai tabel cabang kalau ada isinya, kalau kosong pakai nilai bawaan
    $kantorFooter = \App\Models\Cabang::first();
    $fTelp = $kantorFooter?->telepon ?: '+62 31 6000 3788 (Hunting)';
    $fFax  = $kantorFooter?->fax ?: '+62 31 6000 3688';
    $fPeta = $kantorFooter?->url_peta
        ?: 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Trillium Office & Residence, Jl. Pemuda No. 108-116, Surabaya 60271');
@endphp

{{-- HEADER (latar putih) --}}
<header class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur border-b border-surface-container">
    <div class="h-20 max-w-6xl mx-auto px-6 flex items-center justify-between gap-6">
        <a href="{{ $masuk ? route('home') : route('beranda') }}" class="flex items-center gap-3 shrink-0">
            <img src="{{ asset('images/logo-ewf.png') }}" alt="Logo PT Equityworld Futures" class="h-12 w-auto">
            <span class="flex flex-col leading-tight">
                <span class="font-extrabold text-primary tracking-tight">EWF CAREER</span>
                <span class="text-xs text-on-surface-variant hidden sm:inline">PT Equityworld Futures Surabaya</span>
            </span>
        </a>

        <nav class="hidden lg:flex items-center gap-1 text-sm">
            @foreach ($nav as [$label, $url, $aktif])
                <a href="{{ $url }}"
                   class="px-4 py-2 rounded-lg transition-colors {{ $aktif ? 'bg-surface-container text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 shrink-0 text-sm">
            @auth
                <a href="{{ auth()->user()->dashboardUrl() }}" class="hidden sm:inline-flex px-4 py-2 rounded-lg bg-surface-container text-primary font-semibold hover:bg-primary hover:text-white transition-colors">Dasbor</a>
                <x-avatar-menu />
            @endauth
            @guest
                <a href="{{ route('login') }}" class="px-4 py-2 text-secondary font-semibold hover:text-primary transition-colors">Masuk</a>
                <a href="{{ route('register') }}" class="px-5 py-2 rounded-lg bg-primary text-white font-semibold hover:bg-primary-container transition-colors shadow-sm">Daftar Akun</a>
            @endguest

            <button type="button" id="menu-btn" class="lg:hidden w-10 h-10 grid place-items-center rounded-lg hover:bg-surface-container-low" aria-label="Menu">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div id="menu-mobile" class="hidden lg:hidden border-t border-surface-container bg-white px-6 py-3">
        @foreach ($nav as [$label, $url, $aktif])
            <a href="{{ $url }}" class="block py-2.5 font-medium {{ $aktif ? 'text-primary font-semibold' : 'text-on-surface-variant' }}">{{ $label }}</a>
        @endforeach
    </div>
</header>

<main class="pt-20">
    @yield('content')
</main>

{{-- PEMBERITAHUAN (satu baris, di atas footer) --}}
<div class="max-w-6xl mx-auto px-6 pt-8 pb-8 flex justify-center">
    <p class="flex items-center justify-center gap-2.5 text-base md:text-lg font-semibold text-error md:whitespace-nowrap">
        <span class="material-symbols-outlined fill text-[28px] md:text-[32px] shrink-0" aria-hidden="true">warning</span>
        <span><span class="font-extrabold">Pemberitahuan:</span> Seluruh proses seleksi tidak dipungut biaya apa pun.</span>
    </p>
</div>

{{-- FOOTER (latar biru tua) --}}
<footer id="kontak" class="relative overflow-hidden bg-primary-container text-white scroll-mt-20">

    {{-- Gelombang pojok kanan bawah (tebal, 3 lapis) --}}
    <svg class="absolute bottom-0 right-0 w-[34rem] max-w-full h-64 pointer-events-none" viewBox="0 0 540 260" fill="none" aria-hidden="true" preserveAspectRatio="xMaxYMax slice">
        <path d="M540 20 C470 40 410 110 330 160 C270 197 200 225 130 260 H540Z" fill="#3d6188" opacity=".45"/>
        <path d="M540 80 C490 95 430 140 380 175 C335 205 290 235 235 260 H540Z" fill="#5a85b5" opacity=".5"/>
        <path d="M540 140 C500 150 455 180 420 205 C395 222 370 242 340 260 H540Z" fill="#b0c8f1" opacity=".6"/>
    </svg>

    {{-- Gelombang pojok kiri bawah (2 lapis) --}}
    <svg class="absolute bottom-0 left-0 w-[26rem] max-w-full h-48 pointer-events-none" viewBox="0 0 420 200" fill="none" aria-hidden="true" preserveAspectRatio="xMinYMax slice">
        <path d="M0 40 C60 50 130 100 190 150 C220 175 245 190 270 200 H0Z" fill="#3d6188" opacity=".4"/>
        <path d="M0 105 C45 110 95 140 140 170 C160 183 180 193 200 200 H0Z" fill="#b0c8f1" opacity=".35"/>
    </svg>

    {{-- Gelombang tipis pojok kanan atas --}}
    <svg class="absolute top-0 right-0 w-80 max-w-full h-32 pointer-events-none" viewBox="0 0 320 130" fill="none" aria-hidden="true" preserveAspectRatio="xMaxYMin slice">
        <path d="M320 0 V90 C270 85 225 55 190 0Z" fill="#3d6188" opacity=".4"/>
        <path d="M320 0 V45 C285 42 255 25 235 0Z" fill="#b0c8f1" opacity=".3"/>
    </svg>

    {{-- Titik-titik hiasan --}}
    <svg class="hidden lg:block absolute right-10 bottom-24 w-24 h-20 pointer-events-none text-white/30" aria-hidden="true">
        <defs>
            <pattern id="titik-footer" width="12" height="12" patternUnits="userSpaceOnUse">
                <circle cx="2" cy="2" r="1.6" fill="currentColor"/>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#titik-footer)"/>
    </svg>

    <div class="relative z-10 max-w-6xl mx-auto px-6 pt-12 pb-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/logo-ewf.png') }}" alt="Logo PT Equityworld Futures" class="h-14 w-auto">
                    <span class="font-extrabold tracking-tight">EWF CAREER</span>
                </div>
                <p class="text-sm text-white/80 leading-relaxed">
                    Portal rekrutmen PT Equityworld Futures Surabaya. Membangun profesionalitas berintegritas di industri perdagangan berjangka.
                </p>
            </div>

            <div class="lg:col-span-3">
                <h3 class="font-semibold mb-4">Tautan Cepat</h3>
                <ul class="space-y-2 text-sm text-white/80">
                    @foreach ($nav as [$label, $url, $aktif])
                        <li><a class="hover:text-white hover:underline" href="{{ $url }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h3 class="font-semibold mb-4">Kantor Surabaya</h3>
                <p class="font-bold text-sm tracking-wide">SURABAYA TRILLIUM</p>
                <ul class="mt-3 space-y-2 text-sm text-white/80">
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-[20px]">location_on</span>
                        <span>
                            @if ($kantorFooter?->alamat)
                                {{ $kantorFooter->alamat }}
                            @else
                                Trillium Office &amp; Residence, Lt.2 &amp; 3<br>Jl. Pemuda No. 108-116, Surabaya 60271
                            @endif
                        </span>
                    </li>
                    <li><span class="font-semibold text-white">Telp:</span> {{ $fTelp }}</li>
                    <li><span class="font-semibold text-white">Fax:</span> {{ $fFax }}</li>
                    <li>
                        <a href="{{ $fPeta }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 font-semibold text-primary-fixed-dim hover:text-white">
                            Lihat di Peta <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-white/15 text-sm text-white/70">
            &copy; {{ date('Y') }} PT Equityworld Futures Surabaya. Hak cipta dilindungi.
        </div>
    </div>
</footer>

<script>
    // Menu mobile
    (function () {
        var btn = document.getElementById('menu-btn'), menu = document.getElementById('menu-mobile');
        if (btn && menu) btn.addEventListener('click', function () { menu.classList.toggle('hidden'); });
    })();

    // Muncul halus saat di-scroll
    (function () {
        var els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('tampil'); }); return; }
        var io = new IntersectionObserver(function (items) {
            items.forEach(function (it) { if (it.isIntersecting) { it.target.classList.add('tampil'); io.unobserve(it.target); } });
        }, { threshold: 0.12 });
        els.forEach(function (e) { io.observe(e); });
    })();
</script>
@stack('scripts')
    @include('partials.popup-daftar')
    @include('partials.interaktif')
</body>
</html>