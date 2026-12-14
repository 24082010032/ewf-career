@extends('layouts.dasbor')

@section('title', 'Lowongan Kerja')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Monitoring Lowongan Kerja
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Pantau informasi lowongan kerja dan jumlah pelamar yang masuk.
        </p>
    </div>

    {{-- Informasi --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-blue-600">info</span>
            <div>
                <p class="font-semibold text-blue-900">Informasi HRD</p>
                <p class="mt-1 text-sm text-blue-800">
                    Halaman ini digunakan untuk memantau lowongan kerja yang
                    telah dibuat oleh Admin. HRD hanya dapat melihat informasi
                    dan jumlah pelamar.
                </p>
            </div>
        </div>
    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('hrd.lowongan') }}" method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Cari Lowongan
                </label>
                <input
                    type="text"
                    name="cari"
                    value="{{ $cari }}"
                    placeholder="Cari judul atau departemen..."
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Status Lowongan
                </label>
                <select
                    name="status"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Semua Status</option>
                    <option value="buka" {{ $status === 'buka' ? 'selected' : '' }}>
                        Dibuka
                    </option>
                    <option value="tutup" {{ $status === 'tutup' ? 'selected' : '' }}>
                        Ditutup
                    </option>
                </select>
            </div>

            <div class="flex gap-2 md:col-span-3">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#142B4D] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#24466D]"
                >
                    <span class="material-symbols-outlined text-lg">search</span>
                    Cari
                </button>

                <a
                    href="{{ route('hrd.lowongan') }}"
                    class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Lowongan --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Lowongan Kerja</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Total {{ $lowongan->total() }} lowongan ditemukan
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Posisi</th>
                        <th class="px-5 py-4">Departemen</th>
                        <th class="px-5 py-4">Tipe</th>
                        <th class="px-5 py-4 text-center">Jumlah Pelamar</th>
                        <th class="px-5 py-4">Batas Lamaran</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($lowongan as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 text-slate-500">
                                {{ $lowongan->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->judul }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $item->kode_ref }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->departemen ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->tipe }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 font-semibold text-blue-700">
                                    {{ $item->lamaran_count }} Pelamar
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->batas_lamaran
                                    ? \Carbon\Carbon::parse($item->batas_lamaran)->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($item->status === 'buka')
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Dibuka
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Ditutup
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <span class="material-symbols-outlined text-4xl text-slate-300">
                                    work_off
                                </span>
                                <p class="mt-2 font-semibold text-slate-600">
                                    Belum ada lowongan kerja
                                </p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Data lowongan yang dibuat Admin akan tampil di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($lowongan->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $lowongan->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
