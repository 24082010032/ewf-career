@extends('layouts.dasbor')

@section('title', 'Detail Pelamar')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('hrd.pelamar') }}"
               class="text-sm font-medium text-gray-500 hover:text-[#142B4D]">
                ← Kembali ke Data Pelamar
            </a>
            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                Detail & Proses Pelamar
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap dan proses seleksi kandidat.
            </p>
        </div>

        <span class="rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
            {{ $statusList[$lamaran->status] ?? ucfirst($lamaran->status) }}
        </span>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-5 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
            <p class="mb-1 font-semibold">Evaluasi gagal disimpan:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- IDENTITAS PELAMAR --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-gray-800">
            Informasi Pelamar
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs text-gray-500">Nama Lengkap</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $lamaran->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Email</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Nomor WhatsApp</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->no_whatsapp ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">NIK</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->nik ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Tempat, Tanggal Lahir</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->tempat_lahir ?? '-' }},
                    {{ $lamaran->user->profil->tanggal_lahir?->format('d/m/Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Jenis Kelamin</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->jenis_kelamin ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Status Pernikahan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->status_pernikahan ?? '-' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-xs text-gray-500">Alamat Domisili</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->alamat_domisili ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- PENDIDIKAN --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-gray-800">
            Riwayat Pendidikan
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs text-gray-500">Jenjang Pendidikan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->jenjang ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Institusi</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->institusi ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Jurusan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->jurusan ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">IPK</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->ipk ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Tahun Lulus</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->tahun_lulus ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Pengalaman Organisasi</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->user->profil->pengalaman_organisasi ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- INFORMASI LAMARAN --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-gray-800">
            Informasi Lamaran
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs text-gray-500">Nomor Registrasi</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $lamaran->no_registrasi }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Posisi Dilamar</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $lamaran->lowongan->judul ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Kategori</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ ($lamaran->lowongan->kategori ?? '') == 'magang'
                        ? 'Program Magang' : 'Lowongan Kerja' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Tanggal Pendaftaran</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->created_at?->format('d F Y, H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Kesiapan Mulai</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->kesiapan_mulai ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Sumber Informasi</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $lamaran->sumber_informasi ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- DOKUMEN --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Dokumen Persyaratan
        </h2>

        @php
            $namaDokumen = [
                'cv' => 'Curriculum Vitae (CV)',
                'surat_lamaran' => 'Surat Lamaran',
                'ijazah_transkrip' => 'Ijazah / Transkrip Nilai',
                'sertifikat' => 'Sertifikat Pendukung',
            ];
        @endphp

        @forelse ($lamaran->dokumen as $dokumen)
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-2xl text-[#24466D]">
                        description
                    </span>

                    <div>
                        <p class="font-semibold text-gray-800">
                            {{ $namaDokumen[$dokumen->jenis] ?? ucfirst($dokumen->jenis) }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $dokumen->nama_file }}
                            · {{ $dokumen->ukuran_kb ?? 0 }} KB
                        </p>
                    </div>
                </div>

                <a href="{{ route('hrd.dokumen.lihat', $dokumen->id) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="rounded-lg border border-[#142B4D] px-4 py-2 text-xs font-semibold text-[#142B4D] hover:bg-gray-50">
                    Lihat Dokumen
                </a>
            </div>
        @empty
            <p class="rounded-lg bg-gray-50 p-5 text-center text-sm text-gray-500">
                Pelamar belum mengunggah dokumen.
            </p>
        @endforelse
    </div>

    {{-- EVALUASI DAN CATATAN HRD --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="text-lg font-semibold text-gray-800">
                Evaluasi dan Catatan HRD
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Berikan penilaian dan tentukan status proses seleksi pelamar.
            </p>
        </div>

        <form action="{{ route('hrd.pelamar.evaluasi', $lamaran->id) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- SKOR EVALUASI --}}
            <div>
                <label for="skor_evaluasi"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Skor Evaluasi
                </label>

                <div class="flex items-center gap-3">
                    <input type="number"
                           id="skor_evaluasi"
                           name="skor_evaluasi"
                           min="0"
                           max="100"
                           value="{{ old('skor_evaluasi', $lamaran->skor_evaluasi) }}"
                           placeholder="Masukkan skor (0-100)"
                           class="w-full max-w-xs rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#24466D] focus:outline-none focus:ring-1 focus:ring-[#24466D]">

                    <span class="text-sm font-medium text-gray-500">
                        / 100
                    </span>
                </div>

                <p class="mt-1 text-xs text-gray-400">
                    Masukkan nilai evaluasi antara 0 sampai 100.
                </p>
            </div>

            {{-- STATUS LAMARAN --}}
            <div>
                <label for="status"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Status Lamaran
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 focus:border-[#24466D] focus:outline-none focus:ring-1 focus:ring-[#24466D]">

                    @foreach ($statusList as $key => $label)
                        <option value="{{ $key }}"
                            {{ old('status', $lamaran->status) == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- CATATAN HRD --}}
            <div>
                <label for="catatan_hrd"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Catatan HRD
                </label>

                <textarea id="catatan_hrd"
                          name="catatan_hrd"
                          rows="5"
                          placeholder="Tuliskan hasil evaluasi, pertimbangan, atau catatan mengenai pelamar..."
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm text-gray-700 focus:border-[#24466D] focus:outline-none focus:ring-1 focus:ring-[#24466D]">{{ old('catatan_hrd', $lamaran->catatan_hrd) }}</textarea>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-100 pt-5">
                <a href="{{ route('hrd.pelamar') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                    Kembali
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#142B4D] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#24466D]">
                    Simpan Evaluasi
                </button>
            </div>

        </form>
    </div>

    {{-- JADWAL WAWANCARA --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Jadwal Wawancara
        </h2>

        @if ($lamaran->wawancara)
            <div class="grid grid-cols-1 gap-4 rounded-lg bg-gray-50 p-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-gray-500">Waktu</p>
                    <p class="mt-1 font-semibold text-gray-800">
                        {{ $lamaran->wawancara->waktu?->format('d F Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Pewawancara</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $lamaran->wawancara->pewawancara ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Media</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $lamaran->wawancara->media ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Link / Ruang</p>
                    <p class="mt-1 break-all font-medium text-gray-800">
                        {{ $lamaran->wawancara->link_atau_ruang ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Konfirmasi</p>
                    <p class="mt-1 font-medium {{ $lamaran->wawancara->dikonfirmasi ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ $lamaran->wawancara->dikonfirmasi ? 'Dikonfirmasi' : 'Belum Dikonfirmasi' }}
                    </p>
                </div>
            </div>
        @else
            <p class="rounded-lg bg-gray-50 p-5 text-center text-sm text-gray-500">
                Belum ada jadwal wawancara.
            </p>
        @endif
    </div>

</div>
@endsection
