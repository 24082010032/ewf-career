@extends('layouts.dasbor')

@section('title', 'Dasbor Admin')

@section('content')

@php
    $jumlahAdmin = $perRole['admin'] ?? 0;
    $jumlahHrd = $perRole['hrd'] ?? 0;
    $jumlahPelamar = $perRole['pelamar'] ?? 0;
    $totalPengguna = max($totalAkun, 1);

    $persenAdmin = round(($jumlahAdmin / $totalPengguna) * 100);
    $persenHrd = round(($jumlahHrd / $totalPengguna) * 100);
    $persenPelamar = round(($jumlahPelamar / $totalPengguna) * 100);
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold tracking-[0.18em] text-secondary uppercase mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Administration Center
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tight">
                Overview.
            </h1>

            <p class="text-sm text-on-surface-variant mt-2">
                Selamat datang di pusat pengelolaan EWF CAREER.
                Semua kendali sistem dimulai dari sini.
            </p>
        </div>

        <a href="{{ route('admin.akun') }}"
           class="inline-flex items-center justify-center gap-2 bg-primary text-white px-5 py-3 rounded-xl text-sm font-semibold hover:bg-primary-container transition shadow-sm">
            <span class="material-symbols-outlined text-lg">arrow_forward</span>
            Buka Pengelolaan Akun
        </a>
    </section>


    {{-- HERO PANEL --}}
    <section class="relative overflow-hidden rounded-3xl bg-[#142B4B] text-white p-7 md:p-9">
        <div class="absolute right-0 top-0 w-72 h-72 rounded-full border-[45px] border-white/[0.04] translate-x-1/3 -translate-y-1/3"></div>
        <div class="absolute right-32 bottom-0 w-40 h-40 rounded-full bg-white/[0.04] blur-2xl"></div>

        <div class="relative z-10 grid md:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-[11px] tracking-[0.2em] uppercase text-blue-200 font-semibold">
                    PT Equityworld Futures
                </span>

                <h2 class="text-2xl md:text-3xl font-bold leading-snug mt-3 max-w-md">
                    Manage your recruitment ecosystem.
                </h2>

                <p class="text-sm text-blue-100/75 mt-3 max-w-md leading-relaxed">
                    Kelola akun pengguna, pantau informasi rekrutmen,
                    dan kendalikan kebutuhan administrasi website
                    melalui satu platform terintegrasi.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white/[0.09] border border-white/10 rounded-2xl p-5">
                    <span class="material-symbols-outlined text-blue-200 text-2xl">groups</span>
                    <div class="text-3xl font-extrabold mt-4">{{ $totalAkun }}</div>
                    <div class="text-xs text-blue-100/70 mt-1">Total Pengguna</div>
                </div>

                <div class="bg-white/[0.09] border border-white/10 rounded-2xl p-5">
                    <span class="material-symbols-outlined text-blue-200 text-2xl">work</span>
                    <div class="text-3xl font-extrabold mt-4">{{ $lowongan }}</div>
                    <div class="text-xs text-blue-100/70 mt-1">Lowongan Aktif</div>
                </div>

                <div class="col-span-2 bg-white/[0.09] border border-white/10 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-blue-100/70">Total Pendaftaran</div>
                        <div class="text-2xl font-extrabold mt-1">{{ $pendaftaran }}</div>
                    </div>
                    <span class="material-symbols-outlined text-4xl text-blue-200">assignment_turned_in</span>
                </div>
            </div>
        </div>
    </section>


    {{-- STATISTIK DAN DISTRIBUSI --}}
    <section class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        {{-- DISTRIBUSI AKUN --}}
        <div class="lg:col-span-3 bg-white border border-surface-container rounded-2xl p-6 shadow-sm">
            <div class="flex items-start justify-between mb-7">
                <div>
                    <h2 class="font-bold text-primary text-lg">Account Distribution</h2>
                    <p class="text-xs text-on-surface-variant mt-1">
                        Komposisi pengguna berdasarkan hak akses
                    </p>
                </div>
                <span class="material-symbols-outlined text-secondary">donut_large</span>
            </div>

            <div class="space-y-6">

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#172B4D]"></span>
                            <span class="text-sm font-semibold text-primary">Administrator</span>
                        </div>
                        <span class="text-sm font-bold text-primary">
                            {{ $jumlahAdmin }}
                            <span class="text-xs text-outline font-normal">({{ $persenAdmin }}%)</span>
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                        <div class="h-full bg-[#172B4D] rounded-full" style="width: {{ $persenAdmin }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span>
                            <span class="text-sm font-semibold text-primary">HRD / Recruiter</span>
                        </div>
                        <span class="text-sm font-bold text-primary">
                            {{ $jumlahHrd }}
                            <span class="text-xs text-outline font-normal">({{ $persenHrd }}%)</span>
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                        <div class="h-full bg-violet-500 rounded-full" style="width: {{ $persenHrd }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="text-sm font-semibold text-primary">Pelamar</span>
                        </div>
                        <span class="text-sm font-bold text-primary">
                            {{ $jumlahPelamar }}
                            <span class="text-xs text-outline font-normal">({{ $persenPelamar }}%)</span>
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $persenPelamar }}%"></div>
                    </div>
                </div>

            </div>

            <div class="mt-7 pt-5 border-t border-surface-container flex justify-between items-center">
                <span class="text-xs text-on-surface-variant">Total seluruh akun</span>
                <span class="font-extrabold text-primary">{{ $totalAkun }} akun</span>
            </div>
        </div>


        {{-- QUICK ACCESS --}}
        <div class="lg:col-span-2 bg-[#EAEFF6] rounded-2xl p-6">
            <div class="mb-6">
                <span class="text-xs font-bold tracking-widest uppercase text-secondary">
                    Quick Access
                </span>
                <h2 class="text-xl font-extrabold text-primary mt-2">
                    Pusat Administrasi
                </h2>
                <p class="text-xs text-on-surface-variant mt-1">
                    Akses cepat ke pengelolaan sistem.
                </p>
            </div>

            <div class="space-y-3">

                <a href="{{ route('admin.akun') }}"
                   class="flex items-center gap-4 bg-white rounded-xl p-4 hover:shadow-md transition group">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-primary grid place-items-center">
                        <span class="material-symbols-outlined">manage_accounts</span>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-bold text-primary">Kelola Akun</div>
                        <div class="text-xs text-on-surface-variant mt-1">Pengaturan pengguna sistem</div>
                    </div>
                    <span class="material-symbols-outlined text-outline group-hover:text-primary">arrow_forward</span>
                </a>

                <div class="flex items-center gap-4 bg-white/70 rounded-xl p-4">
                    <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-800 grid place-items-center">
                        <span class="material-symbols-outlined">admin_panel_settings</span>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-bold text-primary">Role & Hak Akses</div>
                        <div class="text-xs text-on-surface-variant mt-1">Pengaturan kewenangan pengguna</div>
                    </div>
                    <span class="text-[10px] font-semibold bg-white px-2 py-1 rounded text-outline">Segera</span>
                </div>

                <div class="flex items-center gap-4 bg-white/70 rounded-xl p-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-800 grid place-items-center">
                        <span class="material-symbols-outlined">web</span>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-bold text-primary">Konten Website</div>
                        <div class="text-xs text-on-surface-variant mt-1">Pengelolaan informasi perusahaan</div>
                    </div>
                    <span class="text-[10px] font-semibold bg-white px-2 py-1 rounded text-outline">Segera</span>
                </div>

            </div>
        </div>
    </section>


    {{-- AKUN TERBARU --}}
    <section class="bg-white rounded-2xl border border-surface-container shadow-sm overflow-hidden">

        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-xs font-bold tracking-widest uppercase text-secondary">
                    User Management
                </div>
                <h2 class="text-xl font-extrabold text-primary mt-1">
                    Recent Accounts
                </h2>
                <p class="text-xs text-on-surface-variant mt-1">
                    Informasi akun yang terakhir terdaftar di sistem.
                </p>
            </div>

            <a href="{{ route('admin.akun') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white text-xs font-bold hover:bg-primary-container transition">
                Semua Akun
                <span class="material-symbols-outlined text-base">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-surface-container-low text-[11px] uppercase tracking-wider text-on-surface-variant">
                        <th class="py-4 px-6">Nama Pengguna</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Role</th>
                        <th class="py-4 px-6">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($akunTerbaru as $a)
                        <tr class="border-t border-surface-container hover:bg-surface-container-low/50 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#E9EEF5] text-primary font-bold grid place-items-center">
                                        {{ $a->inisial() }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-primary">
                                            {{ $a->name }}
                                            @if ($a->id === auth()->id())
                                                <span class="text-xs text-secondary">(Anda)</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6 text-on-surface-variant">
                                {{ $a->email }}
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $a->role === 'admin' ? 'bg-[#172B4D] text-white' : ($a->role === 'hrd' ? 'bg-violet-100 text-violet-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $a->roleLabel() }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                @if ($a->is_active)
                                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 text-xs font-semibold text-red-700">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-on-surface-variant">
                                Belum ada akun pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-surface-container-low/50">
            <p class="text-xs text-on-surface-variant">
                Menampilkan maksimal 8 akun terbaru.
            </p>
        </div>
    </section>


    {{-- FOOTER --}}
    <footer class="flex flex-col sm:flex-row justify-between gap-2 py-3 border-t border-surface-container">
        <p class="text-xs text-on-surface-variant">
            EWF CAREER · Administration Center
        </p>
        <p class="text-xs text-on-surface-variant">
            PT Equityworld Futures
        </p>
    </footer>

</div>

@endsection
