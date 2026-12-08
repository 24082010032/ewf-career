@extends('layouts.dasbor')

@section('content')
<div class="job-monitor">
    <div class="job-header">
        <div>
            <div class="job-breadcrumb">
                <span>Dashboard</span>
                <span>/</span>
                <strong>Monitoring Pekerjaan</strong>
            </div>
            <h1>Monitoring Pekerjaan</h1>
            <p>Pantau seluruh lowongan kerja dan perkembangan proses rekrutmen PT Equityworld Futures Cabang Surabaya.</p>
        </div>

        <div class="header-decoration">
            <span>💼</span>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="job-stats">
        <div class="stat-card stat-blue">
            <div class="stat-top">
                <div class="stat-icon">💼</div>
                <span class="stat-label">Total Lowongan</span>
            </div>
            <div class="stat-number">{{ $totalPekerjaan }}</div>
            <div class="stat-note">Seluruh lowongan pekerjaan</div>
        </div>

        <div class="stat-card stat-green">
            <div class="stat-top">
                <div class="stat-icon">🟢</div>
                <span class="stat-label">Lowongan Dibuka</span>
            </div>
            <div class="stat-number">{{ $pekerjaanBuka }}</div>
            <div class="stat-note">Sedang menerima lamaran</div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-top">
                <div class="stat-icon">🔒</div>
                <span class="stat-label">Lowongan Ditutup</span>
            </div>
            <div class="stat-number">{{ $pekerjaanTutup }}</div>
            <div class="stat-note">Tidak menerima lamaran baru</div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-top">
                <div class="stat-icon">👥</div>
                <span class="stat-label">Total Pelamar</span>
            </div>
            <div class="stat-number">{{ $totalPelamar }}</div>
            <div class="stat-note">Pendaftaran pada lowongan kerja</div>
        </div>
    </div>

    {{-- Ringkasan hasil seleksi --}}
    <div class="selection-summary">
        <div>
            <span class="summary-title">Ringkasan Hasil Rekrutmen</span>
            <span class="summary-subtitle">Status seluruh lamaran pekerjaan</span>
        </div>

        <div class="summary-items">
            <div class="summary-item">
                <span class="summary-dot dot-process"></span>
                <div>
                    <strong>{{ $totalPelamar - $pelamarDiterima - $pelamarDitolak }}</strong>
                    <small>Dalam Proses</small>
                </div>
            </div>

            <div class="summary-item">
                <span class="summary-dot dot-accepted"></span>
                <div>
                    <strong>{{ $pelamarDiterima }}</strong>
                    <small>Diterima</small>
                </div>
            </div>

            <div class="summary-item">
                <span class="summary-dot dot-rejected"></span>
                <div>
                    <strong>{{ $pelamarDitolak }}</strong>
                    <small>Tidak Lolos</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar pekerjaan --}}
    <div class="job-list-card">
        <div class="list-heading">
            <div>
                <h2>Daftar Lowongan Pekerjaan</h2>
                <p>Informasi lowongan dan jumlah pelamar yang terdaftar.</p>
            </div>

            <div class="heading-actions">
                <span class="location-badge">📍 Surabaya</span>

                <a href="{{ route('admin.pekerjaan.create') }}" class="add-job-button">
                    <span>＋</span> Tambah Lowongan
                </a>
            </div>
        </div>

        {{-- Pencarian dan filter --}}
        <form action="{{ route('admin.pekerjaan') }}" method="GET" class="filter-form">
            <div class="search-box">
                <span>⌕</span>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari posisi, kode, atau departemen..."
                >
            </div>

            <select name="status" class="status-filter">
                <option value="">Semua Status</option>
                <option value="buka" {{ $statusAktif === 'buka' ? 'selected' : '' }}>
                    Dibuka
                </option>
                <option value="tutup" {{ $statusAktif === 'tutup' ? 'selected' : '' }}>
                    Ditutup
                </option>
            </select>

            <button type="submit" class="filter-button">Terapkan</button>

            @if($search || $statusAktif)
                <a href="{{ route('admin.pekerjaan') }}" class="reset-button">Reset</a>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="table-wrapper">
            <table class="job-table">
                <thead>
                    <tr>
                        <th>POSISI PEKERJAAN</th>
                        <th>DEPARTEMEN</th>
                        <th>BATAS LAMARAN</th>
                        <th>JUMLAH PELAMAR</th>
                        <th>HASIL SELEKSI</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pekerjaan as $item)
                        <tr>
                            <td>
                                <div class="position-cell">
                                    <div class="position-icon">💼</div>
                                    <div>
                                        <strong>{{ $item->judul }}</strong>
                                        <small>{{ $item->kode_ref }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="department-text">
                                    {{ $item->departemen ?: 'Belum ditentukan' }}
                                </span>
                            </td>

                            <td>
                                <span class="deadline-text">
                                    {{ $item->batas_lamaran?->format('d M Y') ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="applicant-count">
                                    👥 {{ $item->lamaran_count }} pelamar
                                </span>
                            </td>

                            <td>
                                <div class="result-counts">
                                    <span class="result-accepted" title="Diterima">
                                        ✓ {{ $item->pelamar_diterima_count }}
                                    </span>
                                    <span class="result-rejected" title="Tidak lolos">
                                        ✕ {{ $item->pelamar_ditolak_count }}
                                    </span>
                                    <span class="result-process" title="Dalam proses">
                                        ◷ {{ $item->pelamar_dalam_proses_count }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                @if($item->status === 'buka')
                                    <span class="status-badge status-open">● Dibuka</span>
                                @else
                                    <span class="status-badge status-closed">● Ditutup</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a
                                        href="{{ route('admin.pekerjaan.edit', $item->id) }}"
                                        class="edit-button"
                                    >
                                        ✏️ Edit
                                    </a>

                                    <a
                                        href="{{ route('admin.pekerjaan.detail', $item->id) }}"
                                        class="detail-button"
                                    >
                                        Detail <span>→</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <span>📂</span>
                                    <strong>Belum ada lowongan pekerjaan</strong>
                                    <p>
                                        @if($search || $statusAktif)
                                            Tidak ditemukan lowongan yang sesuai dengan pencarian atau filter.
                                        @else
                                            Data lowongan pekerjaan akan muncul di sini setelah tersedia.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pekerjaan->hasPages())
            <div class="pagination-wrapper">
                {{ $pekerjaan->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('head')
<style>
    .job-monitor {
        --navy: #142b4d;
        --blue: #4778c7;
        --muted: #8492a8;
        color: #253650;
        padding-bottom: 35px;
    }

    .job-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(115deg, #e9f2ff, #f5f1ff);
        border: 1px solid #e0e9f7;
        border-radius: 23px;
        padding: 30px 35px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .job-breadcrumb {
        display: flex;
        gap: 9px;
        font-size: 12px;
        color: #8492a8;
        margin-bottom: 13px;
    }

    .job-breadcrumb strong {
        color: #4778c7;
    }

    .job-header h1 {
        font-size: 27px;
        font-weight: 800;
        color: var(--navy);
        margin: 0 0 8px;
    }

    .job-header p {
        color: #71819a;
        font-size: 13px;
        line-height: 1.7;
        max-width: 650px;
        margin: 0;
    }

    .header-decoration {
        width: 105px;
        height: 105px;
        border-radius: 30px;
        background: rgba(255,255,255,.65);
        display: grid;
        place-items: center;
        font-size: 47px;
        transform: rotate(8deg);
        box-shadow: 0 12px 25px rgba(61, 93, 145, .09);
        flex-shrink: 0;
        margin-right: 25px;
        transition: .35s ease;
    }

    .job-header:hover .header-decoration {
        transform: rotate(-7deg) translateY(-5px);
    }

    .job-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 20px;
    }

    .stat-card {
        padding: 20px;
        border-radius: 19px;
        border: 1px solid transparent;
        transition: transform .25s ease, box-shadow .25s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 25px rgba(35, 55, 90, .10);
    }

    .stat-blue { background: #edf4ff; border-color: #dce9ff; }
    .stat-green { background: #eaf8f1; border-color: #d6f0e2; }
    .stat-orange { background: #fff4e8; border-color: #f8e7d1; }
    .stat-purple { background: #f2edff; border-color: #e6ddff; }

    .stat-top {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stat-icon {
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        background: rgba(255,255,255,.8);
        border-radius: 12px;
        font-size: 17px;
    }

    .stat-label {
        color: #697991;
        font-size: 12px;
        font-weight: 600;
    }

    .stat-number {
        color: var(--navy);
        font-size: 32px;
        font-weight: 800;
        margin: 12px 0 3px;
    }

    .stat-note {
        color: #8492a8;
        font-size: 11px;
    }

    .selection-summary {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 19px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }

    .summary-title {
        display: block;
        font-weight: 800;
        color: var(--navy);
        font-size: 14px;
        margin-bottom: 5px;
    }

    .summary-subtitle {
        color: #91a0b4;
        font-size: 11px;
    }

    .summary-items {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .summary-item {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .summary-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .dot-process { background: #e8a23b; }
    .dot-accepted { background: #36b47c; }
    .dot-rejected { background: #e36b79; }

    .summary-item strong {
        display: block;
        font-size: 17px;
        color: var(--navy);
    }

    .summary-item small {
        display: block;
        color: #8492a8;
        font-size: 10px;
        margin-top: 2px;
    }

    .job-list-card {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 21px;
        padding: 24px;
        box-shadow: 0 5px 20px rgba(30, 50, 80, .025);
    }

    .list-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 23px;
    }

    .list-heading h2 {
        color: var(--navy);
        font-size: 17px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .list-heading p {
        color: #91a0b4;
        font-size: 11px;
        margin: 0;
    }

    .heading-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .location-badge {
        background: #edf4ff;
        color: #4778c7;
        border-radius: 30px;
        padding: 9px 14px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .add-job-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        background: #142b4d;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        transition: .25s ease;
    }

    .add-job-button span {
        font-size: 17px;
        line-height: 1;
    }

    .add-job-button:hover {
        background: #244a7c;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 7px 15px rgba(20,43,77,.18);
    }

    .filter-form {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
        min-width: 220px;
        display: flex;
        align-items: center;
        gap: 9px;
        border: 1px solid #e6ebf2;
        background: #fafbfd;
        border-radius: 11px;
        padding: 0 13px;
    }

    .search-box span {
        font-size: 22px;
        color: #8492a8;
    }

    .search-box input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        height: 42px;
        font-size: 12px;
        color: #253650;
    }

    .status-filter {
        min-width: 145px;
        border: 1px solid #e6ebf2;
        background: #fafbfd;
        color: #52627a;
        border-radius: 11px;
        padding: 0 12px;
        font-size: 12px;
        outline: none;
    }

    .filter-button, .reset-button {
        border: none;
        border-radius: 11px;
        padding: 0 17px;
        min-height: 42px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: .2s;
    }

    .filter-button {
        background: var(--navy);
        color: white;
    }

    .filter-button:hover {
        background: #244a7c;
        transform: translateY(-2px);
    }

    .reset-button {
        background: #f1f3f7;
        color: #66758b;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .job-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .job-table thead {
        background: #f6f8fc;
    }

    .job-table th {
        color: #8996a9;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .45px;
        padding: 15px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .job-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #f0f2f6;
        font-size: 12px;
        vertical-align: middle;
    }

    .job-table tbody tr {
        transition: background .2s;
    }

    .job-table tbody tr:hover {
        background: #f9fbff;
    }

    .position-cell {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .position-icon {
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        background: #edf4ff;
        border-radius: 11px;
        flex-shrink: 0;
    }

    .position-cell strong {
        display: block;
        color: #263b59;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .position-cell small {
        color: #9aa6b8;
        font-size: 10px;
    }

    .department-text, .deadline-text {
        color: #687991;
        font-size: 11px;
    }

    .applicant-count {
        display: inline-block;
        background: #f0f5ff;
        color: #4778c7;
        padding: 7px 9px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .result-counts {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .result-counts span {
        padding: 5px 7px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .result-accepted { background: #e8f7ef; color: #269968; }
    .result-rejected { background: #fff0f0; color: #d65e6d; }
    .result-process { background: #fff5e6; color: #c58a2e; }

    .status-badge {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-open {
        background: #e9f8f0;
        color: #269968;
    }

    .status-closed {
        background: #fff0f0;
        color: #d65e6d;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .edit-button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #4778c7;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        background: #edf4ff;
        padding: 9px 12px;
        border-radius: 9px;
        transition: .2s;
        white-space: nowrap;
    }

    .edit-button:hover {
        background: #4778c7;
        color: white;
        transform: translateY(-2px);
    }

    .detail-button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #168b72;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        background: #e9f8f3;
        padding: 9px 12px;
        border-radius: 9px;
        transition: .2s;
        white-space: nowrap;
    }

    .detail-button:hover {
        background: #168b72;
        color: white;
        transform: translateX(3px);
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px;
    }

    .empty-state span {
        display: block;
        font-size: 35px;
        margin-bottom: 12px;
    }

    .empty-state strong {
        display: block;
        color: var(--navy);
        font-size: 14px;
        margin-bottom: 7px;
    }

    .empty-state p {
        color: #91a0b4;
        font-size: 11px;
    }

    .pagination-wrapper {
        padding-top: 20px;
    }

    @media (max-width: 1100px) {
        .job-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .job-header {
            padding: 23px 20px;
        }

        .job-header h1 {
            font-size: 21px;
        }

        .header-decoration {
            width: 65px;
            height: 65px;
            font-size: 30px;
            margin-right: 0;
        }

        .job-stats {
            gap: 10px;
        }

        .stat-card {
            padding: 14px;
        }

        .stat-number {
            font-size: 26px;
        }

        .stat-label {
            font-size: 10px;
        }

        .stat-note {
            font-size: 9px;
        }

        .selection-summary {
            align-items: flex-start;
            flex-direction: column;
        }

        .summary-items {
            width: 100%;
            justify-content: space-between;
            gap: 10px;
        }

        .job-list-card {
            padding: 17px 13px;
        }

        .list-heading {
            align-items: flex-start;
        }

        .heading-actions {
            align-items: flex-end;
            flex-direction: column;
        }

        .filter-form {
            flex-direction: column;
        }

        .search-box, .status-filter {
            width: 100%;
            min-height: 42px;
        }

        .action-buttons {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush
