<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - EWF CAREER</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: {
                    primary: '#001835', 'primary-container': '#142d4e', secondary: '#3d6188',
                    'tertiary-fixed': '#ffb4c0', 'tertiary-fixed-dim': '#f0627c', 'on-tertiary-container': '#c23a56',
                    'primary-fixed-dim': '#b0c8f1',
                    surface: '#f9f9ff', 'surface-container-low': '#f1f3ff', 'surface-container': '#e8eeff',
                    'on-surface': '#161c27', 'on-surface-variant': '#44474e', outline: '#74777f',
                    error: '#ba1a1a', 'error-container': '#ffdad6',
                },
                fontFamily: { sans: ['Inter', 'sans-serif'] },
            } },
        };
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400; }
        .fill { font-variation-settings: 'FILL' 1, 'wght' 400; }
        .titik { background-image: radial-gradient(currentColor 1.6px, transparent 1.7px); background-size: 12px 12px; }
    </style>
</head>
<body class="bg-surface font-sans text-on-surface antialiased">
<div class="relative min-h-screen overflow-hidden">

    {{-- Latar: foto gedung yang memudar putih kebiruan --}}
    <img src="{{ asset('images/gedung-trillium.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="absolute inset-0 bg-gradient-to-b from-white/80 via-white/40 to-white/70"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-white/60 via-transparent to-white/80"></div>

    {{-- Hiasan gelombang pojok kanan atas --}}
    <svg class="absolute top-0 right-0 w-56 h-36 lg:w-72 lg:h-44 pointer-events-none" viewBox="0 0 260 160" fill="none" aria-hidden="true">
        <path d="M70 0 H260 V135 C190 118 110 66 70 0Z" fill="#142d4e"/>
        <path d="M30 0 H70 C110 66 190 118 260 135 V150 C170 135 80 80 30 0Z" fill="#b0c8f1" opacity=".7"/>
    </svg>

    {{-- Hiasan gelombang pojok kiri bawah --}}
    <svg class="absolute bottom-0 left-0 w-64 h-40 lg:w-96 lg:h-56 pointer-events-none" viewBox="0 0 320 190" fill="none" aria-hidden="true">
        <path d="M0 70 C90 60 190 115 255 190 H0Z" fill="#142d4e"/>
        <path d="M0 30 C120 20 235 95 305 190 H255 C190 115 90 60 0 70Z" fill="#b0c8f1" opacity=".75"/>
    </svg>

    {{-- Titik-titik hiasan --}}
    <div class="hidden lg:block absolute right-10 top-44 w-24 h-20 titik text-primary-fixed-dim pointer-events-none"></div>
    <div class="hidden lg:block absolute left-12 bottom-12 w-24 h-20 titik text-white/80 pointer-events-none"></div>

    {{-- Logo pojok kiri atas --}}
    <a href="{{ url('/') }}" class="hidden lg:flex absolute top-8 left-12 items-center gap-3 z-10">
        <img src="{{ asset('images/logo-ewf.png') }}" alt="Logo PT Equityworld Futures" class="h-14 w-auto">
        <span class="flex flex-col leading-tight">
            <span class="font-extrabold text-primary tracking-tight text-lg">EWF CAREER</span>
            <span class="text-xs text-on-surface-variant">PT Equityworld Futures</span>
        </span>
    </a>

    <div class="relative z-10 min-h-screen flex">

        {{-- Teks sambutan (hanya layar besar) --}}
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center pl-12 xl:pl-20 pr-8">
            <h1 class="text-4xl xl:text-5xl font-light leading-tight tracking-tight text-primary">
                Masuk dan pantau<br>
                <span class="font-extrabold">progres seleksi kariermu.</span>
            </h1>
            <p class="mt-6 max-w-md text-lg text-on-surface-variant leading-relaxed">Lihat seluruh lowongan, kualifikasi, dan program magang dalam satu portal.</p>
            <span class="mt-6 block w-20 h-1 rounded bg-primary-fixed-dim"></span>
        </div>

        {{-- Kartu formulir --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center px-4 sm:px-6 py-10">
            <div class="w-full max-w-md rounded-3xl bg-white shadow-2xl shadow-primary/10 border border-white p-7 sm:p-9">

                <a href="{{ url('/') }}" class="flex items-center justify-center gap-3">
                    <img src="{{ asset('images/logo-ewf.png') }}" alt="Logo PT Equityworld Futures" class="h-12 w-auto">
                    <span class="flex flex-col leading-tight">
                        <span class="font-extrabold text-primary tracking-tight">EWF CAREER</span>
                        <span class="text-[11px] text-on-surface-variant">PT Equityworld Futures</span>
                    </span>
                </a>

                <h2 class="mt-6 text-center text-3xl font-extrabold text-primary tracking-tight">Masuk ke Akun</h2>
                <p class="mt-2 text-center text-on-surface-variant">Silakan masukkan email dan kata sandi Anda.</p>

                @if (request('terkunci'))
                    <div class="mt-6 p-3 rounded-lg bg-surface-container text-primary text-sm flex items-start gap-2">
                        <span class="material-symbols-outlined fill text-[20px] text-on-tertiary-container">lock</span>
                        <span>Silakan masuk atau <a href="{{ route('register') }}" class="font-semibold underline">daftar akun</a> untuk melihat detail lowongan dan melamar.</span>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mt-6 p-3 rounded-lg bg-surface-container text-primary text-sm">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mt-6 p-3 rounded-lg bg-error-container text-error text-sm flex items-start gap-2">
                        <span class="material-symbols-outlined text-[20px]">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-primary">Email</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">mail</span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   placeholder="nama@email.com"
                                   class="w-full h-12 pl-11 pr-3 rounded-lg bg-white border border-surface-container text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary transition">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-semibold text-primary">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-secondary hover:text-primary font-semibold">Lupa kata sandi?</a>
                            @endif
                        </div>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">lock</span>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="w-full h-12 pl-11 pr-12 rounded-lg bg-white border border-surface-container text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary transition">
                            <button type="button" onclick="togglePassword()" class="absolute right-3 text-outline hover:text-primary" aria-label="Tampilkan kata sandi">
                                <span id="eye-icon" class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-on-surface-variant cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-primary"> Ingat saya
                    </label>

                    <button type="submit" class="w-full h-12 rounded-lg bg-primary-container text-white font-semibold hover:bg-primary transition-colors shadow-md">
                        Masuk
                    </button>
                </form>

                @if (Route::has('register'))
                    <div class="mt-6 flex items-center gap-3 text-sm text-outline">
                        <span class="flex-1 h-px bg-surface-container"></span> atau <span class="flex-1 h-px bg-surface-container"></span>
                    </div>
                    <p class="mt-5 text-center text-sm text-on-surface-variant">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-secondary hover:text-primary">Daftar Akun</a>
                    </p>
                @endif
                <p class="mt-4 text-center text-sm"><a href="{{ url('/') }}" class="text-on-surface-variant hover:text-primary">Kembali ke Beranda</a></p>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        var input = document.getElementById('password'), icon = document.getElementById('eye-icon');
        var tersembunyi = input.type === 'password';
        input.type = tersembunyi ? 'text' : 'password';
        icon.textContent = tersembunyi ? 'visibility_off' : 'visibility';
    }
</script>
    @include('partials.interaktif')
</body>
</html>