<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use Illuminate\Http\Request;

class PelamarController extends Controller
{
    public function dasbor(Request $request)
    {
        $user = $request->user();

        $lamaran = Lamaran::with('lowongan.cabang')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $kerja  = $lamaran->filter(fn ($l) => $l->lowongan?->kategori === 'karier')->values();
        $magang = $lamaran->filter(fn ($l) => $l->lowongan?->kategori === 'magang')->values();

        // Kelengkapan profil
        $kolom = ['nik', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'status_pernikahan',
                  'alamat_domisili', 'no_whatsapp', 'jenjang', 'institusi', 'jurusan', 'ipk', 'tahun_lulus'];
        $profil = $user->profil;
        $terisi = 0;
        foreach ($kolom as $k) {
            if ($profil && filled($profil->{$k})) {
                $terisi++;
            }
        }
        $persen = (int) round($terisi / count($kolom) * 100);

        return view('dasbor.pelamar', [
            'kerja'    => $kerja,
            'magang'   => $magang,
            'persen'   => $persen,
            'diproses' => $lamaran->whereIn('status', ['menunggu', 'ditinjau', 'lolos_administrasi', 'tahap_seleksi'])->count(),
            'diterima' => $lamaran->where('status', 'diterima')->count(),
        ]);
    }

    /** Kartu "Status lamaran terbaru". */
    public function lamaranTerbaru(Request $request)
    {
        $semua = Lamaran::with('lowongan')->where('user_id', $request->user()->id)->latest()->get();
        $kategori = in_array($request->kategori, ['karier', 'magang'], true) ? $request->kategori : null;

        return view('dasbor.lamaran-terbaru', [
            'daftar' => $kategori ? $semua->filter(fn ($l) => $l->lowongan?->kategori === $kategori) : $semua,
            'kategori' => $kategori,
            'jumlah' => [
                '' => $semua->count(),
                'karier' => $semua->where('lowongan.kategori', 'karier')->count(),
                'magang' => $semua->where('lowongan.kategori', 'magang')->count(),
            ],
        ]);
    }

    /** Daftar semua lamaran milik pelamar. */
    public function lamaranSemua(Request $request)
    {
        $daftar = Lamaran::with('lowongan')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('dasbor.lamaran-semua', ['daftar' => $daftar]);
    }

    /** Garis waktu satu lamaran (hanya boleh milik sendiri). */
    public function lamaranDetail(Request $request, int $id)
    {
        $lamaran = Lamaran::with('lowongan')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view('dasbor.lamaran-detail', ['lamaran' => $lamaran]);
    }
}
