<?php

namespace App\Support;

use App\Models\Lamaran;
use Carbon\CarbonInterface;

class StatusLamaran
{
    /** Urutan tahap: makin besar makin jauh. */
    private const URUTAN = [
        'menunggu'           => 0,
        'ditinjau'           => 1,
        'lolos_administrasi' => 2,
        'tahap_seleksi'      => 3,
        'diterima'           => 4,
    ];

    /** Judul lowongan dari sebuah lamaran. */
    public static function judul(Lamaran $lamaran): string
    {
        $l = $lamaran->lowongan;

        return $l?->judul ?? $l?->posisi ?? $l?->nama ?? 'Lowongan';
    }

    public static function label(?string $status): string
    {
        return match ($status) {
            'menunggu'           => 'Menunggu',
            'ditinjau'           => 'Ditinjau',
            'lolos_administrasi' => 'Lolos Administrasi',
            'tahap_seleksi'      => 'Dalam Seleksi',
            'diterima'           => 'Diterima',
            'ditolak'            => 'Ditolak',
            default              => ucwords(str_replace('_', ' ', (string) $status)),
        };
    }

    public static function warna(?string $status): string
    {
        return match ($status) {
            'diterima' => 'bg-emerald-50 text-emerald-800',
            'tidak_lolos' => 'bg-error-container text-error',
            'ditolak'  => 'bg-error-container text-error',
            default    => 'bg-surface-container text-secondary',
        };
    }

    /**
     * Tahap untuk garis waktu. Tiap tahap: [judul, keadaan, keterangan].
     * Keadaan: selesai | berjalan | belum | ditolak
     */
    public static function garisWaktu(?string $status, ?CarbonInterface $tanggalKirim): array
    {
        $tgl = $tanggalKirim ? $tanggalKirim->copy()->locale('id')->translatedFormat('j F Y') : '-';

        $tahap = [['Pendaftaran diterima', 'selesai', $tgl]];

        if (in_array($status, ['ditolak', 'tidak_lolos'], true)) {
            $tahap[] = ['Keputusan akhir', 'ditolak', 'Lamaran tidak dilanjutkan'];

            return $tahap;
        }

        $i = self::URUTAN[$status] ?? 0;

        $tahap[] = $i >= 2
            ? ['Seleksi administrasi', 'selesai', 'Selesai']
            : ['Seleksi administrasi', 'berjalan', $i === 0 ? 'Menunggu ditinjau' : 'Sedang berlangsung'];

        $tahap[] = match (true) {
            $i >= 4 => ['Tahap seleksi', 'selesai', 'Selesai'],
            $i >= 2 => ['Tahap seleksi', 'berjalan', 'Sedang berlangsung'],
            default => ['Tahap seleksi', 'belum', 'Belum dimulai'],
        };

        $tahap[] = $i >= 4
            ? ['Keputusan akhir', 'selesai', 'Selamat, kamu diterima']
            : ['Keputusan akhir', 'belum', 'Belum dimulai'];

        return $tahap;
    }
}
