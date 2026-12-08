@extends('layouts.dasbor')

@section('title', 'Detail Pekerjaan')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <a href="{{ route('admin.dasbor') }}" class="hover:text-blue-700">Dasbor</a>
                <span>/</span>
                <a href="{{ route('admin.pekerjaan') }}" class="hover:text-blue-700">Monitoring Pekerjaan</a>
                <span>/</span>
                <span class="text-slate-700">Detail</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142B4D]">
                Detail Pekerjaan
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Informasi lowongan dan daftar pelamar yang mendaftar.
            </p>
        </div>

        <a href="{{ route('admin.pekerjaan') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 transition">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali
        </a>
    </div>

    {{-- INFORMASI LOWONGAN --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-[#142B4D] to-[#315B89] p-6 sm:p-8 text-white relative overflow-hidden">
            <div class="absolute -right-10 -top-16 w-48 h-48 rounded-full bg-white/10"></div>
            <div class="absolute right-28 -bottom-24 w-40 h-40 rounded-full bg-white/5"></div>

            <div class="relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-bold tracking-wide">
                        {{ $pekerjaan->kode_ref }}
                    </span>

                    <span class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $pekerjaan->status === 'buka' ? 'bg-emerald-400/20 text-emerald-100' : 'bg-orange-400/20 text-orange-100' }}">
                        {{ $pekerjaan->status === 'buka' ? 'Lowongan Dibuka' : 'Lowongan Ditutup' }}
                    </span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-extrabold mb-3">
                    {{ $pekerjaan->judul }}
                </h2>

                <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm text-blue-100">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">business</span>
                        {{ $pekerjaan->departemen ?: 'Departemen belum diisi' }}
                    </span>

                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">work</span>
                        {{ $pekerjaan->tipe }}
                    </span>

                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">location_on</span>
                        Surabaya
                    </span>
                </div>
            </div>
        </div>

        {{-- STATISTIK PELAMAR --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 p-5 sm:p-6">

            <div class="rounded-2xl bg-blue-50 p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-blue-700">Total Pelamar</span>
                    <span class="material-symbols-outlined text-blue-500">groups</span>
                </div>
                <p class="text-2xl font-extrabold text-blue-900">
                    {{ $pekerjaan->lamaran_count }}
                </p>
            </div>

            <div class="rounded-2xl bg-amber-50 p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-amber-700">Dalam Proses</span>
                    <span class="material-symbols-outlined text-amber-500">hourglass_top</span>
                </div>
                <p class="text-2xl font-extrabold text-amber-900">
                    {{ $pekerjaan->pelamar_dalam_proses_count }}
                </p>
            </div>

            <div class="rounded-2xl bg-emerald-50 p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-emerald-700">Diterima</span>
                    <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                </div>
                <p class="text-2xl font-extrabold text-emerald-900">
                    {{ $pekerjaan->pelamar_diterima_count }}
                </p>
            </div>

            <div class="rounded-2xl bg-rose-50 p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-rose-700">Tidak Lolos</span>
                    <span class="material-symbols-outlined text-rose-500">cancel</span>
                </div>
                <p class="text-2xl font-extrabold text-rose-900">
                    {{ $pekerjaan->pelamar_ditolak_count }}
                </p>
            </div>

        </div>
    </div>

    {{-- INFORMASI DETAIL --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-6">

            <div>
                <h3 class="font-extrabold text-[#142B4D] text-lg mb-3">
                    Deskripsi Pekerjaan
                </h3>
                <p class="text-sm text-slate-600 leading-7 whitespace-pre-line">
                    {{ $pekerjaan->deskripsi ?: 'Belum ada deskripsi pekerjaan.' }}
                </p>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <h3 class="font-extrabold text-[#142B4D] text-lg mb-3">
                    Tanggung Jawab
                </h3>
                <p class="text-sm text-slate-600 leading-7 whitespace-pre-line">
                    {{ $pekerjaan->tanggung_jawab ?: 'Belum ada informasi tanggung jawab.' }}
                </p>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <h3 class="font-extrabold text-[#142B4D] text-lg mb-3">
                    Kualifikasi
                </h3>
                <p class="text-sm text-slate-600 leading-7 whitespace-pre-line">
                    {{ $pekerjaan->kualifikasi ?: 'Belum ada informasi kualifikasi.' }}
                </p>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <h3 class="font-extrabold text-[#142B4D] text-lg mb-3">
                    Benefit
                </h3>
                <p class="text-sm text-slate-600 leading-7 whitespace-pre-line">
                    {{ $pekerjaan->benefit ?: 'Belum ada informasi benefit.' }}
                </p>
            </div>

        </div>

        {{-- INFORMASI TAMBAHAN --}}
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 h-fit">

            <h3 class="font-extrabold text-[#142B4D] text-lg mb-5">
                Informasi Lowongan
            </h3>

            <div class="space-y-5">

                <div>
                    <p class="text-xs text-slate-400 mb-1">Kode Referensi</p>
                    <p class="text-sm font-bold text-slate-700">
                        {{ $pekerjaan->kode_ref }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-1">Departemen</p>
                    <p class="text-sm font-bold text-slate-700">
                        {{ $pekerjaan->departemen ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-1">Tipe Pekerjaan</p>
                    <p class="text-sm font-bold text-slate-700">
                        {{ $pekerjaan->tipe }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-1">Pengalaman Minimal</p>
                    <p class="text-sm font-bold text-slate-700">
                        {{ $pekerjaan->min_pengalaman ?: 'Tidak ditentukan' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-1">Batas Lamaran</p>
                    <p class="text-sm font-bold text-slate-700">
                        {{ $pekerjaan->batas_lamaran ? \Carbon\Carbon::parse($pekerjaan->batas_lamaran)->translatedFormat('d F Y') : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-1">Lokasi</p>
                    <p class="text-sm font-bold text-slate-700">
                        Surabaya
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400 mb-1">Status Lowongan</p>
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold
                        {{ $pekerjaan->status === 'buka' ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700' }}">
                        {{ ucfirst($pekerjaan->status) }}
                    </span>
                </div>

            </div>
        </div>

    </div>

    {{-- DAFTAR PELAMAR --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-lg font-extrabold text-[#142B4D]">
                        Daftar Pelamar
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Pelamar yang sudah mendaftarkan diri pada lowongan ini.
                    </p>
                </div>

                <span class="text-xs font-bold px-3 py-2 rounded-xl bg-blue-50 text-blue-700">
                    {{ $pekerjaan->lamaran->count() }} Pelamar
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Pelamar</th>
                        <th class="px-6 py-4">Nomor Registrasi</th>
                        <th class="px-6 py-4">Tanggal Melamar</th>
                        <th class="px-6 py-4">Status Seleksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($pekerjaan->lamaran as $index => $lamaran)

                        <tr class="hover:bg-blue-50/40 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-700">
                                    {{ $lamaran->user->name ?? 'Pengguna tidak tersedia' }}
                                </div>
                                <div class="text-xs text-slate-400 mt-1">
                                    {{ $lamaran->user->email ?? '-' }}
                                </div>
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-600">
                                {{ $lamaran->no_registrasi }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $lamaran->created_at ? $lamaran->created_at->translatedFormat('d M Y') : '-' }}
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $warnaStatus = match ($lamaran->status) {
                                        'diterima' => 'bg-emerald-100 text-emerald-700',
                                        'tidak_lolos' => 'bg-rose-100 text-rose-700',
                                        'menunggu' => 'bg-amber-100 text-amber-700',
                                        'ditinjau' => 'bg-blue-100 text-blue-700',
                                        'lolos_administrasi' => 'bg-indigo-100 text-indigo-700',
                                        'tahap_seleksi' => 'bg-purple-100 text-purple-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $warnaStatus }}">
                                    {{ $lamaran->statusLabel() }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="material-symbols-outlined text-5xl text-slate-300 mb-3">
                                        person_search
                                    </span>
                                    <p class="font-bold text-slate-600">
                                        Belum ada pelamar
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        Pelamar yang mendaftar akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
