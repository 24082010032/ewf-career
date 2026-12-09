
@extends('layouts.dasbor')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('admin.magang') }}"
            class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-900 mb-4">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali ke Program Magang
        </a>

        <h1 class="text-2xl font-bold text-slate-800">Edit Program Magang</h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi program magang yang sudah tersedia.
        </p>
    </div>

    {{-- Error Validasi --}}
    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
            <p class="font-semibold mb-2">Terdapat kesalahan pada data:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('admin.magang.update', $magang->id) }}"
        method="POST"
        class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6">

        @csrf
        @method('PUT')

        <div>
            <h2 class="font-bold text-slate-800">Informasi Program</h2>
            <p class="text-sm text-slate-500 mt-1">
                Ubah identitas dan informasi program magang.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Kode Referensi --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Kode Referensi
                </label>
                <input type="text"
                    name="kode_ref"
                    value="{{ old('kode_ref', $magang->kode_ref) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
            </div>

            {{-- Judul --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Program Magang
                </label>
                <input type="text"
                    name="judul"
                    value="{{ old('judul', $magang->judul) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
            </div>

            {{-- Departemen --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Departemen
                </label>
                <input type="text"
                    name="departemen"
                    value="{{ old('departemen', $magang->departemen) }}"
                    placeholder="Contoh: Human Capital Management"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
            </div>

            {{-- Batas Pendaftaran --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Batas Pendaftaran
                </label>
                <input type="date"
                    name="batas_lamaran"
                    value="{{ old('batas_lamaran', $magang->batas_lamaran?->format('Y-m-d')) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
            </div>

        </div>

        <div class="border-t border-slate-100"></div>

        {{-- Deskripsi --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Deskripsi Program
            </label>
            <textarea name="deskripsi"
                rows="4"
                placeholder="Jelaskan gambaran umum program magang..."
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('deskripsi', $magang->deskripsi) }}</textarea>
        </div>

        {{-- Tanggung Jawab --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Tanggung Jawab
            </label>
            <textarea name="tanggung_jawab"
                rows="4"
                placeholder="Tuliskan tugas dan tanggung jawab peserta magang..."
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('tanggung_jawab', $magang->tanggung_jawab) }}</textarea>
        </div>

        {{-- Kualifikasi --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Kualifikasi
            </label>
            <textarea name="kualifikasi"
                rows="4"
                placeholder="Tuliskan persyaratan atau kualifikasi peserta..."
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('kualifikasi', $magang->kualifikasi) }}</textarea>
        </div>

        {{-- Benefit --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Benefit
            </label>
            <textarea name="benefit"
                rows="3"
                placeholder="Tuliskan fasilitas atau manfaat yang diperoleh peserta..."
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('benefit', $magang->benefit) }}</textarea>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Status Program
            </label>
            <select name="status" required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">

                <option value="buka"
                    {{ old('status', $magang->status) === 'buka' ? 'selected' : '' }}>
                    Dibuka
                </option>

                <option value="tutup"
                    {{ old('status', $magang->status) === 'tutup' ? 'selected' : '' }}>
                    Ditutup
                </option>

            </select>
        </div>

        {{-- Tombol --}}
        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-slate-100">

            <a href="{{ route('admin.magang') }}"
                class="px-5 py-3 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold text-center hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                class="px-6 py-3 rounded-xl bg-blue-900 text-white text-sm font-semibold hover:bg-blue-800">
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>
@endsection
