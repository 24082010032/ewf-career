<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun - EWF CAREER</title>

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
                Bergabunglah Bersama Kami untuk
                <span class="font-extrabold">Masa Depan Karier</span>
                yang Lebih Baik
            </h1>
            <p class="mt-6 max-w-md text-lg text-on-surface-variant leading-relaxed">Daftar sekarang dan temukan peluang terbaik di EWF CAREER.</p>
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

                <h2 class="mt-6 text-center text-3xl font-extrabold text-primary tracking-tight">Daftar Akun</h2>
                <p class="mt-2 text-center text-on-surface-variant">Lengkapi data diri Anda untuk melanjutkan.</p>

                <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                    @csrf

                    {{-- Nama lengkap --}}
                    <div class="space-y-1.5">
                        <label for="name" class="block text-sm font-semibold text-primary">Nama Lengkap</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">person</span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full h-12 pl-11 pr-3 rounded-lg bg-white border {{ $errors->has('name') ? 'border-error' : 'border-surface-container' }} text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary transition">
                        </div>
                        @error('name')<p class="text-xs text-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-primary">Email</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">mail</span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                   placeholder="nama@email.com"
                                   class="w-full h-12 pl-11 pr-3 rounded-lg bg-white border {{ $errors->has('email') ? 'border-error' : 'border-surface-container' }} text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary transition">
                        </div>
                        @error('email')<p class="text-xs text-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-semibold text-primary">Password</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">lock</span>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   placeholder="Masukkan password"
                                   class="w-full h-12 pl-11 pr-12 rounded-lg bg-white border {{ $errors->has('password') ? 'border-error' : 'border-surface-container' }} text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary transition">
                            <button type="button" onclick="togglePassword('password', 'eye-1')" class="absolute right-3 text-outline hover:text-primary" aria-label="Tampilkan password">
                                <span id="eye-1" class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                        @error('password')<p class="text-xs text-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Konfirmasi password --}}
                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-sm font-semibold text-primary">Konfirmasi Password</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">lock</span>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   placeholder="Konfirmasi password"
                                   class="w-full h-12 pl-11 pr-12 rounded-lg bg-white border {{ $errors->has('password_confirmation') ? 'border-error' : 'border-surface-container' }} text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary transition">
                            <button type="button" onclick="togglePassword('password_confirmation', 'eye-2')" class="absolute right-3 text-outline hover:text-primary" aria-label="Tampilkan konfirmasi password">
                                <span id="eye-2" class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                        @error('password_confirmation')<p class="text-xs text-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="w-full h-12 mt-2 rounded-lg bg-primary-container text-white font-semibold hover:bg-primary transition-colors shadow-md">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="mt-6 flex items-center gap-3 text-sm text-outline">
                    <span class="flex-1 h-px bg-surface-container"></span> atau <span class="flex-1 h-px bg-surface-container"></span>
                </div>
                <p class="mt-5 text-center text-sm text-on-surface-variant">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-secondary hover:text-primary">Masuk</a>
                </p>
                <p class="mt-4 text-center text-sm"><a href="{{ url('/') }}" class="text-on-surface-variant hover:text-primary">Kembali ke Beranda</a></p>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        var input = document.getElementById(inputId), icon = document.getElementById(iconId);
        var tersembunyi = input.type === 'password';
        input.type = tersembunyi ? 'text' : 'password';
        icon.textContent = tersembunyi ? 'visibility_off' : 'visibility';
    }
</script>
    @include('partials.interaktif')
</body>
</html>