@extends('layouts.dasbor')

@section('title', 'Edit Akun')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.akun') }}"
       class="inline-flex items-center gap-2 text-sm text-on-surface-variant hover:text-primary mb-4">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Kembali ke Kelola Akun
    </a>

    <h1 class="text-3xl font-extrabold text-primary tracking-tight">Edit Akun</h1>
    <p class="text-on-surface-variant mt-1">
        Perbarui informasi akun Admin, HRD, atau Pelamar.
    </p>
</div>

<section class="max-w-3xl p-6 rounded-2xl bg-white shadow-sm border border-surface-container">

    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.akun.update', $akun->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div class="mb-5">
            <label for="name" class="block text-sm font-semibold text-primary mb-2">
                Nama Lengkap
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $akun->name) }}"
                required
                class="w-full px-4 py-3 rounded-xl border border-surface-container text-sm focus:ring-2 focus:ring-secondary focus:outline-none">
        </div>

        {{-- Email --}}
        <div class="mb-5">
            <label for="email" class="block text-sm font-semibold text-primary mb-2">
                Email
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $akun->email) }}"
                required
                class="w-full px-4 py-3 rounded-xl border border-surface-container text-sm focus:ring-2 focus:ring-secondary focus:outline-none">
        </div>

        {{-- Role --}}
        <div class="mb-5">
            <label for="role" class="block text-sm font-semibold text-primary mb-2">
                Role Akun
            </label>
            <select
                id="role"
                name="role"
                required
                class="w-full px-4 py-3 rounded-xl border border-surface-container text-sm bg-white focus:ring-2 focus:ring-secondary focus:outline-none">
                <option value="admin" {{ old('role', $akun->role) === 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="hrd" {{ old('role', $akun->role) === 'hrd' ? 'selected' : '' }}>
                    HRD
                </option>
                <option value="pelamar" {{ old('role', $akun->role) === 'pelamar' ? 'selected' : '' }}>
                    Pelamar
                </option>
            </select>
        </div>

        <div class="border-t border-surface-container my-6"></div>

        {{-- Password --}}
        <div class="mb-5">
            <label for="password" class="block text-sm font-semibold text-primary mb-2">
                Password Baru
            </label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                placeholder="Kosongkan jika tidak ingin mengganti password"
                class="w-full px-4 py-3 rounded-xl border border-surface-container text-sm focus:ring-2 focus:ring-secondary focus:outline-none">

            <p class="text-xs text-on-surface-variant mt-2">
                Isi hanya jika ingin mengganti password akun.
            </p>
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-semibold text-primary mb-2">
                Konfirmasi Password Baru
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                placeholder="Ulangi password baru"
                class="w-full px-4 py-3 rounded-xl border border-surface-container text-sm focus:ring-2 focus:ring-secondary focus:outline-none">
        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="{{ route('admin.akun') }}"
               class="px-5 py-3 rounded-xl bg-surface-container-low text-on-surface-variant text-sm font-semibold text-center hover:bg-surface-container">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-container">
                Simpan Perubahan
            </button>
        </div>
    </form>
</section>
@endsection
