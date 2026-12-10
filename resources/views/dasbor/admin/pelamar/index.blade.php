@extends('layouts.dasbor')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Monitoring Pelamar</h1>
        <p class="text-sm text-slate-500 mt-1">
            Pantau seluruh pendaftaran pelamar kerja dan program magang.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Total Pelamar</p>
            <h2 class="text-3xl font-bold text-blue-900 mt-2">
                {{ $totalPelamar }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Menunggu</p>
            <h2 class="text-3xl font-bold text-amber-500 mt-2">
                {{ $totalMenunggu }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Sedang Diproses</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $totalDiproses }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Diterima</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $totalDiterima }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Tidak Lolos</p>
            <h2 class="text-3xl font-bold text-red-500 mt-2">
                {{ $totalDitolak }}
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

    {{-- Tabel Pelamar --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <h2 class="font-bold text-slate-800">Daftar Seluruh Pelamar</h2>
            <p class="text-sm text-slate-500 mt-1">
                Data pendaftaran lowongan pekerjaan dan program magang.
            </p>
        </div>

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('admin.pelamar') }}" method="GET"
            class="p-5 flex flex-col md:flex-row gap-3">

            <input type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama, email, nomor registrasi, atau posisi..."
                class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">

            <select name="kategori"
                class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">

                <option value="">Semua Kategori</option>

                <option value="karier" {{ $kategoriAktif === 'karier' ? 'selected' : '' }}>
                    Pekerjaan
                </option>

                <option value="magang" {{ $kategoriAktif === 'magang' ? 'selected' : '' }}>
                    Magang
                </option>
            </select>

            <select name="status"
                class="rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">

                <option value="">Semua Status</option>

                @foreach($daftarStatus as $key => $label)
                    <option value="{{ $key }}"
                        {{ $statusAktif === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                class="px-5 py-3 rounded-xl bg-blue-900 text-white text-sm font-semibold hover:bg-blue-800">
                Cari
            </button>

            <a href="{{ route('admin.pelamar') }}"
                class="px-5 py-3 rounded-xl bg-slate-100 text-slate-600 text-sm font-semibold text-center hover:bg-slate-200">
                Reset
            </a>

        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Pelamar</th>
                        <th class="px-5 py-4 font-semibold">Nomor Registrasi</th>
                        <th class="px-5 py-4 font-semibold">Posisi Dilamar</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold text-center">Tanggal Daftar</th>
                        <th class="px-5 py-4 font-semibold text-center">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($pelamar as $item)
                        <tr class="hover:bg-slate-50 transition">

                            {{-- Identitas Pelamar --}}
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->user->name ?? 'Pengguna tidak ditemukan' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $item->user->email ?? '-' }}
                                </p>
                            </td>

                            {{-- Nomor Registrasi --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->no_registrasi }}
                            </td>

                            {{-- Posisi --}}
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->lowongan->judul ?? 'Lowongan tidak ditemukan' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $item->lowongan->kode_ref ?? '-' }}
                                </p>
                            </td>

                            {{-- Kategori --}}
                            <td class="px-5 py-4">
                                @if(($item->lowongan->kategori ?? '') === 'magang')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                        Magang
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                        Pekerjaan
                                    </span>
                                @endif
                            </td>

                            {{-- Tanggal Daftar --}}
                            <td class="px-5 py-4 text-center text-slate-600">
                                {{ $item->created_at
                                    ? \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y')
                                    : '-' }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4 text-center">
                                @php
                                    $warnaStatus = [
                                        'menunggu' => 'bg-amber-100 text-amber-700',
                                        'ditinjau' => 'bg-blue-100 text-blue-700',
                                        'lolos_administrasi' => 'bg-cyan-100 text-cyan-700',
                                        'tidak_lolos' => 'bg-red-100 text-red-700',
                                        'tahap_seleksi' => 'bg-indigo-100 text-indigo-700',
                                        'diterima' => 'bg-green-100 text-green-700',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $warnaStatus[$item->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $daftarStatus[$item->status] ?? ucfirst($item->status) }}
                                </span>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-600">
                                    Belum ada data pelamar.
                                </p>
                                <p class="text-sm text-slate-400 mt-1">
                                    Data pendaftaran akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($pelamar->hasPages())
            <div class="p-5 border-t border-slate-200">
                {{ $pelamar->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
