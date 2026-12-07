@extends('layouts.dasbor')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.hrd') }}"
           class="text-sm text-blue-800 hover:underline">
            ← Kembali ke Kelola HRD
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Edit Akun HRD
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi akun HRD.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 max-w-3xl">

        <form action="{{ route('admin.hrd.update', $hrd->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">

                {{-- Nama --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap HRD
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $hrd->name) }}"
                        required
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-800 focus:ring-blue-800"
                    >

                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $hrd->email) }}"
                        required
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-800 focus:ring-blue-800"
                    >

                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-800 focus:ring-blue-800"
                    >

                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-2">
                        Password minimal 8 karakter. Kosongkan jika password tidak ingin diubah.
                    </p>
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-800 focus:ring-blue-800"
                    >
                </div>

                {{-- Informasi Akun --}}
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <div class="flex justify-between items-center gap-3">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Role Akun</p>
                            <p class="text-sm text-gray-500 mt-1">HRD / Recruiter</p>
                        </div>

                        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                            HRD
                        </span>
                    </div>

                    <div class="border-t border-gray-200 my-3"></div>

                    <div class="flex justify-between items-center gap-3">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Status Akun</p>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $hrd->is_active ? 'Akun sedang aktif' : 'Akun sedang nonaktif' }}
                            </p>
                        </div>

                        @if ($hrd->is_active)
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                Aktif
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                Nonaktif
                            </span>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-5 border-t border-gray-200">

                <a href="{{ route('admin.hrd') }}"
                   class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-600 text-sm font-medium text-center hover:bg-gray-50">
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-900 text-white text-sm font-semibold hover:bg-blue-800 transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

</div>
@endsection
