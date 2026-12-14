@extends('layouts.dasbor')

@section('title', 'Data Pelamar')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Pelamar</h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola kandidat dan pantau proses rekrutmen lowongan kerja maupun program magang.
        </p>
    </div>

    {{-- TOTAL LAMARAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Data Lamaran</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">
                {{ $pelamar->total() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Seluruh lamaran yang masuk</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Menunggu / Ditinjau</p>
            <p class="mt-2 text-3xl font-bold text-yellow-600">
                {{ \App\Models\Lamaran::whereIn('status', ['menunggu', 'ditinjau'])->count() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Perlu pemeriksaan HRD</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Tahap Seleksi</p>
            <p class="mt-2 text-3xl font-bold text-purple-600">
                {{ \App\Models\Lamaran::where('status', 'tahap_seleksi')->count() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Sedang mengikuti proses seleksi</p>
        </div>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form action="{{ route('hrd.pelamar') }}" method="GET">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div class="md:col-span-2">
                    <label for="cari" class="mb-2 block text-sm font-medium text-gray-700">
                        Cari Pelamar
                    </label>
                    <input
                        type="text"
                        name="cari"
                        id="cari"
                        value="{{ $cari }}"
                        placeholder="Nama, email, nomor registrasi, atau posisi..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="kategori" class="mb-2 block text-sm font-medium text-gray-700">
                        Kategori
                    </label>
                    <select
                        name="kategori"
                        id="kategori"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none"
                    >
                        <option value="">Semua Kategori</option>
                        <option value="karier" {{ $kategori == 'karier' ? 'selected' : '' }}>
                            Lowongan Kerja
                        </option>
                        <option value="magang" {{ $kategori == 'magang' ? 'selected' : '' }}>
                            Program Magang
                        </option>
                    </select>
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                        Status Lamaran
                    </label>
                    <select
                        name="status"
                        id="status"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none"
                    >
                        <option value="">Semua Status</option>
                        @foreach ($statusList as $key => $label)
                            <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button
                    type="submit"
                    class="rounded-lg bg-[#142B4D] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#24466D]"
                >
                    Cari Data
                </button>

                <a
                    href="{{ route('hrd.pelamar') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"
                >
                    Reset Filter
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL PELAMAR --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-5 py-4">
            <div>
                <h2 class="font-semibold text-gray-800">Daftar Pelamar</h2>
                <p class="mt-1 text-xs text-gray-500">
                    Menampilkan {{ $pelamar->count() }} dari {{ $pelamar->total() }} data
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Pelamar</th>
                        <th class="px-5 py-4 font-semibold">Nomor Registrasi</th>
                        <th class="px-5 py-4 font-semibold">Posisi Dilamar</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Daftar</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($pelamar as $index => $item)
                        @php
                            $warnaStatus = match ($item->status) {
                                'menunggu' => 'bg-yellow-100 text-yellow-700',
                                'ditinjau' => 'bg-blue-100 text-blue-700',
                                'lolos_administrasi' => 'bg-green-100 text-green-700',
                                'tidak_lolos' => 'bg-red-100 text-red-700',
                                'tahap_seleksi' => 'bg-purple-100 text-purple-700',
                                'diterima' => 'bg-emerald-100 text-emerald-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $pelamar->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $item->user->name ?? 'Nama tidak tersedia' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $item->user->email ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-700">
                                {{ $item->no_registrasi }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $item->lowongan->judul ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if (($item->lowongan->kategori ?? '') == 'magang')
                                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-700">
                                        Magang
                                    </span>
                                @else
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                        Karier
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $statusList[$item->status] ?? ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a
                                    href="{{ route('hrd.pelamar.detail', $item->id) }}"
                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg bg-[#142B4D] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#24466D]"
                                >
                                    <span class="material-symbols-outlined text-base">manage_search</span>
                                    Detail & Proses
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="mb-3 text-4xl">📋</span>
                                    <p class="font-semibold text-gray-700">
                                        Data pelamar belum ditemukan
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Belum ada lamaran atau data tidak sesuai dengan filter pencarian.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($pelamar->hasPages())
            <div class="border-t border-gray-200 px-5 py-4">
                {{ $pelamar->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
