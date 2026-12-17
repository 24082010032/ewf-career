<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lamaran extends Model
{
    protected $table = 'lamaran';
    protected $guarded = [];

    /** Daftar status pendaftaran (berlaku untuk lamaran kerja maupun magang). */
    public const STATUS = [
        'menunggu'           => 'Menunggu',
        'ditinjau'           => 'Sedang Ditinjau',
        'lolos_administrasi' => 'Lolos Administrasi',
        'tidak_lolos'        => 'Tidak Lolos',
        'tahap_seleksi'      => 'Tahap Seleksi',
        'diterima'           => 'Diterima',
    ];

    public const KETERANGAN = [
        'menunggu'           => 'Pendaftaran baru masuk',
        'ditinjau'           => 'Dokumen sedang diperiksa HRD',
        'lolos_administrasi' => 'Lolos pemeriksaan dokumen',
        'tidak_lolos'        => 'Tidak memenuhi kriteria',
        'tahap_seleksi'      => 'Mengikuti tahapan seleksi berikutnya',
        'diterima'           => 'Dinyatakan diterima',
    ];

    /** HRD diberi tahu saat ada lamaran masuk. */
    protected static function booted(): void
    {
        static::created(function (self $lamaran) {
            foreach (User::where('role', 'hrd')->pluck('id') as $id) {
                Notifikasi::create(['user_id' => $id, 'judul' => 'Lamaran baru masuk', 'isi' => ($lamaran->user?->name ?? 'Pelamar') . ' melamar ' . ($lamaran->lowongan?->judul ?? 'lowongan') . '.']);
            }
        });
    }

    /** Rekomendasi otomatis; keputusan tetap dikonfirmasi HRD. */
    public function rekomendasi(): array
    {
        $kurang = [];
        $wajib = ['cv' => 'CV', 'surat_lamaran' => 'Surat lamaran']
            + ($this->lowongan?->kategori === 'magang' ? ['proposal' => 'Proposal magang'] : ['ijazah_transkrip' => 'Ijazah/transkrip']);
        foreach ($wajib as $jenis => $label) {
            if (! $this->dokumen->contains('jenis', $jenis)) $kurang[] = $label;
        }
        foreach (['nik' => 'NIK', 'no_whatsapp' => 'No. WhatsApp', 'jenjang' => 'Pendidikan'] as $kolom => $label) {
            if (blank($this->user?->profil?->$kolom)) $kurang[] = $label;
        }

        return ['status' => $kurang ? 'tidak_lolos' : 'lolos_administrasi', 'kurang' => $kurang];
    }

    public function kabari(string $judul, string $isi): void
    {
        Notifikasi::create(['user_id' => $this->user_id, 'judul' => $judul, 'isi' => $isi]);
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class);
    }

    public function cabangPilihan(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'cabang_pilihan_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenLamaran::class);
    }

    public function wawancara(): HasOne
    {
        return $this->hasOne(Wawancara::class)->latestOfMany();
    }
}
