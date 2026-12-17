@extends('layouts.publik')

@section('title', 'Beranda')

@section('content')
@php
    $slides = [
        [
            'foto'  => 'images/gedung-trillium.jpg',
            'badge' => 'Rekrutmen Resmi Talenta',
            'judul' => 'Mulai Kariermu di Industri Perdagangan Berjangka',
            'isi'   => 'PT Equityworld Futures Surabaya membuka kesempatan bagi talenta muda dan profesional.',
            'cta'   => ['Lihat Lowongan', route('lowongan')],
            'cta2'  => ['Tentang Kami', route('tentang')],
        ],
        [
            'foto'  => 'images/lobi-ewf.jpg',
            'badge' => 'Kenali Perusahaan',
            'judul' => 'PT Equityworld Futures, Pialang Berjangka di Surabaya',
            'isi'   => 'Pelajari profil, layanan, dan kantor kami sebelum kamu melamar.',
            'cta'   => ['Tentang Kami', route('tentang')],
            'cta2'  => ['Legalitas', route('legalitas')],
        ],
        [
            'foto'  => 'images/tim-ewf.jpg',
            'badge' => 'Program Magang',
            'judul' => 'Magang untuk Mahasiswa yang Ingin Berkembang',
            'isi'   => 'Dapatkan pengalaman langsung di industri perdagangan berjangka bersama mentor berpengalaman.',
            'cta'   => ['Program Magang', route('magang')],
            'cta2'  => ['Daftar Akun', route('register')],
        ],
        [
            'foto'  => 'images/bebas-biaya.svg',
            'badge' => 'Seleksi Bebas Biaya',
            'judul' => 'Seluruh Proses Seleksi Tanpa Biaya',
            'isi'   => 'Waspada penipuan. Perusahaan tidak pernah meminta uang dalam proses rekrutmen.',
            'cta'   => ['Buat Akun', route('register')],
            'cta2'  => ['Masuk', route('login')],
        ],
    ];
@endphp

@include('partials.slider', ['slides' => $slides])

{{-- TEKS BERJALAN --}}
<div class="marquee overflow-hidden bg-white border-b border-surface-container">
    <div class="marquee-track py-3 text-sm font-semibold text-on-surface-variant">
        @for ($k = 0; $k < 2; $k++)
            <div class="flex items-center shrink-0">
                @foreach (['Seleksi 100% bebas biaya', 'Kantor di Surabaya', 'Program magang mahasiswa', 'Jenjang karier terbuka', 'Pelatihan dan mentoring', 'Anggota bursa berjangka dan lembaga kliring'] as $t)
                    <span class="px-8 flex items-center gap-8"><span>{{ $t }}</span><span class="w-1.5 h-1.5 rounded-full bg-tertiary-fixed-dim"></span></span>
                @endforeach
            </div>
        @endfor
    </div>
</div>

{{-- ANGKA RINGKAS --}}
<section class="py-12">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach ([['work', 'Lowongan Aktif', $total], ['school', 'Program Magang', $totalMagang], ['location_city', 'Kantor di Surabaya', 1]] as [$ikon, $label, $angka])
            <div class="reveal p-5 rounded-2xl bg-white shadow-sm flex items-center gap-4">
                <span class="w-12 h-12 rounded-xl bg-surface-container grid place-items-center text-primary"><span class="material-symbols-outlined">{{ $ikon }}</span></span>
                <div>
                    <div class="text-3xl font-extrabold text-primary leading-none">{{ $angka }}</div>
                    <div class="text-xs text-on-surface-variant mt-1">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- TENTANG SINGKAT --}}
<section class="pb-16">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12 reveal">
            <span class="text-xs uppercase tracking-wider font-semibold text-secondary">Tentang Kami</span>
            <h2 class="text-3xl font-extrabold text-primary mt-2">Mengapa Membangun Karier di EWF?</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['gavel', 'Kepatuhan Regulasi', 'Beroperasi sesuai regulasi perdagangan berjangka yang berlaku.'],
                ['stairs', 'Jenjang Karier Terbuka', 'Jalur promosi berbasis performa dari level junior hingga manajerial.'],
                ['psychology', 'Pelatihan & Mentoring', 'Pembinaan dari praktisi untuk mengembangkan kompetensimu.'],
                ['groups', 'Lingkungan Kolaboratif', 'Suasana kerja dinamis di gedung perkantoran modern.'],
            ] as $i => [$ikon, $judul, $isi])
                <div class="reveal p-6 rounded-2xl bg-white shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all" data-delay="{{ $i * 80 }}">
                    <div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary mb-4">
                        <span class="material-symbols-outlined text-[26px]">{{ $ikon }}</span>
                    </div>
                    <h3 class="font-bold text-primary mb-2">{{ $judul }}</h3>
                    <p class="text-sm text-on-surface-variant leading-relaxed">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-8 reveal">
            <a href="{{ route('tentang') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white border border-surface-container text-primary font-semibold hover:bg-primary hover:text-white transition-colors">
                Selengkapnya tentang PT Equityworld Futures <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </div>
</section>

{{-- LOWONGAN TERBARU (lebar penuh) --}}
<section class="py-16 bg-surface-container-low">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal">
            <div>
                <span class="text-xs uppercase tracking-wider font-semibold text-secondary">Karier dan Magang</span>
                <h2 class="text-3xl font-extrabold text-primary mt-1">Lowongan Terbaru</h2>
                <p class="text-on-surface-variant mt-1">Masuk untuk melihat detail lengkap dan melamar.</p>
            </div>
            <a href="{{ route('lowongan') }}" class="inline-flex items-center gap-1.5 font-semibold text-secondary hover:text-primary">
                Lihat semua lowongan <span class="material-symbols-outlined text-[20px]">chevron_right</span>
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($cuplikan as $l)
                @include('partials.kartu-lowongan', ['l' => $l])
            @empty
                <div class="md:col-span-2 lg:col-span-3 p-10 rounded-2xl bg-white text-center text-on-surface-variant">Belum ada lowongan yang dibuka saat ini.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- PROGRAM MAGANG --}}
<section class="py-16">
    <div class="max-w-6xl mx-auto px-6">
        <div class="reveal relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary-container via-primary to-primary text-white p-8 md:p-12 shadow-xl">
            <div class="absolute right-0 inset-y-0 w-1/3 bg-tertiary-fixed/10 rounded-l-full blur-2xl pointer-events-none"></div>
            <div class="relative grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-tertiary-fixed text-xs font-bold uppercase tracking-wide">
                        <span class="material-symbols-outlined text-[18px]">school</span> Program Magang Mahasiswa
                    </span>
                    <h2 class="text-3xl font-extrabold">Persiapkan Diri Menjadi Calon Profesional Pasar Berjangka Sejak di Bangku Kuliah</h2>
                    <p class="text-primary-fixed-dim leading-relaxed">Dirancang bagi mahasiswa aktif untuk mendalami industri berjangka di bawah bimbingan mentor.</p>
                </div>
                <div class="lg:col-span-4 flex">
                    <a href="{{ route('magang') }}" class="w-full px-6 py-3.5 rounded-lg bg-tertiary-fixed text-primary hover:bg-tertiary-fixed-dim hover:text-white font-bold text-center shadow-md transition-colors">
                        Lihat Program Magang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ALUR SELEKSI --}}
<section class="py-16 bg-surface-container-low">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12 reveal">
            <span class="text-xs uppercase tracking-wider font-semibold text-secondary">Transparansi Proses</span>
            <h2 class="text-3xl font-extrabold text-primary mt-2">Tahapan Alur Seleksi</h2>
        </div>
        <div class="grid md:grid-cols-5 gap-4">
            @foreach ([
                ['Registrasi Akun', 'Buat akun pelamar, lengkapi profil, dan unggah CV terbaru.'],
                ['Seleksi Dokumen', 'Tim rekrutmen memverifikasi dokumen dan kualifikasi posisi.'],
                ['Asesmen Kompetensi', 'Tes online penalaran analitis dan wawasan dasar perdagangan berjangka.'],
                ['Wawancara HR & User', 'Diskusi dengan HR dan pimpinan divisi terkait kesiapan kerja.'],
                ['Penawaran & Masuk', 'Pemberian penawaran resmi disusul orientasi kerja.'],
            ] as $i => [$judul, $isi])
                <div class="reveal p-5 rounded-2xl bg-white shadow-sm" data-delay="{{ $i * 80 }}">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-8 h-8 rounded-full {{ $i === 4 ? 'bg-tertiary-fixed text-primary' : 'bg-primary text-tertiary-fixed' }} grid place-items-center font-bold text-sm">{{ $i + 1 }}</span>
                        <span class="text-xs text-secondary font-semibold uppercase">Langkah 0{{ $i + 1 }}</span>
                    </div>
                    <h4 class="font-bold text-primary mb-1">{{ $judul }}</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ (dua kolom: judul di kiri, daftar pertanyaan di kanan) --}}
<section id="faq" class="py-16 scroll-mt-20">
    <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-12 gap-10 items-start">

        {{-- Kiri: judul + ilustrasi (rata tengah) --}}
        <div class="lg:col-span-5 reveal text-center">
            <span class="text-sm font-semibold text-secondary">Pusat Informasi</span>
            <h2 class="text-3xl font-extrabold text-primary mt-1">Pertanyaan yang Sering Diajukan</h2>
            <p class="text-on-surface-variant mt-2">Temukan jawaban atas pertanyaan seputar rekrutmen dan program kami.</p>

            {{-- Ilustrasi dua gelembung chat --}}
            <div class="hidden lg:flex justify-center mt-8" aria-hidden="true">
                <svg class="w-48 h-36" viewBox="0 0 200 150" fill="none">
                    <path d="M92 8 H172 A18 18 0 0 1 190 26 V74 A18 18 0 0 1 172 92 H168 L176 112 L150 92 H92 A18 18 0 0 1 74 74 V26 A18 18 0 0 1 92 8Z" fill="#b0c8f1" opacity=".6"/>
                    <path d="M28 38 H108 A18 18 0 0 1 126 56 V104 A18 18 0 0 1 108 122 H64 L36 144 L40 122 H28 A18 18 0 0 1 10 104 V56 A18 18 0 0 1 28 38Z" fill="#ffffff" stroke="#b0c8f1" stroke-width="2"/>
                    <text x="68" y="105" text-anchor="middle" font-size="56" font-weight="800" fill="#001835" font-family="Inter, sans-serif">?</text>
                </svg>
            </div>
        </div>

        {{-- Kanan: daftar pertanyaan --}}
        <div class="lg:col-span-7">
            <div class="space-y-2">
                @foreach ([
                    ['Apakah ada biaya pendaftaran atau tes dalam rekrutmen?', 'Seluruh rangkaian rekrutmen tidak dipungut biaya apa pun. Waspadai pihak yang meminta uang atas nama perusahaan.'],
                    ['Dokumen apa saja yang diperlukan untuk melamar?', 'Siapkan CV terbaru, ijazah dan transkrip nilai pendidikan terakhir (format PDF, maksimal 5 MB per file), serta sertifikat pendukung jika ada.'],
                    ['Bagaimana syarat Program Magang Mahasiswa?', 'Terbuka bagi mahasiswa aktif dari semua jurusan, memiliki surat pengantar dari kampus, dan bersedia mengikuti magang selama 3-6 bulan.'],
                    ['Bolehkah melamar lebih dari satu posisi?', 'Boleh, namun disarankan memilih posisi yang paling sesuai dengan latar belakang dan tujuan kariermu.'],
                ] as [$tanya, $jawab])
                    <details class="reveal group rounded-xl bg-white border border-surface-container open:bg-surface-container-low shadow-sm transition-colors">
                        <summary class="px-5 py-3.5 flex items-center justify-between gap-4 cursor-pointer font-semibold text-primary">
                            <span>{{ $tanya }}</span>
                            <span class="material-symbols-outlined faq-icon text-primary transition-transform">expand_more</span>
                        </summary>
                        <div class="px-5 pb-4 text-sm text-on-surface-variant leading-relaxed">{{ $jawab }}</div>
                    </details>
                @endforeach
            </div>

            <p class="mt-5 text-center text-on-surface-variant">
                Belum menemukan jawabannya?
                <button type="button" data-kontak-buka class="inline-flex items-center gap-1 font-bold text-secondary hover:text-primary">
                    Hubungi Kami. <span class="material-symbols-outlined text-[18px]">chat</span>
                </button>
            </p>
        </div>

    </div>
</section>

{{-- AJAKAN DAFTAR (memanjang, di bawah FAQ) --}}
<section class="pb-8">
    <div class="max-w-6xl mx-auto px-6 reveal">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-primary to-primary-container text-white p-8 md:p-10 shadow-xl">
            <div class="absolute -left-10 -bottom-16 w-64 h-64 rounded-full bg-tertiary-fixed/10 blur-3xl pointer-events-none"></div>
            <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <span class="hidden sm:grid w-16 h-16 shrink-0 rounded-2xl bg-white/10 place-items-center text-tertiary-fixed">
                        <span class="material-symbols-outlined text-[36px]">rocket_launch</span>
                    </span>
                    <div>
                        <h2 class="text-2xl md:text-3xl font-extrabold">Siap Memulai Langkah Kariermu?</h2>
                        <p class="text-primary-fixed-dim mt-1.5 max-w-2xl">Buat akun gratis untuk melihat detail lowongan, melamar posisi, dan memantau proses seleksimu.</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-lg bg-tertiary-fixed text-primary font-bold hover:bg-tertiary-fixed-dim hover:text-white transition-colors">Daftar Akun</a>
                    <a href="{{ route('login') }}" class="px-8 py-3.5 rounded-lg bg-white/10 font-semibold hover:bg-white/20 transition-colors">Masuk</a>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.kontak-rekrutmen')
@endsection

@push('scripts')
<script>
    // Jeda muncul bertahap untuk kartu
    document.querySelectorAll('[data-delay]').forEach(function (el) {
        el.style.transitionDelay = el.getAttribute('data-delay') + 'ms';
    });
</script>
@endpush