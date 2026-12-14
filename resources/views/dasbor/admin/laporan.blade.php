@extends('layouts.dasbor')

@section('title', 'Laporan Tahunan')

@section('content')
<div class="space-y-6" id="annual-report">

    <!-- HEADER -->
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                <span class="text-xs font-bold uppercase tracking-wider text-green-600">
                    Laporan Rekrutmen
                </span>
            </div>

            <h1 class="text-2xl md:text-3xl font-extrabold text-[#142B4D]">
                Laporan Tahunan
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Ringkasan dan analisis aktivitas rekrutmen EWF Career tahun {{ $tahun }}.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.laporan.export', ['tahun' => $tahun]) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700 hover:-translate-y-0.5 transition shadow-sm">
                <span class="material-symbols-outlined text-lg">file_download</span>
                Export Excel
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#142B4D] text-white text-sm font-semibold hover:bg-[#24466D] hover:-translate-y-0.5 transition shadow-sm">
                <span class="material-symbols-outlined text-lg">picture_as_pdf</span>
                Cetak PDF
            </button>
        </div>
    </div>

    <!-- FILTER TAHUN -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <form action="{{ route('admin.laporan') }}" method="GET"
              id="filterTahun"
              class="flex flex-col md:flex-row md:items-end gap-4">

            <div class="flex-1">
                <label for="tahun" class="block text-sm font-bold text-[#142B4D] mb-2">
                    Periode Laporan
                </label>

                <select name="tahun" id="tahun"
                        class="w-full md:max-w-xs border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    @foreach ($daftarTahun as $item)
                        <option value="{{ $item }}" {{ $tahun == $item ? 'selected' : '' }}>
                            Tahun {{ $item }}
                        </option>
                    @endforeach
                </select>

                <p class="text-xs text-gray-400 mt-2">
                    Pilih tahun untuk memperbarui seluruh ringkasan laporan.
                </p>
            </div>

            <button type="submit"
                    class="inline-flex justify-center items-center gap-2 px-5 py-3 bg-[#142B4D] text-white rounded-xl text-sm font-semibold hover:bg-[#24466D] transition">
                <span class="material-symbols-outlined text-lg">filter_alt</span>
                Tampilkan Laporan
            </button>
        </form>
    </div>

    <!-- RINGKASAN -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-bold text-[#142B4D]">Ringkasan Rekrutmen</h2>
                <p class="text-xs text-gray-400 mt-1">Klik kartu untuk melihat keterangannya.</p>
            </div>
            <span class="text-xs font-semibold text-gray-400 bg-gray-100 px-3 py-1.5 rounded-full">
                {{ $tahun }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

            @php
                $kartuStatistik = [
                    [
                        'label' => 'Total Pelamar',
                        'jumlah' => $totalPelamar,
                        'deskripsi' => 'Seluruh pendaftaran yang masuk pada tahun terpilih.',
                        'ikon' => 'groups',
                        'warna' => 'blue',
                        'persen' => 100,
                    ],
                    [
                        'label' => 'Menunggu',
                        'jumlah' => $totalMenunggu,
                        'deskripsi' => 'Pendaftaran yang masih menunggu proses pemeriksaan.',
                        'ikon' => 'schedule',
                        'warna' => 'amber',
                        'persen' => $totalPelamar > 0 ? ($totalMenunggu / $totalPelamar) * 100 : 0,
                    ],
                    [
                        'label' => 'Dalam Proses',
                        'jumlah' => $totalDiproses,
                        'deskripsi' => 'Pelamar yang sedang menjalani tahapan seleksi.',
                        'ikon' => 'pending_actions',
                        'warna' => 'blue',
                        'persen' => $totalPelamar > 0 ? ($totalDiproses / $totalPelamar) * 100 : 0,
                    ],
                    [
                        'label' => 'Diterima',
                        'jumlah' => $totalDiterima,
                        'deskripsi' => 'Pelamar yang telah dinyatakan diterima.',
                        'ikon' => 'task_alt',
                        'warna' => 'green',
                        'persen' => $totalPelamar > 0 ? ($totalDiterima / $totalPelamar) * 100 : 0,
                    ],
                    [
                        'label' => 'Tidak Lolos',
                        'jumlah' => $totalDitolak,
                        'deskripsi' => 'Pelamar yang dinyatakan tidak lolos seleksi.',
                        'ikon' => 'cancel',
                        'warna' => 'red',
                        'persen' => $totalPelamar > 0 ? ($totalDitolak / $totalPelamar) * 100 : 0,
                    ],
                ];
            @endphp

            @foreach ($kartuStatistik as $index => $kartu)
                <button type="button"
                        class="stat-card text-left bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-lg hover:-translate-y-1 transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        data-label="{{ $kartu['label'] }}"
                        data-description="{{ $kartu['deskripsi'] }}"
                        data-count="{{ $kartu['jumlah'] }}"
                        data-percent="{{ number_format($kartu['persen'], 1, '.', '') }}"
                        aria-pressed="false">

                    <div class="flex items-start justify-between gap-2">
                        <span class="text-sm font-medium text-gray-500">
                            {{ $kartu['label'] }}
                        </span>

                        <span class="w-10 h-10 rounded-xl flex items-center justify-center
                            @if($kartu['warna'] === 'amber') bg-amber-50 text-amber-600
                            @elseif($kartu['warna'] === 'green') bg-green-50 text-green-600
                            @elseif($kartu['warna'] === 'red') bg-red-50 text-red-600
                            @else bg-blue-50 text-blue-600
                            @endif">
                            <span class="material-symbols-outlined">
                                {{ $kartu['ikon'] }}
                            </span>
                        </span>
                    </div>

                    <h3 class="stat-number text-3xl font-extrabold text-[#142B4D] mt-4"
                        data-target="{{ $kartu['jumlah'] }}">
                        0
                    </h3>

                    <div class="flex items-center justify-between mt-4">
                        <span class="text-xs text-gray-400">
                            {{ number_format($kartu['persen'], 1) }}% dari total
                        </span>
                        <span class="material-symbols-outlined text-gray-300 text-lg">
                            arrow_outward
                        </span>
                    </div>

                    <div class="w-full h-1.5 rounded-full bg-gray-100 mt-2 overflow-hidden">
                        <div class="stat-progress h-full rounded-full transition-all duration-1000
                            @if($kartu['warna'] === 'amber') bg-amber-400
                            @elseif($kartu['warna'] === 'green') bg-green-500
                            @elseif($kartu['warna'] === 'red') bg-red-500
                            @else bg-blue-500
                            @endif"
                            data-width="{{ min(100, $kartu['persen']) }}"
                            style="width: 0%">
                        </div>
                    </div>
                </button>
            @endforeach

        </div>

        <!-- DETAIL KARTU -->
        <div id="detailStatistik"
             class="hidden mt-4 bg-blue-50 border border-blue-100 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-blue-600">info</span>
                <div class="flex-1">
                    <p id="detailJudul" class="font-bold text-[#142B4D]"></p>
                    <p id="detailDeskripsi" class="text-sm text-gray-600 mt-1"></p>
                    <p id="detailPersentase" class="text-xs text-blue-700 font-semibold mt-2"></p>
                </div>
                <button type="button" id="tutupDetail"
                        class="text-gray-400 hover:text-gray-700">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
        </div>
    </div>

    <!-- GRAFIK -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- GRAFIK BULANAN -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-5 md:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h3 class="font-bold text-[#142B4D]">Tren Pendaftaran Pelamar</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Aktivitas pendaftaran setiap bulan selama {{ $tahun }}.
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-2 rounded-lg">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Data Bulanan
                </span>
            </div>

            <div class="relative h-72">
                <canvas id="grafikBulanan"></canvas>
            </div>

            <div id="detailBulan"
                 class="mt-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                <p class="text-xs text-gray-400">Detail grafik</p>
                <p class="text-sm font-semibold text-gray-600 mt-1">
                    Klik salah satu batang grafik untuk melihat jumlah pendaftaran pada bulan tersebut.
                </p>
            </div>
        </div>

        <!-- GRAFIK KATEGORI -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 md:p-6">
            <div class="mb-5">
                <h3 class="font-bold text-[#142B4D]">Kategori Pendaftaran</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Perbandingan pelamar karier dan magang.
                </p>
            </div>

            <select id="filterKategori"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm mb-4 focus:ring-2 focus:ring-blue-400 outline-none">
                <option value="semua">Semua Kategori</option>
                <option value="karier">Karier Saja</option>
                <option value="magang">Magang Saja</option>
            </select>

            <div class="relative h-56">
                <canvas id="grafikKategori"></canvas>
            </div>

            <div class="mt-5 space-y-3">
                <button type="button" data-category="karier"
                        class="category-detail flex items-center justify-between w-full text-sm hover:bg-gray-50 rounded-lg p-2 transition">
                    <span class="flex items-center gap-2 text-gray-600">
                        <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                        Pelamar Karier
                    </span>
                    <strong class="text-[#142B4D]">{{ $pelamarKarier }}</strong>
                </button>

                <button type="button" data-category="magang"
                        class="category-detail flex items-center justify-between w-full text-sm hover:bg-gray-50 rounded-lg p-2 transition">
                    <span class="flex items-center gap-2 text-gray-600">
                        <span class="w-3 h-3 rounded-full bg-violet-400"></span>
                        Pelamar Magang
                    </span>
                    <strong class="text-[#142B4D]">{{ $pelamarMagang }}</strong>
                </button>
            </div>

            <div id="detailKategori"
                 class="mt-3 text-xs text-gray-500 bg-gray-50 rounded-lg p-3">
                Klik kategori untuk melihat detail jumlah pendaftar.
            </div>
        </div>

    </div>

    <!-- DATA LOWONGAN -->
    <div>
        <div class="mb-4">
            <h2 class="font-bold text-[#142B4D]">Aktivitas Pembukaan Kesempatan</h2>
            <p class="text-xs text-gray-400 mt-1">
                Jumlah lowongan dan program yang dibuat pada tahun {{ $tahun }}.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Lowongan Pekerjaan Dibuat</p>
                        <h2 class="text-3xl font-extrabold text-[#142B4D] mt-2 stat-number"
                            data-target="{{ $totalPekerjaan }}">0</h2>
                        <p class="text-xs text-gray-400 mt-2">Selama tahun {{ $tahun }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">work</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Program Magang Dibuat</p>
                        <h2 class="text-3xl font-extrabold text-[#142B4D] mt-2 stat-number"
                            data-target="{{ $totalMagang }}">0</h2>
                        <p class="text-xs text-gray-400 mt-2">Selama tahun {{ $tahun }}</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">school</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- REKAP STATUS -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 md:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="font-bold text-[#142B4D]">Rekapitulasi Status Pelamar</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Ringkasan status pendaftaran tahun {{ $tahun }}.
                </p>
            </div>

            <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-2 rounded-lg">
                Periode {{ $tahun }}
            </span>
        </div>

        @php
            $rekapStatus = [
                ['label' => 'Menunggu', 'jumlah' => $totalMenunggu, 'warna' => 'bg-amber-400'],
                ['label' => 'Dalam Proses', 'jumlah' => $totalDiproses, 'warna' => 'bg-blue-500'],
                ['label' => 'Diterima', 'jumlah' => $totalDiterima, 'warna' => 'bg-green-500'],
                ['label' => 'Tidak Lolos', 'jumlah' => $totalDitolak, 'warna' => 'bg-red-500'],
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Status Seleksi</th>
                        <th class="px-5 py-4 text-center font-semibold">Jumlah</th>
                        <th class="px-5 py-4 font-semibold min-w-[180px]">Distribusi</th>
                        <th class="px-5 py-4 text-center font-semibold">Persentase</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ($rekapStatus as $status)
                        @php
                            $persentase = $totalPelamar > 0
                                ? ($status['jumlah'] / $totalPelamar) * 100
                                : 0;
                        @endphp

                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 text-gray-700 font-medium">
                                {{ $status['label'] }}
                            </td>

                            <td class="px-5 py-4 text-center font-bold text-[#142B4D]">
                                {{ number_format($status['jumlah']) }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="{{ $status['warna'] }} h-full rounded-full"
                                         style="width: {{ min(100, $persentase) }}%">
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-center text-gray-600 font-semibold">
                                {{ number_format($persentase, 1) }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot class="bg-gray-50 font-bold text-[#142B4D]">
                    <tr>
                        <td class="px-5 py-4">Total</td>
                        <td class="px-5 py-4 text-center">{{ number_format($totalPelamar) }}</td>
                        <td class="px-5 py-4">100%</td>
                        <td class="px-5 py-4 text-center">
                            {{ $totalPelamar > 0 ? '100%' : '0%' }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- CATATAN -->
    <div class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-xl p-4">
        <span class="material-symbols-outlined text-blue-600">info</span>
        <div>
            <p class="text-sm font-semibold text-[#142B4D]">Informasi Laporan</p>
            <p class="text-xs text-gray-600 mt-1 leading-relaxed">
                Rekap status menunjukkan status terkini dari pendaftaran yang masuk pada tahun terpilih.
                Data grafik bulanan berdasarkan tanggal pendaftaran.
            </p>
        </div>
    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // ANIMASI ANGKA
    // =========================================

    document.querySelectorAll('.stat-number').forEach(function (element) {
        const target = Number(element.dataset.target || 0);
        const duration = 900;
        const startTime = performance.now();

        function animateNumber(currentTime) {
            const progress = Math.min((currentTime - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(target * eased);

            element.textContent = current.toLocaleString('id-ID');

            if (progress < 1) {
                requestAnimationFrame(animateNumber);
            } else {
                element.textContent = target.toLocaleString('id-ID');
            }
        }

        requestAnimationFrame(animateNumber);
    });

    // Animasi progress bar
    setTimeout(function () {
        document.querySelectorAll('.stat-progress').forEach(function (bar) {
            bar.style.width = bar.dataset.width + '%';
        });
    }, 150);

    // =========================================
    // DETAIL KARTU STATISTIK
    // =========================================

    const detailStatistik = document.getElementById('detailStatistik');
    const detailJudul = document.getElementById('detailJudul');
    const detailDeskripsi = document.getElementById('detailDeskripsi');
    const detailPersentase = document.getElementById('detailPersentase');

    document.querySelectorAll('.stat-card').forEach(function (card) {
        card.addEventListener('click', function () {

            document.querySelectorAll('.stat-card').forEach(function (item) {
                item.classList.remove('ring-2', 'ring-blue-400', 'bg-blue-50');
                item.setAttribute('aria-pressed', 'false');
            });

            card.classList.add('ring-2', 'ring-blue-400');
            card.setAttribute('aria-pressed', 'true');

            detailJudul.textContent = card.dataset.label;
            detailDeskripsi.textContent = card.dataset.description;
            detailPersentase.textContent =
                card.dataset.count + ' pelamar • ' +
                card.dataset.percent + '% dari total pendaftar.';

            detailStatistik.classList.remove('hidden');
        });
    });

    document.getElementById('tutupDetail').addEventListener('click', function () {
        detailStatistik.classList.add('hidden');

        document.querySelectorAll('.stat-card').forEach(function (card) {
            card.classList.remove('ring-2', 'ring-blue-400');
            card.setAttribute('aria-pressed', 'false');
        });
    });

    // =========================================
    // FILTER TAHUN OTOMATIS
    // =========================================

    document.getElementById('tahun').addEventListener('change', function () {
        document.getElementById('filterTahun').submit();
    });

    // =========================================
    // GRAFIK BULANAN
    // =========================================

    const dataBulanan = @json($grafikBulanan);

    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    const detailBulan = document.getElementById('detailBulan');

    const chartBulanan = new Chart(
        document.getElementById('grafikBulanan'),
        {
            type: 'bar',
            data: {
                labels: namaBulan,
                datasets: [{
                    label: 'Jumlah Pelamar',
                    data: dataBulanan,
                    backgroundColor: '#3B82F6',
                    hoverBackgroundColor: '#142B4D',
                    borderRadius: 8,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'nearest',
                    intersect: true
                },
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#142B4D',
                        padding: 12,
                        callbacks: {
                            label: function (context) {
                                return context.raw.toLocaleString('id-ID') + ' pelamar';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#F1F5F9'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                onClick: function (event, elements) {
                    if (!elements.length) return;

                    const index = elements[0].index;
                    const bulan = namaBulan[index];
                    const jumlah = dataBulanan[index];

                    detailBulan.innerHTML = `
                        <p class="text-xs text-gray-400">Detail Pendaftaran</p>
                        <div class="flex items-center justify-between gap-3 mt-1">
                            <p class="font-bold text-[#142B4D]">${bulan} {{ $tahun }}</p>
                            <p class="text-lg font-extrabold text-blue-600">
                                ${jumlah.toLocaleString('id-ID')} pelamar
                            </p>
                        </div>
                    `;
                }
            }
        }
    );

    // =========================================
    // GRAFIK KATEGORI
    // =========================================

    const jumlahKarier = {{ (int) $pelamarKarier }};
    const jumlahMagang = {{ (int) $pelamarMagang }};

    const detailKategori = document.getElementById('detailKategori');
    const filterKategori = document.getElementById('filterKategori');

    const chartKategori = new Chart(
        document.getElementById('grafikKategori'),
        {
            type: 'doughnut',
            data: {
                labels: ['Karier', 'Magang'],
                datasets: [{
                    data: [jumlahKarier, jumlahMagang],
                    backgroundColor: ['#3B82F6', '#A78BFA'],
                    hoverBackgroundColor: ['#1D4ED8', '#7C3AED'],
                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                    hoverOffset: 12
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                animation: {
                    animateRotate: true,
                    duration: 1000
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.label + ': ' +
                                    context.raw.toLocaleString('id-ID') + ' pelamar';
                            }
                        }
                    }
                },
                onClick: function (event, elements) {
                    if (!elements.length) return;

                    const index = elements[0].index;
                    const nama = index === 0 ? 'Karier' : 'Magang';
                    const jumlah = index === 0 ? jumlahKarier : jumlahMagang;

                    detailKategori.textContent =
                        'Kategori ' + nama + ' memiliki ' +
                        jumlah.toLocaleString('id-ID') + ' pendaftar pada tahun {{ $tahun }}.';
                }
            }
        }
    );

    // Filter kategori
    filterKategori.addEventListener('change', function () {
        const pilihan = this.value;

        if (pilihan === 'karier') {
            chartKategori.data.datasets[0].data = [jumlahKarier, 0];
        } else if (pilihan === 'magang') {
            chartKategori.data.datasets[0].data = [0, jumlahMagang];
        } else {
            chartKategori.data.datasets[0].data = [jumlahKarier, jumlahMagang];
        }

        chartKategori.update();

        detailKategori.textContent = pilihan === 'semua'
            ? 'Menampilkan seluruh kategori pendaftaran.'
            : pilihan === 'karier'
                ? 'Menampilkan ' + jumlahKarier.toLocaleString('id-ID') + ' pelamar kategori karier.'
                : 'Menampilkan ' + jumlahMagang.toLocaleString('id-ID') + ' pelamar kategori magang.';
    });

    // Klik kategori pada daftar
    document.querySelectorAll('.category-detail').forEach(function (button) {
        button.addEventListener('click', function () {
            const kategori = this.dataset.category;

            filterKategori.value = kategori;
            filterKategori.dispatchEvent(new Event('change'));
        });
    });

});
</script>

<style>
#annual-report .stat-card[aria-pressed="true"] {
    border-color: #60A5FA;
    background: #EFF6FF;
}

#annual-report .stat-card:focus-visible {
    outline: 3px solid #93C5FD;
    outline-offset: 3px;
}

@media print {
    body {
        background: white !important;
    }

    aside,
    nav,
    header,
    footer,
    button,
    form,
    .stat-progress {
        display: none !important;
    }

    #admin-content {
        margin: 0 !important;
    }

    #admin-content main {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    #annual-report {
        gap: 16px !important;
    }

    #annual-report > div {
        break-inside: avoid;
    }

    .shadow-sm,
    .shadow-lg {
        box-shadow: none !important;
    }

    canvas {
        max-width: 100%;
    }

    @page {
        size: landscape;
        margin: 12mm;
    }
}
</style>
@endsection
