
@extends('layouts.dasbor')

@section('content')
<div class="create-job-page">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <span>Dashboard</span>
                <span>/</span>
                <a href="{{ route('admin.pekerjaan') }}">Monitoring Pekerjaan</a>
                <span>/</span>
                <strong>Tambah Lowongan</strong>
            </div>
            <h1>Tambah Lowongan Pekerjaan</h1>
            <p>Lengkapi informasi posisi pekerjaan yang akan dibuka untuk pelamar.</p>
        </div>
        <div class="header-icon">💼</div>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Data belum berhasil disimpan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pekerjaan.store') }}" method="POST">
        @csrf

        <div class="form-layout">
            <div class="form-main">
                <div class="form-card">
                    <div class="card-heading">
                        <span class="heading-icon">📋</span>
                        <div>
                            <h2>Informasi Lowongan</h2>
                            <p>Masukkan informasi utama pekerjaan.</p>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="kode_ref">Kode Lowongan <span>*</span></label>
                            <input id="kode_ref" name="kode_ref" type="text"
                                value="{{ old('kode_ref') }}"
                                placeholder="Contoh: EWF-KRY-001" required>
                        </div>

                        <div class="form-group">
                            <label for="judul">Nama Posisi <span>*</span></label>
                            <input id="judul" name="judul" type="text"
                                value="{{ old('judul') }}"
                                placeholder="Contoh: Financial Consultant" required>
                        </div>

                        <div class="form-group">
                            <label for="departemen">Departemen</label>
                            <input id="departemen" name="departemen" type="text"
                                value="{{ old('departemen') }}"
                                placeholder="Contoh: Financial Consultant">
                        </div>

                        <div class="form-group">
                            <label for="tipe">Tipe Pekerjaan <span>*</span></label>
                            <select id="tipe" name="tipe" required>
                                <option value="">Pilih tipe pekerjaan</option>
                                <option value="Full Time" @selected(old('tipe') === 'Full Time')>Full Time</option>
                                <option value="Kontrak" @selected(old('tipe') === 'Kontrak')>Kontrak</option>
                                <option value="Magang" @selected(old('tipe') === 'Magang')>Magang</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="batas_lamaran">Batas Akhir Lamaran <span>*</span></label>
                            <input id="batas_lamaran" name="batas_lamaran" type="date"
                                value="{{ old('batas_lamaran') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="min_pengalaman">Minimal Pengalaman</label>
                            <input id="min_pengalaman" name="min_pengalaman" type="text"
                                value="{{ old('min_pengalaman') }}"
                                placeholder="Contoh: Fresh Graduate">
                        </div>
                    </div>
                </div>

                <div class="form-card">
                    <div class="card-heading">
                        <span class="heading-icon">📝</span>
                        <div>
                            <h2>Deskripsi Pekerjaan</h2>
                            <p>Jelaskan informasi pekerjaan secara lebih lengkap.</p>
                        </div>
                    </div>

                    <div class="form-group full">
                        <label for="deskripsi">Deskripsi Pekerjaan</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5"
                            placeholder="Jelaskan gambaran umum posisi pekerjaan...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-group full">
                        <label for="tanggung_jawab">Tanggung Jawab</label>
                        <textarea id="tanggung_jawab" name="tanggung_jawab" rows="5"
                            placeholder="Tuliskan tanggung jawab pekerjaan...">{{ old('tanggung_jawab') }}</textarea>
                    </div>

                    <div class="form-group full">
                        <label for="kualifikasi">Kualifikasi</label>
                        <textarea id="kualifikasi" name="kualifikasi" rows="5"
                            placeholder="Tuliskan persyaratan atau kualifikasi pelamar...">{{ old('kualifikasi') }}</textarea>
                    </div>

                    <div class="form-group full">
                        <label for="benefit">Benefit</label>
                        <textarea id="benefit" name="benefit" rows="4"
                            placeholder="Tuliskan fasilitas atau benefit yang diberikan...">{{ old('benefit') }}</textarea>
                    </div>
                </div>
            </div>

            <aside class="form-side">
                <div class="side-card">
                    <div class="card-heading">
                        <span class="heading-icon">⚙️</span>
                        <div>
                            <h2>Pengaturan Publikasi</h2>
                            <p>Atur status lowongan.</p>
                        </div>
                    </div>

                    <div class="form-group full">
                        <label for="status">Status Lowongan <span>*</span></label>
                        <select id="status" name="status" required>
                            <option value="buka" @selected(old('status', 'buka') === 'buka')>Dibuka</option>
                            <option value="tutup" @selected(old('status') === 'tutup')>Ditutup</option>
                        </select>
                    </div>

                    <div class="location-info">
                        <span>📍</span>
                        <div>
                            <strong>Lokasi Penempatan</strong>
                            <small>PT Equityworld Futures Cabang Surabaya</small>
                        </div>
                    </div>

                    <div class="info-note">
                        💡 Pastikan informasi lowongan sudah benar sebelum disimpan.
                    </div>
                </div>

                <div class="action-card">
                    <button type="submit" class="save-button">
                        <span>✓</span> Simpan Lowongan
                    </button>
                    <a href="{{ route('admin.pekerjaan') }}" class="cancel-button">
                        Kembali
                    </a>
                </div>
            </aside>
        </div>
    </form>
</div>
@endsection

@push('head')
<style>
.create-job-page {
    --navy: #142b4d;
    --blue: #4778c7;
    color: #253650;
    padding-bottom: 35px;
}
.create-job-page * { box-sizing: border-box; }

.page-header {
    display:flex; justify-content:space-between; align-items:center;
    padding:28px 32px; margin-bottom:22px;
    border:1px solid #e0e9f7; border-radius:22px;
    background:linear-gradient(115deg,#e9f2ff,#f5f1ff);
}
.breadcrumb { display:flex; flex-wrap:wrap; gap:9px; color:#8492a8; font-size:11px; margin-bottom:12px; }
.breadcrumb a { color:#4778c7; text-decoration:none; }
.breadcrumb strong { color:#4778c7; }
.page-header h1 { margin:0 0 7px; color:var(--navy); font-size:25px; font-weight:800; }
.page-header p { margin:0; color:#71819a; font-size:12px; }
.header-icon {
    width:78px; height:78px; display:grid; place-items:center;
    border-radius:23px; background:#ffffffb8; font-size:35px;
    box-shadow:0 10px 22px #3d5d9115; transform:rotate(7deg);
    transition:.3s;
}
.page-header:hover .header-icon { transform:rotate(-7deg) translateY(-4px); }

.form-layout { display:grid; grid-template-columns:minmax(0,1fr) 285px; gap:20px; align-items:start; }
.form-main { display:grid; gap:18px; }
.form-card, .side-card, .action-card {
    background:white; border:1px solid #e9edf3; border-radius:19px;
    padding:23px; box-shadow:0 5px 20px #1e325008;
}
.card-heading { display:flex; align-items:center; gap:12px; margin-bottom:23px; }
.heading-icon {
    width:42px; height:42px; display:grid; place-items:center;
    background:#edf4ff; border-radius:13px; font-size:19px;
}
.card-heading h2 { color:var(--navy); font-size:15px; font-weight:800; margin:0 0 5px; }
.card-heading p { color:#91a0b4; font-size:11px; margin:0; }

.form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:19px; }
.form-group { min-width:0; }
.form-group.full { margin-top:18px; }
.form-group label {
    display:block; color:#52627a; font-size:11px;
    font-weight:700; margin-bottom:8px;
}
.form-group label span { color:#e36b79; }
.form-group input, .form-group select, .form-group textarea {
    width:100%; border:1px solid #e4eaf2; border-radius:10px;
    background:#fafbfd; color:#253650; padding:12px 13px;
    font:inherit; font-size:12px; outline:none; transition:.2s;
}
.form-group input, .form-group select { min-height:43px; }
.form-group textarea { resize:vertical; line-height:1.7; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color:#7da5e4; background:white;
    box-shadow:0 0 0 3px #4778c71a;
}
.form-group input::placeholder, .form-group textarea::placeholder { color:#aab4c2; }

.form-side { display:grid; gap:15px; position:sticky; top:20px; }
.side-card .card-heading { margin-bottom:20px; }
.location-info {
    display:flex; gap:10px; align-items:flex-start;
    padding:13px; margin-top:18px; border-radius:12px;
    background:#edf4ff;
}
.location-info > span { font-size:18px; }
.location-info strong, .location-info small { display:block; }
.location-info strong { color:#355b91; font-size:11px; margin-bottom:5px; }
.location-info small { color:#7188a8; font-size:10px; line-height:1.5; }
.info-note {
    margin-top:13px; padding:12px; border-radius:11px;
    background:#fff5e8; color:#a77b39; font-size:10px; line-height:1.6;
}
.action-card { display:grid; gap:10px; }
.save-button, .cancel-button {
    width:100%; min-height:43px; display:flex; align-items:center;
    justify-content:center; gap:8px; border:0; border-radius:10px;
    text-decoration:none; font-size:12px; font-weight:800; cursor:pointer;
    transition:.2s;
}
.save-button { background:var(--navy); color:white; }
.save-button:hover { background:#244a7c; transform:translateY(-2px); box-shadow:0 7px 15px #142b4d25; }
.save-button span { font-size:16px; }
.cancel-button { background:#f1f3f7; color:#66758b; }
.cancel-button:hover { background:#e6eaf0; }

.alert-error {
    padding:15px 18px; margin-bottom:18px; border-radius:12px;
    background:#fff0f0; border:1px solid #f5d4d7; color:#b94c5a; font-size:12px;
}
.alert-error ul { margin:8px 0 0; padding-left:20px; line-height:1.7; }

@media(max-width:900px) {
    .form-layout { grid-template-columns:1fr; }
    .form-side { position:static; grid-template-columns:1fr 1fr; align-items:start; }
}
@media(max-width:600px) {
    .page-header { padding:22px 19px; }
    .page-header h1 { font-size:20px; }
    .header-icon { width:55px; height:55px; font-size:26px; border-radius:17px; }
    .form-grid { grid-template-columns:1fr; gap:15px; }
    .form-card, .side-card, .action-card { padding:18px; }
    .form-side { grid-template-columns:1fr; }
}
</style>
@endpush
