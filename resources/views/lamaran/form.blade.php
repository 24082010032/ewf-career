@extends('layouts.publik')

@php $magang = $lowongan->kategori === 'magang'; @endphp

@section('title', 'Formulir Pengajuan Lamaran')

@section('content')
<div class="bg-surface min-h-screen py-10 md:py-14">
    <div class="max-w-5xl mx-auto px-4 md:px-6">

        <div class="mb-8">
            <a href="{{ route('lowongan') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-secondary hover:text-primary transition">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Kembali ke daftar lowongan
            </a>

            <div class="mt-6">
                <span class="inline-flex items-center gap-2 rounded-full bg-secondary-container px-4 py-2 text-xs font-bold text-primary">
                    <span class="material-symbols-outlined text-base">description</span>
                    FORMULIR PENDAFTARAN
                </span>

                <h1 class="mt-4 text-2xl md:text-3xl font-extrabold text-primary">{{ $magang ? 'Formulir Pendaftaran Magang' : 'Formulir Lamaran Kerja' }}</h1>
                <p class="mt-2 text-sm text-on-surface-variant leading-relaxed">
                    Lengkapi informasi pribadi, riwayat pendidikan, dan dokumen sebagai bagian dari proses rekrutmen PT Equityworld Futures.
                </p>
            </div>
        </div>

        <div class="mb-6 overflow-hidden rounded-2xl border border-surface-container bg-card shadow-sm">
            <div class="h-1.5 bg-secondary"></div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-6">
                <div class="w-12 h-12 shrink-0 rounded-xl bg-surface-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl text-secondary">work</span>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-secondary">Lowongan yang dipilih</p>
                    <h2 class="mt-1 text-lg font-bold text-primary">{{ $lowongan->judul }}</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">{{ $lowongan->kategori ?? 'Informasi lowongan' }}</p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                <div class="flex items-center gap-2 font-bold mb-2">
                    <span class="material-symbols-outlined">error</span>
                    Periksa kembali formulir
                </div>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pelamar.lamaran.store', $lowongan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- DATA DIRI --}}
            <section class="rounded-2xl border border-surface-container bg-card p-5 md:p-7 shadow-sm">
                <div class="mb-6 flex items-start gap-3 border-b border-surface-container pb-5">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-surface-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-secondary">person</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-primary">1. Data Diri</h2>
                        <p class="mt-1 text-sm text-on-surface-variant">Informasi pribadi pelamar.</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" value="{{ auth()->user()->name }}" readonly class="form-input bg-surface-container">
                    </div>

                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" value="{{ auth()->user()->email }}" readonly class="form-input bg-surface-container">
                    </div>

                    <div>
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" required value="{{ old('nik', $profil->nik ?? '') }}" maxlength="16" inputmode="numeric" placeholder="Masukkan 16 digit NIK" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="no_whatsapp" required value="{{ old('no_whatsapp', $profil->no_whatsapp ?? '') }}" maxlength="20" placeholder="Contoh: 081234567890" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" required value="{{ old('tempat_lahir', $profil->tempat_lahir ?? '') }}" maxlength="80" placeholder="Masukkan tempat lahir" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" required value="{{ old('tanggal_lahir', isset($profil->tanggal_lahir) ? $profil->tanggal_lahir->format('Y-m-d') : '') }}" max="{{ date('Y-m-d') }}" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required class="form-input">
                            <option value="">Pilih jenis kelamin</option>
                            @foreach (['Laki-laki', 'Perempuan'] as $jk)
                                <option value="{{ $jk }}" @selected(old('jenis_kelamin', $profil->jenis_kelamin ?? '') == $jk)>{{ $jk }}</option>
                            @endforeach
                        </select>
                    </div>

                    @unless ($magang)
                    <div>
                        <label class="form-label">Status Pernikahan</label>
                        <select name="status_pernikahan" required class="form-input">
                            <option value="">Pilih status</option>
                            @foreach (['Belum Menikah', 'Menikah', 'Lainnya'] as $status)
                                <option value="{{ $status }}" @selected(old('status_pernikahan', $profil->status_pernikahan ?? 'Belum Menikah') == $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endunless

                    <div class="md:col-span-2">
                        <label class="form-label">Alamat Domisili</label>
                        <textarea name="alamat_domisili" required rows="3" maxlength="1000" placeholder="Masukkan alamat domisili lengkap" class="form-input">{{ old('alamat_domisili', $profil->alamat_domisili ?? '') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- PENDIDIKAN --}}
            <section class="rounded-2xl border border-surface-container bg-card p-5 md:p-7 shadow-sm">
                <div class="mb-6 flex items-start gap-3 border-b border-surface-container pb-5">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-surface-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-secondary">school</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-primary">2. Riwayat Pendidikan</h2>
                        <p class="mt-1 text-sm text-on-surface-variant">Informasi pendidikan terakhir.</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="form-label">Jenjang Pendidikan</label>
                        <select name="jenjang" required class="form-input">
                            <option value="">Pilih jenjang</option>
                            @foreach (['SMA/SMK', 'D3', 'S1', 'S2'] as $jenjang)
                                <option value="{{ $jenjang }}" @selected(old('jenjang', $profil->jenjang ?? '') == $jenjang)>{{ $jenjang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">{{ $magang ? 'Perkiraan Tahun Lulus' : 'Tahun Lulus' }}</label>
                        <input type="number" name="tahun_lulus" required value="{{ old('tahun_lulus', $profil->tahun_lulus ?? '') }}" min="1950" max="{{ date('Y') + 5 }}" placeholder="Contoh: 2026" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Nama Institusi</label>
                        <input type="text" name="institusi" required value="{{ old('institusi', $profil->institusi ?? '') }}" maxlength="150" placeholder="Nama sekolah atau universitas" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" required value="{{ old('jurusan', $profil->jurusan ?? '') }}" maxlength="100" placeholder="Masukkan jurusan" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">IPK / Nilai Rata-rata</label>
                        <input type="number" name="ipk" step="0.01" min="0" max="4" value="{{ old('ipk', $profil->ipk ?? '') }}" placeholder="Contoh: 3.50" class="form-input">
                        <p class="mt-2 text-xs text-on-surface-variant">Isi dengan angka maksimal 4.00.</p>
                    </div>

                    <div>
                        <label class="form-label">{{ $magang ? 'Kegiatan / Organisasi' : 'Pengalaman Organisasi' }}</label>
                        <input type="text" name="pengalaman_organisasi" value="{{ old('pengalaman_organisasi', $profil->pengalaman_organisasi ?? '') }}" maxlength="255" placeholder="Opsional" class="form-input">
                    </div>
                </div>
            </section>

            {{-- INFORMASI LAMARAN --}}
            <section class="rounded-2xl border border-surface-container bg-card p-5 md:p-7 shadow-sm">
                <div class="mb-6 flex items-start gap-3 border-b border-surface-container pb-5">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-surface-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-secondary">work_outline</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-primary">3. Informasi Lamaran</h2>
                        <p class="mt-1 text-sm text-on-surface-variant">Lengkapi informasi tambahan pengajuan.</p>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="form-label">{{ $magang ? 'Rencana Mulai Magang' : 'Kesiapan Mulai' }} Bekerja</label>
                        <select name="kesiapan_mulai" required class="form-input">
                            <option value="">Pilih kesiapan</option>
                            @foreach (['Segera', '1 Bulan', 'Awal Bulan Depan'] as $pilihan)
                                <option value="{{ $pilihan }}" @selected(old('kesiapan_mulai', 'Segera') == $pilihan)>{{ $pilihan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Mengetahui Informasi Lowongan Dari</label>
                        <select name="sumber_informasi" class="form-input">
                            <option value="">Pilih sumber informasi</option>
                            @foreach (['Website Resmi', 'Instagram', 'LinkedIn', 'Job Portal', 'Teman/Keluarga', 'Lainnya'] as $sumber)
                                <option value="{{ $sumber }}" @selected(old('sumber_informasi') == $sumber)>{{ $sumber }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    @foreach ($magang ? ['semester' => 'Semester / Kelas', 'durasi_magang' => 'Durasi Magang (mis. 3 bulan)'] : ['gaji_harapan' => 'Gaji yang Diharapkan'] as $nama => $label)
                        <div>
                            <label class="form-label">{{ $label }}</label>
                            <input type="text" name="{{ $nama }}" @required($magang) value="{{ old($nama) }}" class="form-input">
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- DOKUMEN --}}
            <section class="rounded-2xl border border-surface-container bg-card p-5 md:p-7 shadow-sm">
                <div class="mb-6 flex items-start gap-3 border-b border-surface-container pb-5">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-surface-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-secondary">upload_file</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-primary">4. Unggah Dokumen</h2>
                        <p class="mt-1 text-sm text-on-surface-variant">Semua dokumen wajib diunggah, kecuali sertifikat. Ukuran maksimal 5 MB per file.</p>
                    </div>
                </div>

                <a href="{{ route('surat.lamaran', $magang ? ['magang' => 1] : []) }}" target="_blank" class="mb-4 inline-block text-sm font-semibold text-secondary underline">Lihat &amp; cetak template surat lamaran</a>

                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ([
                        'cv' => 'Curriculum Vitae (CV)',
                        'surat_lamaran' => $magang ? 'Surat Pengantar Kampus / Sekolah' : 'Surat Lamaran',
                        'ijazah_transkrip' => $magang ? 'Transkrip Nilai / Rapor' : 'Ijazah / Transkrip Nilai',
                        'sertifikat' => 'Sertifikat Pendukung',
                        'proposal' => 'Proposal Magang',
                    ] as $field => $label)
                        @continue($magang ? in_array($field, ['ijazah_transkrip', 'sertifikat']) : $field === 'proposal')
                        <div class="rounded-xl border border-dashed border-surface-container-high p-4">
                            <label class="form-label">{{ $label }}</label>

                            <input
                                type="file"
                                name="{{ $field }}"
                                @required($field !== 'sertifikat')
                                class="mt-2 block w-full text-sm text-on-surface-variant file:mr-3 file:rounded-lg file:border-0 file:bg-surface-container file:px-4 file:py-2.5 file:font-semibold file:text-primary hover:file:bg-surface-container-high"
                            >

                            <p class="mt-2 text-xs text-on-surface-variant">
                                Format file bebas, maksimal 5 MB.
                            </p>

                            @error($field)
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- PERNYATAAN --}}
            <div class="rounded-2xl border border-surface-container bg-card p-5 md:p-6 shadow-sm">
                <label class="flex items-start gap-3 text-sm text-on-surface-variant">
                    <input type="checkbox" required class="mt-1 rounded border-surface-container-high text-primary focus:ring-secondary">
                    <span>
                        Saya menyatakan bahwa seluruh data dan dokumen yang diberikan adalah benar dan dapat dipertanggungjawabkan.
                    </span>
                </label>
            </div>

            {{-- TOMBOL --}}
            <div style="display:flex !important; flex-direction:row !important; justify-content:flex-end !important; align-items:center !important; gap:12px !important; width:100% !important; margin-top:24px !important; padding:16px 0 32px !important;">

                <a href="{{ route('lowongan') }}"
                   style="display:inline-flex !important; align-items:center !important; justify-content:center !important; padding:14px 24px !important; border:1px solid #d8dee8 !important; border-radius:10px !important; background:#ffffff !important; color:#263449 !important; font-size:14px !important; font-weight:700 !important; text-decoration:none !important;">
                    Batal
                </a>

                <button type="submit"
                        style="display:inline-flex !important; visibility:visible !important; opacity:1 !important; align-items:center !important; justify-content:center !important; gap:8px !important; padding:14px 28px !important; border:none !important; border-radius:10px !important; background:#172b4d !important; color:#ffffff !important; font-size:14px !important; font-weight:700 !important; cursor:pointer !important;">
                    Kirim Lamaran
                </button>
            </div>

        </form>
    </div>
</div>

@push('head')
<style>
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: #263449;
    }

    .form-input {
        display: block;
        width: 100%;
        border: 1px solid #d8dee8;
        border-radius: 0.75rem;
        background: #fff;
        padding: 0.8rem 1rem;
        font-size: 0.875rem;
        color: #263449;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-input:focus {
        outline: none;
        border-color: #b18a45;
        box-shadow: 0 0 0 3px rgba(177, 138, 69, 0.13);
    }

    .form-input::placeholder {
        color: #9aa4b2;
    }
</style>
@endpush
@endsection
