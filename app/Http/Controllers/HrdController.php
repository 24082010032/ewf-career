<?php

namespace App\Http\Controllers;

use App\Models\DokumenLamaran;
use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HrdController extends Controller
{
    // =====================================================
    // DASBOR HRD
    // =====================================================

    public function dasbor()
    {
        $perStatus = Lamaran::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('dasbor.hrd', [
            'total'     => Lamaran::count(),
            'kerja'     => Lamaran::whereHas('lowongan', fn ($q) => $q->where('kategori', 'karier'))->count(),
            'magang'    => Lamaran::whereHas('lowongan', fn ($q) => $q->where('kategori', 'magang'))->count(),
            'perlu'     => Lamaran::whereIn('status', ['menunggu', 'ditinjau'])->count(),
            'perStatus' => $perStatus,
            'terbaru'   => Lamaran::with(['user', 'lowongan'])->latest()->take(8)->get(),
            'lowongan'  => Lowongan::withCount('lamaran')->aktif()->orderBy('batas_lamaran')->get(),
        ]);
    }

    // =====================================================
    // DATA PELAMAR
    // =====================================================

    public function dataPelamar(Request $request)
    {
        $query = Lamaran::with([
            'user.profil',
            'lowongan',
            'cabangPilihan',
        ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('no_registrasi', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($user) use ($cari) {
                        $user->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('lowongan', function ($lowongan) use ($cari) {
                        $lowongan->where('judul', 'like', "%{$cari}%");
                    });
            });
        }

        if (
            $request->filled('kategori') &&
            in_array($request->kategori, ['karier', 'magang'])
        ) {
            $query->whereHas('lowongan', function ($q) use ($request) {
                $q->where('kategori', $request->kategori);
            });
        }

        if (
            $request->filled('status') &&
            array_key_exists($request->status, Lamaran::STATUS)
        ) {
            $query->where('status', $request->status);
        }

        $pelamar = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dasbor.hrd.pelamar.index', [
            'pelamar' => $pelamar,
            'statusList' => Lamaran::STATUS,
            'cari' => $request->cari,
            'kategori' => $request->kategori,
            'status' => $request->status,
        ]);
    }

    // =====================================================
    // DETAIL PELAMAR
    // =====================================================

    public function detailPelamar($id)
    {
        $lamaran = Lamaran::with([
            'user.profil',
            'lowongan',
            'cabangPilihan',
            'dokumen',
            'wawancara',
        ])->findOrFail($id);

        return view('dasbor.hrd.pelamar.detail', [
            'lamaran' => $lamaran,
            'statusList' => Lamaran::STATUS,
            'keteranganList' => Lamaran::KETERANGAN,
        ]);
    }

    // =====================================================
    // SIMPAN EVALUASI HRD
    // =====================================================

    public function simpanEvaluasi(Request $request, $id)
    {
        $request->validate([
            'skor_evaluasi' => 'nullable|integer|min:0|max:100',
            'catatan_hrd' => 'nullable|string',
            'status' => 'required|in:' . implode(',', array_keys(Lamaran::STATUS)),
        ], [
            'skor_evaluasi.integer' => 'Skor harus berupa angka.',
            'skor_evaluasi.min' => 'Skor minimal adalah 0.',
            'skor_evaluasi.max' => 'Skor maksimal adalah 100.',
            'status.required' => 'Status lamaran wajib dipilih.',
            'status.in' => 'Status lamaran tidak valid.',
        ]);

        $lamaran = Lamaran::findOrFail($id);

        $lamaran->update([
            'skor_evaluasi' => $request->skor_evaluasi,
            'catatan_hrd' => $request->catatan_hrd,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('hrd.pelamar.detail', $lamaran->id)
            ->with('success', 'Evaluasi pelamar berhasil disimpan.');
    }

    // =====================================================
    // DAFTAR DOKUMEN PELAMAR
    // =====================================================

    public function dataDokumen(Request $request)
    {
        // Satu baris per lamaran, semua dokumennya digabung.
        $query = Lamaran::with(['user', 'lowongan', 'dokumen'])->whereHas('dokumen');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('no_registrasi', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($user) use ($cari) {
                        $user->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('lowongan', function ($lowongan) use ($cari) {
                        $lowongan->where('judul', 'like', "%{$cari}%");
                    });
            });
        }

        $jenisList = [
            'cv' => 'CV',
            'surat_lamaran' => 'Surat Lamaran',
            'ijazah_transkrip' => 'Ijazah / Transkrip',
            'sertifikat' => 'Sertifikat',
        ];

        $kategori = $request->kategori;

        if (in_array($kategori, ['karier', 'magang'], true)) {
            $query->whereHas('lowongan', fn ($q) => $q->where('kategori', $kategori));
        }

        $lamaran = $query->latest()->paginate(10)->withQueryString();

        return view('dasbor.hrd.dokumen.index', [
            'lamaran' => $lamaran,
            'jenisList' => $jenisList,
            'cari' => $request->cari,
            'kategori' => $kategori,
        ]);
    }

    // =====================================================
    // LIHAT DOKUMEN PELAMAR
    // =====================================================

    public function lihatDokumen($id)
    {
        $dokumen = DokumenLamaran::findOrFail($id);

        // Pastikan dokumen tersedia.
        if (!Storage::disk('local')->exists($dokumen->path_file)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        $path = Storage::disk('local')->path($dokumen->path_file);

        // Tampilkan dokumen di browser.
        return response()->file($path);
    }

    // =====================================================
    // MONITORING LOWONGAN KERJA
    // =====================================================

    public function lowonganKerja(Request $request)
    {
        $query = Lowongan::with('cabang')
            ->withCount('lamaran')
            ->where('kategori', 'karier');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('departemen', 'like', "%{$cari}%");
            });
        }

        if (
            $request->filled('status') &&
            in_array($request->status, ['buka', 'tutup'])
        ) {
            $query->where('status', $request->status);
        }

        $lowongan = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('dasbor.hrd.pelamar.lowongan.index', [
            'lowongan' => $lowongan,
            'cari' => $request->cari,
            'status' => $request->status,
        ]);
    }

    // =====================================================
    // MONITORING PROGRAM MAGANG
    // =====================================================

    public function programMagang(Request $request)
    {
        $query = Lowongan::with('cabang')
            ->withCount('lamaran')
            ->where('kategori', 'magang');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('departemen', 'like', "%{$cari}%");
            });
        }

        if (
            $request->filled('status') &&
            in_array($request->status, ['buka', 'tutup'])
        ) {
            $query->where('status', $request->status);
        }

        $magang = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('dasbor.hrd.pelamar.magang.index', [
            'magang' => $magang,
            'cari' => $request->cari,
            'status' => $request->status,
        ]);
    }
}
