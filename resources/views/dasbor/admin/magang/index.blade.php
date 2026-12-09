@extends('layouts.dasbor')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Program Magang</h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola informasi dan pantau program magang yang tersedia.
            </p>
        </div>

        <a href="{{ route('admin.magang.create') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-900 text-white text-sm font-semibold hover:bg-blue-800 transition">
            <span class="material-symbols-outlined text-lg">add</span>
            Tambah Program Magang
        </a>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Total Program</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">
                {{ $totalMagang }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Program Dibuka</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $magangBuka }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Program Ditutup</p>
            <h2 class="text-3xl font-bold text-red-500 mt-2">
                {{ $magangTutup }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Total Pelamar</p>
            <h2 class="text-3xl font-bold text-blue-900 mt-2">
                {{ $totalPelamar }}
            </h2>
        </div>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Program Magang --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <h2 class="font-bold text-slate-800">Daftar Program Magang</h2>
            <p class="text-sm text-slate-500 mt-1">
                Daftar seluruh program magang yang telah ditambahkan.
            </p>
        </div>

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('admin.magang') }}" method="GET"
            class="p-5 flex flex-col md:flex-row gap-3">

            <input type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama program atau departemen..."
                class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">

            <select name="status"
                class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="buka" {{ $statusAktif === 'buka' ? 'selected' : '' }}>
                    Dibuka
                </option>
                <option value="tutup" {{ $statusAktif === 'tutup' ? 'selected' : '' }}>
                    Ditutup
                </option>
            </select>

            <button type="submit"
                class="px-5 py-3 rounded-xl bg-blue-900 text-white text-sm font-semibold hover:bg-blue-800">
                Cari
            </button>

            <a href="{{ route('admin.magang') }}"
                class="px-5 py-3 rounded-xl bg-slate-100 text-slate-600 text-sm font-semibold text-center hover:bg-slate-200">
                Reset
            </a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Program Magang</th>
                        <th class="px-5 py-4 font-semibold">Departemen</th>
                        <th class="px-5 py-4 font-semibold">Batas Pendaftaran</th>
                        <th class="px-5 py-4 font-semibold text-center">Pelamar</th>
                        <th class="px-5 py-4 font-semibold text-center">Status</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($magang as $item)
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->judul }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $item->kode_ref }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->departemen ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($item->batas_lamaran)->translatedFormat('d F Y') }}
                            </td>

                            <td class="px-5 py-4 text-center font-semibold text-slate-700">
                                {{ $item->lamaran_count }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if($item->status === 'buka')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Dibuka
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Ditutup
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.magang.edit', $item->id) }}"
                                        class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.magang.toggle', $item->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="px-3 py-2 rounded-lg {{ $item->status === 'buka' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} text-xs font-semibold">
                                            {{ $item->status === 'buka' ? 'Tutup' : 'Buka' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.magang.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus program magang ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="px-3 py-2 rounded-lg bg-red-50 text-red-600 text-xs font-semibold hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-600">
                                    Belum ada program magang.
                                </p>
                                <p class="text-sm text-slate-400 mt-1">
                                    Silakan tambahkan program magang terlebih dahulu.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($magang->hasPages())
            <div class="p-5 border-t border-slate-200">
                {{ $magang->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
