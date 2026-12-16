<?php

namespace App\Http\Controllers;

use App\Models\DokumenLamaran;
use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class PengajuanLamaranController extends Controller
{
    public function create(int $id)
    {
        $lowongan = Lowongan::aktif()->findOrFail($id);
        $user = auth()->user();

        $sudahMelamar = Lamaran::where('user_id', $user->id)
            ->where('lowongan_id', $lowongan->id)
            ->exists();

        if ($sudahMelamar) {
            return redirect()
                ->route('pelamar.lamaran')
                ->with('error', 'Kamu sudah pernah melamar lowongan ini.');
        }

        $profil = $user->profil;

        return view('lamaran.form', compact('lowongan', 'profil'));
    }

    public function store(Request $request, int $id)
    {
        $lowongan = Lowongan::aktif()->findOrFail($id);
        $user = auth()->user();

        $sudahMelamar = Lamaran::where('user_id', $user->id)
            ->where('lowongan_id', $lowongan->id)
            ->exists();

        if ($sudahMelamar) {
            return redirect()
                ->route('pelamar.lamaran')
                ->with('error', 'Kamu sudah pernah melamar lowongan ini.');
        }

        // Data lamaran wajib lengkap.
        $validated = $request->validate([
            // Data pribadi
            'nik' => 'required|digits:16',
            'tempat_lahir' => 'required|string|max:80',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'status_pernikahan' => [
                Rule::requiredIf($lowongan->kategori !== 'magang'), 'nullable',
                Rule::in(['Belum Menikah', 'Menikah', 'Lainnya']),
            ],
            'alamat_domisili' => 'required|string|max:1000',
            'no_whatsapp' => 'required|string|max:20',

            // Pendidikan
            'jenjang' => [
                'required',
                Rule::in(['SMA/SMK', 'D3', 'S1', 'S2']),
            ],
            'institusi' => 'required|string|max:150',
            'jurusan' => 'required|string|max:100',
            'ipk' => 'nullable|numeric|min:0|max:4',
            'tahun_lulus' => 'required|integer|min:1950|max:' . (date('Y') + 5),
            'pengalaman_organisasi' => 'nullable|string|max:255',

            // Khusus magang / kerja
            'semester' => [Rule::requiredIf($lowongan->kategori === 'magang'), 'nullable', 'string', 'max:20'],
            'durasi_magang' => [Rule::requiredIf($lowongan->kategori === 'magang'), 'nullable', 'string', 'max:20'],
            'gaji_harapan' => 'nullable|string|max:40',

            // Informasi lamaran
            'kesiapan_mulai' => [
                'required',
                Rule::in(['Segera', '1 Bulan', 'Awal Bulan Depan']),
            ],
            'sumber_informasi' => 'nullable|string|max:60',

            // Dokumen wajib (kecuali sertifikat), semua format file, maksimal 5 MB.
            'cv' => 'required|file|max:5120',
            'surat_lamaran' => 'required|file|max:5120',
            'ijazah_transkrip' => [Rule::requiredIf($lowongan->kategori !== 'magang'), 'nullable', 'file', 'max:5120'],
            'sertifikat' => 'nullable|file|max:5120',
            'proposal' => [Rule::requiredIf($lowongan->kategori === 'magang'), 'nullable', 'file', 'max:5120'],
        ], [
            'required' => ':attribute wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            '*.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $fileTersimpan = [];

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $user,
                $lowongan,
                &$fileTersimpan
            ) {
                // Simpan atau perbarui profil pelamar.
                $user->profil()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nik' => $validated['nik'] ?? null,
                        'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                        'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                        'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                        'status_pernikahan' => $validated['status_pernikahan'] ?? 'Belum Menikah',
                        'alamat_domisili' => $validated['alamat_domisili'] ?? null,
                        'no_whatsapp' => $validated['no_whatsapp'] ?? null,
                        'jenjang' => $validated['jenjang'] ?? null,
                        'institusi' => $validated['institusi'] ?? null,
                        'jurusan' => $validated['jurusan'] ?? null,
                        'ipk' => $validated['ipk'] ?? null,
                        'tahun_lulus' => $validated['tahun_lulus'] ?? null,
                        'pengalaman_organisasi' => $validated['pengalaman_organisasi'] ?? null,
                    ]
                );

                // Buat data lamaran tanpa pilihan cabang.
                $lamaran = Lamaran::create([
                    'no_registrasi' => 'EWF-' .
                        now()->format('Ymd') . '-' .
                        Str::upper(Str::random(8)),
                    'user_id' => $user->id,
                    'lowongan_id' => $lowongan->id,
                    'cabang_pilihan_id' => null,
                    'kesiapan_mulai' => $validated['kesiapan_mulai'] ?? 'Segera',
                    'sumber_informasi' => $validated['sumber_informasi'] ?? null,
                    'status' => 'menunggu',
                    'semester' => $validated['semester'] ?? null,
                    'durasi_magang' => $validated['durasi_magang'] ?? null,
                    'gaji_harapan' => $validated['gaji_harapan'] ?? null,
                ]);

                // Simpan dokumen yang diunggah saja.
                $jenisDokumen = [
                    'cv' => 'cv',
                    'surat_lamaran' => 'surat_lamaran',
                    'ijazah_transkrip' => 'ijazah_transkrip',
                    'sertifikat' => 'sertifikat',
                    'proposal' => 'proposal',
                ];

                foreach ($jenisDokumen as $field => $jenis) {
                    if (!$request->hasFile($field)) {
                        continue;
                    }

                    $file = $request->file($field);

                    $path = $file->store(
                        'dokumen-lamaran/' . $user->id,
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException('Dokumen gagal disimpan.');
                    }

                    $fileTersimpan[] = $path;

                    DokumenLamaran::create([
                        'lamaran_id' => $lamaran->id,
                        'jenis' => $jenis,
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $path,
                        'ukuran_kb' => (int) ceil($file->getSize() / 1024),
                    ]);
                }
            });

            return redirect()
                ->route('pelamar.lamaran')
                ->with('success', 'Lamaran berhasil dikirim. Silakan pantau status pengajuanmu.');

        } catch (Throwable $e) {
            foreach ($fileTersimpan as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Lamaran gagal dikirim. Silakan periksa kembali data dan dokumenmu.');
        }
    }
}
