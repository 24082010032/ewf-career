@extends('layouts.dasbor')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.hrd') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-900 transition mb-3">
                <span>&larr;</span>
                Kembali ke Kelola HRD
            </a>

            <h1 class="text-2xl font-bold text-slate-800">Tambah Akun HRD</h1>
            <p class="text-sm text-gray-500 mt-1">
                Tambahkan akun baru untuk HRD atau recruiter perusahaan.
            </p>
        </div>

        <div class="hidden sm:flex items-center justify-center w-14 h-14 rounded-2xl bg-blue-50 text-blue-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 5h6m-3-3v6"/>
            </svg>
        </div>
    </div>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700 text-sm mb-2">
                Terdapat kesalahan pada pengisian form:
            </p>
            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="bg-slate-50 border-b border-gray-200 px-6 py-5">
            <h2 class="font-semibold text-slate-800">Informasi Akun</h2>
            <p class="text-sm text-gray-500 mt-1">
                Lengkapi informasi berikut untuk membuat akun HRD.
            </p>
        </div>

        <form action="{{ route('admin.hrd.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            {{-- Data HRD --}}
            <div>
                <h3 class="text-sm font-semibold text-slate-800 mb-4">
                    Data Pengguna
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap HRD <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-100 outline-none transition"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="contoh@perusahaan.com"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-100 outline-none transition"
                        >
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Password --}}
            <div>
                <h3 class="text-sm font-semibold text-slate-800 mb-4">
                    Keamanan Akun
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 text-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-100 outline-none transition"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password', 'eye-password', 'eye-off-password')"
                                class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-400 hover:text-blue-900"
                                aria-label="Tampilkan password"
                            >
                                <svg id="eye-password" xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <svg id="eye-off-password" xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.7 10.7 0 0112 5c6.25 0 9.75 7 9.75 7a15.5 15.5 0 01-3.1 3.9M6.2 6.2C3.7 8 2.25 12 2.25 12s3.5 7 9.75 7c1.1 0 2.1-.2 3-.5"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 text-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-100 outline-none transition"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password_confirmation', 'eye-confirmation', 'eye-off-confirmation')"
                                class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-400 hover:text-blue-900"
                                aria-label="Tampilkan konfirmasi password"
                            >
                                <svg id="eye-confirmation" xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <svg id="eye-off-confirmation" xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.7 10.7 0 0112 5c6.25 0 9.75 7 9.75 7a15.5 15.5 0 01-3.1 3.9M6.2 6.2C3.7 8 2.25 12 2.25 12s3.5 7 9.75 7c1.1 0 2.1-.2 3-.5"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Informasi Role --}}
            <div class="rounded-xl bg-blue-50 border border-blue-100 p-4 flex gap-3">
                <div class="text-blue-900 mt-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 9v3m0 4h.01M10.3 3.8L1.9 18.2A2 2 0 003.6 21h16.8a2 2 0 001.7-2.8L13.7 3.8a2 2 0 00-3.4 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-blue-950">Informasi Akun</p>
                    <p class="text-sm text-blue-900 mt-1 leading-relaxed">
                        Akun ini akan otomatis memiliki role <strong>HRD</strong> dan status
                        <strong>Aktif</strong>. HRD dapat langsung login menggunakan email
                        dan password yang dibuat oleh Admin.
                    </p>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.hrd') }}"
                   class="inline-flex justify-center items-center px-5 py-3 rounded-xl border border-gray-300 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex justify-center items-center gap-2 px-6 py-3 rounded-xl bg-blue-950 text-white text-sm font-semibold hover:bg-blue-900 shadow-sm transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Simpan Akun HRD
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    function togglePassword(inputId, eyeId, eyeOffId) {
        const input = document.getElementById(inputId);
        const eye = document.getElementById(eyeId);
        const eyeOff = document.getElementById(eyeOffId);

        if (input.type === 'password') {
            input.type = 'text';
            eye.classList.add('hidden');
            eyeOff.classList.remove('hidden');
        } else {
            input.type = 'password';
            eye.classList.remove('hidden');
            eyeOff.classList.add('hidden');
        }
    }
</script>
@endsection
