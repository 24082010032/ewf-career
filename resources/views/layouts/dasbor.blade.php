<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') - EWF CAREER</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#142B4D',
                        'primary-container': '#24466D',
                        secondary: '#537DA8',
                        'tertiary-fixed': '#BBDDF8',
                        surface: '#F5F8FC',
                        'surface-container-low': '#EDF3FA',
                        'surface-container': '#E3ECF6',
                        'on-surface': '#172B45',
                        'on-surface-variant': '#64748B',
                        outline: '#94A3B8',
                        error: '#BA1A1A',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400;
        }

        .fill {
            font-variation-settings: 'FILL' 1, 'wght' 600;
        }

        /* ADMIN SIDEBAR */
        #admin-sidebar {
            width: 260px;
            transition: width .3s ease, transform .3s ease;
            background: #142B4D;
        }

        #admin-content {
            margin-left: 260px;
            transition: margin-left .3s ease;
        }

        #admin-sidebar.collapsed {
            width: 82px;
        }

        #admin-content.expanded {
            margin-left: 82px;
        }

        .admin-menu-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 48px;
            padding: 11px 14px;
            border-radius: 13px;
            color: #C5D5E8;
            font-size: 13px;
            font-weight: 500;
            transition: all .25s ease;
            white-space: nowrap;
        }

        .admin-menu-link:hover {
            color: white;
            background: #24466D;
            transform: translateX(3px);
        }

        .admin-menu-link.active {
            color: #142B4D;
            background: #D8EBFF;
            font-weight: 800;
            box-shadow: 0 5px 0 #8FB9E2, 0 9px 18px rgba(0,0,0,.15);
            transform: translateY(-2px);
        }

        .admin-menu-link.active .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 600;
        }

        .admin-menu-icon {
            font-size: 21px;
            flex-shrink: 0;
        }

        .admin-menu-text,
        .admin-sidebar-heading,
        .admin-sidebar-brand-text,
        .admin-sidebar-footer-text {
            transition: opacity .2s ease, width .2s ease;
            overflow: hidden;
        }

        .admin-sidebar-brand-text {
            flex: 1;
            min-width: 0;
            overflow: visible;
        }

        .admin-sidebar-brand-text span {
            display: block;
            white-space: nowrap;
        }

        .admin-sidebar-heading {
            white-space: nowrap;
            overflow: visible;
            letter-spacing: 1.5px;
        }

        #admin-sidebar.collapsed .admin-menu-text,
        #admin-sidebar.collapsed .admin-sidebar-heading,
        #admin-sidebar.collapsed .admin-sidebar-brand-text,
        #admin-sidebar.collapsed .admin-sidebar-footer-text,
        #admin-sidebar.collapsed .admin-menu-badge {
            display: none;
        }

        #admin-sidebar.collapsed .admin-menu-link {
            justify-content: center;
            padding: 12px 0;
        }

        #admin-sidebar.collapsed .admin-sidebar-brand {
            justify-content: center;
        }

        #admin-sidebar.collapsed .admin-sidebar-footer {
            justify-content: center;
        }

        .admin-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            color: white;
            background: rgba(255,255,255,.12);
            transition: all .2s ease;
        }

        .admin-toggle:hover {
            background: #BBDDF8;
            color: #142B4D;
            transform: scale(1.08);
        }

        .admin-wave {
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 45%;
            background: rgba(187,221,248,.09);
            pointer-events: none;
        }

        /* MOBILE */
        #admin-overlay {
            display: none;
        }

        @media (max-width: 1023px) {
            #admin-sidebar {
                width: 260px;
                transform: translateX(-100%);
                z-index: 60;
            }

            #admin-sidebar.mobile-open {
                transform: translateX(0);
            }

            #admin-content {
                margin-left: 0 !important;
            }

            #admin-overlay.show {
                display: block;
                position: fixed;
                inset: 64px 0 0;
                background: rgba(8, 24, 44, .45);
                z-index: 50;
            }

            #admin-sidebar.collapsed {
                width: 260px;
            }

            #admin-sidebar.collapsed .admin-menu-text,
            #admin-sidebar.collapsed .admin-sidebar-heading,
            #admin-sidebar.collapsed .admin-sidebar-brand-text,
            #admin-sidebar.collapsed .admin-sidebar-footer-text,
            #admin-sidebar.collapsed .admin-menu-badge {
                display: block;
            }

            #admin-sidebar.collapsed .admin-menu-link {
                justify-content: flex-start;
                padding: 11px 14px;
            }
        }
    </style>

    @stack('head')
</head>

<body class="bg-[#F5F8FC] font-sans text-[#172B45] antialiased">

@php
    $u = auth()->user();
    $role = $u->role;
    $isAdmin = $role === 'admin';

    $menu = match ($role) {
        'admin' => [
            ['Dasbor', 'dashboard', route('admin.dasbor'), request()->routeIs('admin.dasbor')],
            ['Kelola Akun', 'manage_accounts', route('admin.akun'), request()->routeIs('admin.akun')],
            ['Kelola HRD', 'badge', route('admin.hrd'), request()->routeIs('admin.hrd*')],
            ['Monitoring Pekerjaan', 'work', route('admin.pekerjaan'), request()->routeIs('admin.pekerjaan*')],
            ['Program Magang', 'school', route('admin.magang'), request()->routeIs('admin.magang*')],
            ['Monitoring Pelamar', 'groups', route('admin.pelamar'), request()->routeIs('admin.pelamar*')],
            ['Laporan Tahunan', 'analytics', route('admin.laporan'), request()->routeIs('admin.laporan*')],
            ['Info ke HRD', 'campaign', route('admin.info'), request()->routeIs('admin.info*')],
            ['Profil Saya', 'person', route('profil'), request()->routeIs('profil')],
        ],

        'hrd' => [
            ['Dasbor', 'dashboard', route('hrd.dasbor'), request()->routeIs('hrd.dasbor')],
            ['Lowongan Kerja', 'work', route('hrd.lowongan'), request()->routeIs('hrd.lowongan*')],
            ['Program Magang', 'school', route('hrd.magang'), request()->routeIs('hrd.magang*')],
            ['Data Pelamar', 'groups', route('hrd.pelamar'), request()->routeIs('hrd.pelamar*')],
            ['Dokumen Pelamar', 'folder_shared', route('hrd.dokumen'), request()->routeIs('hrd.dokumen*')],
            ['Seleksi & Status', 'fact_check', route('hrd.seleksi'), request()->routeIs('hrd.seleksi*')],
            ['Pengumuman', 'campaign', route('hrd.pengumuman'), request()->routeIs('hrd.pengumuman*')],
            ['Profil Saya', 'person', route('profil'), request()->routeIs('profil')],
        ],

        default => [],
    };

    $adaMenu = count($menu) > 0;
@endphp

{{-- HEADER --}}
<header class="fixed top-0 inset-x-0 z-[70] h-16 bg-white border-b border-[#E5EDF5] flex items-center justify-between px-4 lg:px-6">

    <div class="flex items-center gap-3">

        @if($isAdmin)
            <button
                type="button"
                id="admin-toggle"
                class="admin-toggle !bg-[#142B4D] !text-white"
                title="Buka atau tutup sidebar"
                aria-label="Toggle sidebar"
            >
                <span class="material-symbols-outlined" id="admin-toggle-icon">menu_open</span>
            </button>
        @endif

        <a href="{{ $u->landingUrl() }}" class="flex items-center gap-3">
            <img
                src="{{ asset('images/logo-ewf.png') }}"
                alt="Logo PT Equityworld Futures"
                class="h-10 w-auto"
            >

            <span class="flex flex-col leading-tight">
                <span class="font-extrabold text-[#142B4D] tracking-tight">EWF CAREER</span>
                <span class="text-[11px] text-[#64748B]">{{ $u->roleLabel() }}</span>
            </span>
        </a>
    </div>

    <div class="flex items-center gap-2 text-sm">
        <a
            href="{{ route('tentang') }}"
            class="hidden md:inline px-3 py-2 rounded-xl text-[#64748B] hover:bg-[#EDF3FA] transition"
        >
            Lihat Website
        </a>

        @include('partials.lonceng')
        <x-avatar-menu />
    </div>
</header>

@if($isAdmin)

    {{-- OVERLAY MOBILE --}}
    <div id="admin-overlay"></div>

    {{-- SIDEBAR ADMIN --}}
    <aside
        id="admin-sidebar"
        class="fixed left-0 top-16 bottom-0 z-[60] flex flex-col p-4 overflow-y-auto text-white"
    >

        {{-- BRAND SIDEBAR --}}
        <div class="admin-sidebar-brand relative flex items-center justify-between gap-2 px-1 py-3 mb-5">

            <div class="admin-wave -top-24 -left-20"></div>

            <div class="admin-sidebar-brand-text relative z-10 flex flex-col">
                <span class="text-sm font-extrabold tracking-widest text-white">
                    EWF CAREER
                </span>
                <span class="text-[10px] text-blue-200 tracking-wider">
                    ADMINISTRATOR PANEL
                </span>
            </div>

            <span class="material-symbols-outlined text-[#BBDDF8] text-2xl flex-shrink-0">
                dashboard_customize
            </span>
        </div>

        <p class="admin-sidebar-heading px-2 pb-3 text-[10px] font-bold uppercase tracking-[1.5px] text-blue-200">
            Menu Utama
        </p>

        {{-- MENU --}}
        <nav class="flex flex-col gap-2 flex-1">

            @foreach ($menu as [$label, $ikon, $url, $aktif])

                @if ($url)

                    <a
                        href="{{ $url }}"
                        class="admin-menu-link {{ $aktif ? 'active' : '' }}"
                        title="{{ $label }}"
                    >
                        <span class="material-symbols-outlined admin-menu-icon">
                            {{ $ikon }}
                        </span>

                        <span class="admin-menu-text flex-1">
                            {{ $label }}
                        </span>

                        @if($aktif)
                            <span class="admin-menu-badge material-symbols-outlined text-base">
                                chevron_right
                            </span>
                        @endif
                    </a>

                @else

                    <div
                        class="admin-menu-link opacity-50 cursor-not-allowed"
                        title="Fitur segera hadir"
                    >
                        <span class="material-symbols-outlined admin-menu-icon">
                            {{ $ikon }}
                        </span>

                        <span class="admin-menu-text flex-1">
                            {{ $label }}
                        </span>

                        @if($isAdmin)
                            <span class="admin-menu-badge text-[9px] bg-white/10 px-2 py-1 rounded-full">
                                Soon
                            </span>
                        @endif
                    </div>

                @endif

            @endforeach

        </nav>

        {{-- FOOTER SIDEBAR --}}
        <div class="admin-sidebar-footer flex items-center gap-3 border-t border-white/15 pt-4 mt-5">

            <div class="w-10 h-10 rounded-xl bg-[#BBDDF8] flex items-center justify-center text-[#142B4D] flex-shrink-0">
                <span class="material-symbols-outlined fill">admin_panel_settings</span>
            </div>

            <div class="admin-sidebar-footer-text flex flex-col min-w-0">
                <span class="text-xs font-bold text-white truncate">
                    Administrator
                </span>
                <span class="text-[10px] text-blue-200">
                    EWF CAREER
                </span>
            </div>

        </div>

    </aside>

    {{-- KONTEN ADMIN --}}
    <div id="admin-content" class="pt-16 min-h-screen">

        <main class="p-4 lg:p-8 max-w-[1600px] mx-auto">
            @yield('content')
        </main>

    </div>

@elseif($adaMenu)

    {{-- SIDEBAR HRD --}}
    <div class="pt-16 lg:pl-64">

        <aside class="hidden lg:flex fixed left-0 top-16 bottom-0 w-64 bg-white border-r border-[#E3ECF6] flex-col p-4 gap-1 overflow-y-auto">

            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">
                Menu {{ $u->roleLabel() }}
            </p>

            @foreach ($menu as [$label, $ikon, $url, $aktif])

                @if ($url)
                    <a
                        href="{{ $url }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ $aktif ? 'bg-[#142B4D] text-white font-semibold' : 'text-[#64748B] hover:bg-[#EDF3FA]' }}"
                    >
                        <span class="material-symbols-outlined text-[20px]">{{ $ikon }}</span>
                        {{ $label }}
                    </a>
                @else
                    <div class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm text-[#94A3B8] cursor-not-allowed">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px]">{{ $ikon }}</span>
                            {{ $label }}
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-[#E3ECF6] text-[#64748B]">
                            Segera
                        </span>
                    </div>
                @endif

            @endforeach

        </aside>

        <nav class="lg:hidden bg-white border-b border-[#E3ECF6] px-4 py-2 flex gap-2 overflow-x-auto text-sm">

            @foreach ($menu as [$label, $ikon, $url, $aktif])
                @if ($url)
                    <a
                        href="{{ $url }}"
                        class="shrink-0 px-3 py-1.5 rounded-full {{ $aktif ? 'bg-[#142B4D] text-white font-semibold' : 'bg-[#EDF3FA] text-[#64748B]' }}"
                    >
                        {{ $label }}
                    </a>
                @endif
            @endforeach

        </nav>

        <main class="p-4 lg:p-8 max-w-6xl">
            @yield('content')
        </main>

    </div>

@else

    <main class="p-4 pt-24 lg:p-8 lg:pt-24 max-w-6xl mx-auto">
        @yield('content')
    </main>

@endif

{{-- JAVASCRIPT SIDEBAR ADMIN --}}
@if($isAdmin)
<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('admin-sidebar');
    const content = document.getElementById('admin-content');
    const toggle = document.getElementById('admin-toggle');
    const toggleIcon = document.getElementById('admin-toggle-icon');
    const overlay = document.getElementById('admin-overlay');

    if (!sidebar || !toggle || !content) return;

    const desktop = window.matchMedia('(min-width: 1024px)');

    function setCollapsed(collapsed) {
        sidebar.classList.toggle('collapsed', collapsed);
        content.classList.toggle('expanded', collapsed);

        toggleIcon.textContent = collapsed ? 'menu' : 'menu_open';

        localStorage.setItem('ewf-admin-sidebar-collapsed', collapsed ? 'true' : 'false');
    }

    if (desktop.matches) {
        const saved = localStorage.getItem('ewf-admin-sidebar-collapsed');
        setCollapsed(saved === 'true');
    }

    toggle.addEventListener('click', function () {

        if (desktop.matches) {
            setCollapsed(!sidebar.classList.contains('collapsed'));
        } else {
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('show');
        }

    });

    overlay.addEventListener('click', function () {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('show');
    });

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (!desktop.matches) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('show');
            }
        });
    });

    desktop.addEventListener('change', function (event) {

        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('show');

        if (event.matches) {
            const saved = localStorage.getItem('ewf-admin-sidebar-collapsed');
            setCollapsed(saved === 'true');
        } else {
            sidebar.classList.remove('collapsed');
            content.classList.remove('expanded');
        }

    });

});
</script>
@endif

@stack('scripts')

    @include('partials.interaktif')
</body>
</html>
