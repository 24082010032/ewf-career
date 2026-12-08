@extends('layouts.dasbor')

@section('title', 'Dasbor Admin')

@push('head')
<style>
    /* PLAYFUL 3D DASHBOARD */
    .play-card {
        position: relative;
        isolation: isolate;
        transition:
            transform .28s cubic-bezier(.2,.8,.2,1),
            box-shadow .28s ease,
            border-color .28s ease;
        transform:
            translate3d(var(--mag-x, 0px), calc(var(--mag-y, 0px) - var(--lift, 0px)), 0)
            scale(var(--scale, 1));
        will-change: transform;
    }

    .play-card:hover {
        --lift: 8px;
        --scale: 1.025;
        box-shadow: 0 18px 35px rgba(20, 45, 78, .14);
    }

    .play-button {
        transition: transform .25s cubic-bezier(.2,.8,.2,1),
                    box-shadow .25s ease,
                    background .25s ease;
        transform: translate3d(var(--mag-x, 0px), var(--mag-y, 0px), 0)
                   scale(var(--scale, 1));
    }

    .play-button:hover {
        --scale: 1.06;
        box-shadow: 0 10px 22px rgba(20, 45, 78, .22);
    }

    .icon-pop {
        transition: transform .3s ease;
    }

    .play-card:hover .icon-pop,
    .play-button:hover .icon-pop {
        transform: translateY(-3px) rotate(-7deg) scale(1.12);
    }

    .hero-decoration {
        pointer-events: none;
        animation: floaty 7s ease-in-out infinite;
    }

    .hero-decoration.delay {
        animation-delay: -3s;
    }

    @keyframes floaty {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(-13px) rotate(5deg); }
    }

    .progress-fill {
        transform-origin: left;
        animation: grow-bar 1s cubic-bezier(.2,.8,.2,1) both;
    }

    @keyframes grow-bar {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }

    .table-row {
        transition: background .2s ease, transform .2s ease;
    }

    .table-row:hover {
        background: #f2f7ff;
    }

    .soft-wave {
        position: absolute;
        pointer-events: none;
        opacity: .13;
        border: 1px solid white;
        border-radius: 50%;
    }

    @media (prefers-reduced-motion: reduce) {
        .play-card, .play-button, .icon-pop, .hero-decoration,
        .progress-fill, .table-row {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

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

    {{-- HEADER HALAMAN --}}
    <section class="flex flex-col xl:flex-row xl:items-center justify-between gap-5">
        <div>
            <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-[11px] font-extrabold tracking-widest uppercase mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Administration Center
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold text-primary tracking-tight">
                Halo, Administrator! <span class="inline-block">✦</span>
            </h1>

            <p class="text-sm text-on-surface-variant mt-2 max-w-xl">
                Selamat datang di pusat pengelolaan EWF CAREER.
                Pantau dan kelola aktivitas sistem dari satu tempat.
            </p>
        </div>

        <a href="{{ route('admin.akun') }}"
           class="play-button inline-flex items-center justify-center gap-2 bg-[#142D4E] text-white px-5 py-3.5 rounded-2xl text-sm font-bold shadow-lg shadow-blue-950/15">
            <span class="material-symbols-outlined icon-pop">manage_accounts</span>
            Buka Pengelolaan Akun
            <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
    </section>


    {{-- HERO PANEL --}}
    <section class="relative overflow-hidden rounded-[30px] bg-[#142D4E] text-white p-6 md:p-9 shadow-xl shadow-blue-950/10">

        <div class="absolute inset-0 overflow-hidden">
            <div class="soft-wave w-80 h-80 -right-20 -top-36"></div>
            <div class="soft-wave w-64 h-64 -right-12 -top-28"></div>
            <div class="hero-decoration absolute right-[38%] top-8 w-14 h-14 rounded-2xl bg-blue-300/10 border border-blue-100/20 rotate-12"></div>
            <div class="hero-decoration delay absolute right-[43%] bottom-8 w-8 h-8 rounded-xl bg-pink-200/20 rotate-12"></div>
            <div class="absolute -left-20 -bottom-36 w-80 h-80 rounded-full bg-blue-400/10 blur-3xl"></div>
        </div>

        <div class="relative z-10 grid lg:grid-cols-[1fr_1.05fr] gap-9 items-center">

            <div class="max-w-lg">
                <div class="inline-flex items-center gap-2 text-blue-200 text-[11px] font-extrabold tracking-[.2em] uppercase">
                    <span class="w-7 h-[2px] bg-blue-300 rounded-full"></span>
                    PT Equityworld Futures
                </div>

                <h2 class="text-3xl md:text-[38px] font-extrabold leading-tight mt-5">
                    Manage your
                    <span class="text-[#B9D9FF]">recruitment</span>
                    ecosystem.
                </h2>

                <p class="text-sm md:text-base text-blue-100/80 mt-4 leading-relaxed max-w-md">
                    Kelola akun pengguna, pantau informasi rekrutmen,
                    dan kendalikan kebutuhan administrasi website
                    melalui satu platform terintegrasi.
                </p>

                <div class="flex items-center gap-3 mt-7">
                    <div class="flex -space-x-2">
                        <div class="w-9 h-9 rounded-full bg-[#BBD9FF] border-[3px] border-[#142D4E] grid place-items-center text-[#142D4E]">
                            <span class="material-symbols-outlined text-lg">person</span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#F7C9D4] border-[3px] border-[#142D4E] grid place-items-center text-[#813C56]">
                            <span class="material-symbols-outlined text-lg">work</span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#D7EBCB] border-[3px] border-[#142D4E] grid place-items-center text-[#42633C]">
                            <span class="material-symbols-outlined text-lg">groups</span>
                        </div>
                    </div>
                    <span class="text-xs text-blue-100/80">
                        Satu pusat kendali administrasi
                    </span>
                </div>
            </div>


            {{-- STATISTIK --}}
            <div class="grid grid-cols-2 gap-3 md:gap-4">

                <div class="play-card bg-white/[.11] border border-white/15 backdrop-blur-sm rounded-[22px] p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-2xl bg-[#BBD9FF] text-[#17385E] grid place-items-center shadow-lg shadow-black/10">
                            <span class="material-symbols-outlined icon-pop text-2xl">groups</span>
                        </div>
                        <span class="text-[10px] font-bold text-blue-100/70 uppercase tracking-wider">Users</span>
                    </div>
                    <div class="text-4xl font-extrabold mt-5">{{ $totalAkun }}</div>
                    <div class="text-xs text-blue-100/75 mt-1">Total Pengguna</div>
                </div>

                <div class="play-card bg-white/[.11] border border-white/15 backdrop-blur-sm rounded-[22px] p-5">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-2xl bg-[#F7C9D4] text-[#813C56] grid place-items-center shadow-lg shadow-black/10">
                            <span class="material-symbols-outlined icon-pop text-2xl">work</span>
                        </div>
                        <span class="text-[10px] font-bold text-blue-100/70 uppercase tracking-wider">Jobs</span>
                    </div>
                    <div class="text-4xl font-extrabold mt-5">{{ $lowongan }}</div>
                    <div class="text-xs text-blue-100/75 mt-1">Lowongan Aktif</div>
                </div>

                <div class="play-card col-span-2 bg-white/[.11] border border-white/15 backdrop-blur-sm rounded-[22px] p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-blue-100/75 font-semibold">Total Pendaftaran</div>
                        <div class="text-3xl font-extrabold mt-2">{{ $pendaftaran }}</div>
                        <div class="text-[11px] text-blue-100/60 mt-1">Jumlah pendaftaran yang tercatat</div>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-[#D7EBCB] text-[#42633C] grid place-items-center shadow-lg shadow-black/10">
                        <span class="material-symbols-outlined icon-pop text-3xl">assignment_turned_in</span>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- DISTRIBUSI DAN QUICK ACCESS --}}
    <section class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        {{-- DISTRIBUSI AKUN --}}
        <div class="play-card lg:col-span-3 bg-white border border-[#E3EAF4] rounded-[26px] p-6 md:p-7 shadow-sm">

            <div class="flex items-start justify-between gap-3 mb-8">
                <div>
                    <div class="text-[10px] font-extrabold tracking-[.18em] uppercase text-blue-600">
                        User Analytics
                    </div>
                    <h2 class="font-extrabold text-primary text-xl mt-1">
                        Distribusi Akun
                    </h2>
                    <p class="text-xs text-on-surface-variant mt-1">
                        Komposisi pengguna berdasarkan hak akses.
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 grid place-items-center">
                    <span class="material-symbols-outlined icon-pop text-2xl">donut_large</span>
                </div>
            </div>

            <div class="space-y-6">

                {{-- ADMIN --}}
                <div>
                    <div class="flex justify-between items-center mb-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-3 h-3 rounded-full bg-[#19395F]"></span>
                            <span class="text-sm font-bold text-primary">Administrator</span>
                        </div>
                        <span class="text-sm font-extrabold text-primary">
                            {{ $jumlahAdmin }}
                            <span class="text-xs font-medium text-gray-400">({{ $persenAdmin }}%)</span>
                        </span>
                    </div>
                    <div class="w-full h-3 rounded-full bg-[#EDF2F9] overflow-hidden">
                        <div class="progress-fill h-full rounded-full bg-[#19395F]"
                             style="width: {{ $persenAdmin }}%"></div>
                    </div>
                </div>

                {{-- HRD --}}
                <div>
                    <div class="flex justify-between items-center mb-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-3 h-3 rounded-full bg-violet-500"></span>
                            <span class="text-sm font-bold text-primary">HRD / Recruiter</span>
                        </div>
                        <span class="text-sm font-extrabold text-primary">
                            {{ $jumlahHrd }}
                            <span class="text-xs font-medium text-gray-400">({{ $persenHrd }}%)</span>
                        </span>
                    </div>
                    <div class="w-full h-3 rounded-full bg-[#EDF2F9] overflow-hidden">
                        <div class="progress-fill h-full rounded-full bg-violet-500"
                             style="width: {{ $persenHrd }}%"></div>
                    </div>
                </div>

                {{-- PELAMAR --}}
                <div>
                    <div class="flex justify-between items-center mb-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            <span class="text-sm font-bold text-primary">Pelamar</span>
                        </div>
                        <span class="text-sm font-extrabold text-primary">
                            {{ $jumlahPelamar }}
                            <span class="text-xs font-medium text-gray-400">({{ $persenPelamar }}%)</span>
                        </span>
                    </div>
                    <div class="w-full h-3 rounded-full bg-[#EDF2F9] overflow-hidden">
                        <div class="progress-fill h-full rounded-full bg-emerald-500"
                             style="width: {{ $persenPelamar }}%"></div>
                    </div>
                </div>

            </div>

            <div class="mt-8 pt-5 border-t border-[#EAF0F7] flex justify-between items-center">
                <span class="text-xs text-on-surface-variant">Total seluruh akun</span>
                <span class="font-extrabold text-primary text-sm">{{ $totalAkun }} akun</span>
            </div>
        </div>


        {{-- QUICK ACCESS --}}
        <div class="lg:col-span-2 relative overflow-hidden bg-[#EAF2FC] rounded-[26px] p-6 md:p-7">

            <div class="absolute -right-12 -top-12 w-36 h-36 rounded-full bg-white/60"></div>

            <div class="relative z-10 mb-6">
                <div class="text-[10px] font-extrabold tracking-[.18em] uppercase text-blue-700">
                    Quick Access
                </div>
                <h2 class="text-xl font-extrabold text-primary mt-1">
                    Pusat Administrasi
                </h2>
                <p class="text-xs text-on-surface-variant mt-1">
                    Akses cepat ke pengelolaan sistem.
                </p>
            </div>

            <div class="relative z-10 space-y-3">

                <a href="{{ route('admin.akun') }}"
                   class="play-card flex items-center gap-4 bg-white rounded-2xl p-4 border border-white shadow-sm">
                    <div class="w-12 h-12 shrink-0 rounded-2xl bg-[#DCEBFF] text-[#17385E] grid place-items-center">
                        <span class="material-symbols-outlined icon-pop text-2xl">manage_accounts</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-extrabold text-primary">Kelola Akun</div>
                        <div class="text-[11px] text-on-surface-variant mt-1">Pengaturan pengguna sistem</div>
                    </div>
                    <span class="material-symbols-outlined text-blue-700">arrow_forward</span>
                </a>

                <div class="play-card flex items-center gap-4 bg-white/75 rounded-2xl p-4 border border-white/80">
                    <div class="w-12 h-12 shrink-0 rounded-2xl bg-[#EDE4FF] text-violet-700 grid place-items-center">
                        <span class="material-symbols-outlined icon-pop text-2xl">admin_panel_settings</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-extrabold text-primary">Role & Hak Akses</div>
                        <div class="text-[11px] text-on-surface-variant mt-1">Pengaturan kewenangan pengguna</div>
                    </div>
                    <span class="text-[10px] font-bold bg-violet-100 text-violet-700 px-2.5 py-1 rounded-full">Segera</span>
                </div>

            </div>

            <div class="relative z-10 mt-6 flex items-center gap-2 text-[10px] font-semibold text-blue-800/70">
                <span class="material-symbols-outlined text-sm">lightbulb</span>
                Fitur administrasi lainnya akan dikembangkan.
            </div>
        </div>
    </section>


    {{-- AKUN TERBARU --}}
    <section class="play-card bg-white rounded-[26px] border border-[#E3EAF4] shadow-sm overflow-hidden">

        <div class="p-6 md:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-[10px] font-extrabold tracking-[.18em] uppercase text-blue-600">
                    User Management
                </div>
                <h2 class="text-xl font-extrabold text-primary mt-1">
                    Akun Terbaru
                </h2>
                <p class="text-xs text-on-surface-variant mt-1">
                    Informasi akun yang terakhir terdaftar di sistem.
                </p>
            </div>

            <a href="{{ route('admin.akun') }}"
               class="play-button inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#142D4E] text-white text-xs font-bold shadow-md">
                Lihat Semua Akun
                <span class="material-symbols-outlined text-base icon-pop">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-[#F3F7FC] text-[10px] uppercase tracking-wider text-[#60738C]">
                        <th class="py-4 px-6 font-extrabold">Nama Pengguna</th>
                        <th class="py-4 px-6 font-extrabold">Email</th>
                        <th class="py-4 px-6 font-extrabold">Role</th>
                        <th class="py-4 px-6 font-extrabold">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($akunTerbaru as $a)
                        <tr class="table-row border-t border-[#EDF1F7]">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-[#E5EFFC] text-primary font-extrabold grid place-items-center">
                                        {{ $a->inisial() }}
                                    </div>
                                    <div class="font-bold text-primary">
                                        {{ $a->name }}
                                        @if ($a->id === auth()->id())
                                            <span class="text-[10px] text-blue-600 font-semibold">(Anda)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6 text-on-surface-variant">
                                {{ $a->email }}
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-extrabold
                                    {{ $a->role === 'admin' ? 'bg-[#19395F] text-white' : ($a->role === 'hrd' ? 'bg-violet-100 text-violet-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $a->roleLabel() }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                @if ($a->is_active)
                                    <span class="inline-flex items-center gap-2 text-xs font-bold text-emerald-700">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 text-xs font-bold text-red-700">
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

        <div class="px-6 py-4 bg-[#F7F9FC]">
            <p class="text-[11px] text-on-surface-variant">
                Menampilkan maksimal 8 akun terbaru.
            </p>
        </div>
    </section>


    {{-- FOOTER --}}
    <footer class="flex flex-col sm:flex-row justify-between gap-2 py-3 border-t border-[#E3EAF4]">
        <p class="text-[11px] text-on-surface-variant">
            EWF CAREER · Administration Center
        </p>
        <p class="text-[11px] text-on-surface-variant">
            PT Equityworld Futures
        </p>
    </footer>

</div>

@endsection

@push('scripts')
<script>
    // Efek responsif ketika kursor mendekati kartu dan tombol.
    (() => {
        const elements = document.querySelectorAll('.play-card, .play-button');
        const isTouch = window.matchMedia('(hover: none)').matches;

        if (isTouch) return;

        document.addEventListener('mousemove', (event) => {
            elements.forEach((element) => {
                const rect = element.getBoundingClientRect();

                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;

                const distanceX = event.clientX - centerX;
                const distanceY = event.clientY - centerY;

                const distance = Math.sqrt(
                    distanceX * distanceX + distanceY * distanceY
                );

                const radius = 170;

                if (distance < radius) {
                    const strength = (1 - distance / radius) * 3;

                    element.style.setProperty(
                        '--mag-x',
                        `${(distanceX / radius) * strength}px`
                    );

                    element.style.setProperty(
                        '--mag-y',
                        `${(distanceY / radius) * strength}px`
                    );
                } else {
                    element.style.setProperty('--mag-x', '0px');
                    element.style.setProperty('--mag-y', '0px');
                }
            });
        });

        document.addEventListener('mouseleave', () => {
            elements.forEach((element) => {
                element.style.setProperty('--mag-x', '0px');
                element.style.setProperty('--mag-y', '0px');
            });
        });
    })();
</script>
@endpush
