@extends('layouts.dasbor')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-50 via-blue-50 to-blue-100 px-7 py-7">
        <div class="relative z-10 max-w-2xl">
            <a href="{{ route('admin.hrd') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:text-blue-900 transition">
                <span class="text-lg">&larr;</span>
                Kembali ke Kelola HRD
            </a>

            <h1 class="mt-6 text-3xl md:text-4xl font-bold tracking-tight text-slate-900">
                Tambah Akun HRD
            </h1>

            <p class="mt-2 text-base text-slate-600">
                Buat akun baru untuk HRD atau recruiter perusahaan.
            </p>
        </div>

        {{-- ILUSTRASI GEDUNG --}}
        <div class="absolute right-0 bottom-0 top-0 hidden md:flex items-end opacity-60">
            <svg viewBox="0 0 420 230" class="w-[390px] h-auto" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <path d="M20 230V95L145 20V230H20Z" fill="#B7C9E8"/>
                <path d="M145 230V65L270 0V230H145Z" fill="#7896C4"/>
                <path d="M270 230V105L390 48V230H270Z" fill="#A7BDE0"/>
                <path d="M20 95L145 20V230H20V95Z" stroke="#5576A9" stroke-width="2"/>
                <path d="M145 65L270 0V230H145V65Z" stroke="#5576A9" stroke-width="2"/>
                <path d="M270 105L390 48V230H270V105Z" stroke="#5576A9" stroke-width="2"/>
                <g stroke="#FFFFFF" stroke-width="5" opacity=".9">
                    <path d="M48 91V210M82 70V210M115 50V210"/>
                    <path d="M170 70V210M205 52V210M240 35V210"/>
                    <path d="M295 117V210M330 99V210M365 82V210"/>
                    <path d="M20 130H145M20 170H145M145 110H270M145 155H270M270 150H390M270 190H390"/>
                </g>
            </svg>
        </div>
    </div>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700 text-sm mb-2">
                Periksa kembali data yang dimasukkan:
            </p>
            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">

        <form action="{{ route('admin.hrd.store') }}" method="POST" class="p-6 md:p-8">
            @csrf

            {{-- DATA PENGGUNA --}}
            <div class="flex items-start gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path stroke-linecap="round" d="M4 21v-2a8 8 0 0116 0v2"/>
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <h2 class="text-xl font-bold text-slate-900">Data Pengguna</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Lengkapi informasi dasar HRD yang akan dibuat.
                    </p>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- NAMA --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-800 mb-2">
                                Nama Lengkap HRD <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-slate-500">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path stroke-linecap="round" d="M4 21v-2a8 8 0 0116 0v2"/>
                                    </svg>
                                </span>

                                <input type="text" id="name" name="name"
                                       value="{{ old('name') }}"
                                       placeholder="Masukkan nama lengkap"
                                       required
                                       class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-12 pr-4 text-sm text-slate-800 outline-none transition focus:border-blue-800 focus:ring-2 focus:ring-blue-100">
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-800 mb-2">
                                Alamat Email <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-slate-500">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>
                                    </svg>
                                </span>

                                <input type="email" id="email" name="email"
                                       value="{{ old('email') }}"
                                       placeholder="contoh@perusahaan.com"
                                       required
                                       class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-12 pr-4 text-sm text-slate-800 outline-none transition focus:border-blue-800 focus:ring-2 focus:ring-blue-100">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="my-8 border-t border-slate-200"></div>

            {{-- KEAMANAN AKUN --}}
            <div class="flex items-start gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/>
                        <circle cx="12" cy="15" r="1"/>
                    </svg>
                </div>

                <div class="flex-1 min-w-0">
                    <h2 class="text-xl font-bold text-slate-900">Keamanan Akun</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Buat password yang kuat untuk akun HRD.
                    </p>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- PASSWORD --}}
                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-800 mb-2">
                                Password <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-slate-500">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                                        <path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/>
                                        <circle cx="12" cy="15" r="1"/>
                                    </svg>
                                </span>

                                <input type="password" id="password" name="password"
                                       placeholder="Masukkan password"
                                       autocomplete="new-password"
                                       required
                                       class="w-full rounded-xl border border-slate-300 py-3 pl-12 pr-12 text-sm outline-none transition focus:border-blue-800 focus:ring-2 focus:ring-blue-100">

                                <button type="button" onclick="togglePassword('password', this)"
                                        class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 hover:text-blue-900"
                                        aria-label="Tampilkan password">
                                    <svg class="eye-open w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="eye-closed hidden w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" d="m3 3 18 18"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.7 10.7 0 0122 12s-1.3 2.6-3.6 4.5M6.2 6.2C3.7 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 mb-2">
                                Konfirmasi Password <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-slate-500">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                                        <path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3"/>
                                        <circle cx="12" cy="15" r="1"/>
                                    </svg>
                                </span>

                                <input type="password" id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Ulangi password"
                                       autocomplete="new-password"
                                       required
                                       class="w-full rounded-xl border border-slate-300 py-3 pl-12 pr-12 text-sm outline-none transition focus:border-blue-800 focus:ring-2 focus:ring-blue-100">

                                <button type="button" onclick="togglePassword('password_confirmation', this)"
                                        class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 hover:text-blue-900"
                                        aria-label="Tampilkan konfirmasi password">
                                    <svg class="eye-open w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="eye-closed hidden w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" d="m3 3 18 18"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.7 10.7 0 0122 12s-1.3 2.6-3.6 4.5M6.2 6.2C3.7 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- INFORMASI --}}
            <div class="mt-8 flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50 px-5 py-4">
                <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-700 text-white">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                    </svg>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-slate-900">Informasi Akun</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-700">
                        Akun yang dibuat akan otomatis memiliki role HRD dan status aktif.
                        HRD dapat langsung login menggunakan email dan password yang dibuat oleh Admin.
                    </p>
                </div>
            </div>

            {{-- ACTION BUTTON --}}
            <div class="mt-8 flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a href="{{ route('admin.hrd') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-7 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-7 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-950 transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5 3h12l4 4v14H3V3h2Z"/>
                        <path stroke-linecap="round" d="M7 3v6h10V3M7 21v-7h10v7"/>
                    </svg>
                    Simpan Akun HRD
                    <span class="text-lg">&rarr;</span>
                </button>
            </div>

        </form>
    </div>
</div>

{{-- SCRIPT TOMBOL MATA PASSWORD --}}
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const eyeOpen = button.querySelector('.eye-open');
        const eyeClosed = button.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
            button.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
            button.setAttribute('aria-label', 'Tampilkan password');
        }
    }
</script>
@endsection
