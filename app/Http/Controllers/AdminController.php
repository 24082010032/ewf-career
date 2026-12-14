<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    // =====================================================
    // DASHBOARD ADMIN
    // =====================================================

    public function dasbor()
    {
        $perRole = User::selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('dasbor.admin', [
            'totalAkun' => User::count(),
            'perRole' => $perRole,
            'lowongan' => Lowongan::aktif()->count(),
            'pendaftaran' => Lamaran::count(),
            'akunTerbaru' => User::latest()->take(8)->get(),
        ]);
    }

    // =====================================================
    // KELOLA AKUN
    // =====================================================

    public function kelolaAkun(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($request->role, ['admin', 'hrd', 'pelamar'])) {
            $query->where('role', $request->role);
        }

        $akun = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dasbor.admin.akun', [
            'akun' => $akun,
            'totalAkun' => User::count(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'totalHrd' => User::where('role', 'hrd')->count(),
            'totalPelamar' => User::where('role', 'pelamar')->count(),
            'search' => $request->search,
            'roleAktif' => $request->role,
        ]);
    }

    public function editAkun(User $user)
    {
        return view('dasbor.admin.akun.edit', [
            'akun' => $user,
        ]);
    }

    public function updateAkun(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'hrd', 'pelamar'])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()
                ->withInput()
                ->with('error', 'Role akun yang sedang digunakan tidak dapat diubah.');
        }

        if ($user->role === 'admin' && $validated['role'] !== 'admin') {
            $jumlahAdmin = User::where('role', 'admin')->count();

            if ($jumlahAdmin <= 1) {
                return back()
                    ->withInput()
                    ->with('error', 'Admin terakhir tidak dapat diubah rolenya.');
            }
        }

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email']);
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    public function ubahStatusAkun(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat menonaktifkan akun sendiri.'
            );
        }

        if ($user->role === 'admin' && $user->is_active) {
            $adminAktif = User::where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($adminAktif <= 1) {
                return back()->with(
                    'error',
                    'Admin aktif terakhir tidak dapat dinonaktifkan.'
                );
            }
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Status akun berhasil diperbarui.');
    }

    public function hapusAkun(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat menghapus akun sendiri.'
            );
        }

        if (
            $user->role === 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()->with(
                'error',
                'Admin terakhir tidak dapat dihapus.'
            );
        }

        if (
            $user->lamaran()->exists() ||
            $user->notifikasi()->exists() ||
            $user->profil()->exists()
        ) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena masih memiliki data terkait. Nonaktifkan akun sebagai alternatif.'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun berhasil dihapus.');
    }

    // =====================================================
    // KELOLA HRD
    // =====================================================

    public function kelolaHrd(Request $request)
    {
        $query = User::where('role', 'hrd');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('dasbor.admin.hrd.index', [
            'hrd' => $query->latest()->paginate(10)->withQueryString(),
            'totalHrd' => User::where('role', 'hrd')->count(),
            'hrdAktif' => User::where('role', 'hrd')->where('is_active', true)->count(),
            'hrdNonaktif' => User::where('role', 'hrd')->where('is_active', false)->count(),
            'search' => $request->search,
        ]);
    }

    public function tambahHrd()
    {
        return view('dasbor.admin.hrd.create');
    }

    public function simpanHrd(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'role' => 'hrd',
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.hrd')
            ->with('success', 'Akun HRD berhasil ditambahkan.');
    }

    public function editHrd(User $user)
    {
        abort_unless($user->role === 'hrd', 404);

        return view('dasbor.admin.hrd.edit', [
            'hrd' => $user,
        ]);
    }

    public function updateHrd(Request $request, User $user)
    {
        abort_unless($user->role === 'hrd', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email']);

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.hrd')
            ->with('success', 'Data HRD berhasil diperbarui.');
    }

    public function ubahStatusHrd(User $user)
    {
        abort_unless($user->role === 'hrd', 404);

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()
            ->route('admin.hrd')
            ->with('success', 'Status akun HRD berhasil diperbarui.');
    }

    public function hapusHrd(User $user)
    {
        abort_unless($user->role === 'hrd', 404);

        $memilikiLamaran = DB::table('lamaran')
            ->where('user_id', $user->id)
            ->exists();

        $memilikiNotifikasi = DB::table('notifikasi')
            ->where('user_id', $user->id)
            ->exists();

        $memilikiProfil = DB::table('profil_pelamar')
            ->where('user_id', $user->id)
            ->exists();

        if ($memilikiLamaran || $memilikiNotifikasi || $memilikiProfil) {
            return redirect()
                ->route('admin.hrd')
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki data terkait. Nonaktifkan akun sebagai alternatif.');
        }

        $user->delete();

        return redirect()
            ->route('admin.hrd')
            ->with('success', 'Akun HRD berhasil dihapus.');
    }

    // =====================================================
    // MONITORING PEKERJAAN
    // =====================================================

    public function monitoringPekerjaan(Request $request)
    {
        $query = Lowongan::where('kategori', 'karier')
            ->withCount([
                'lamaran',
                'lamaran as pelamar_dalam_proses_count' => function ($q) {
                    $q->whereIn('status', [
                        'menunggu',
                        'ditinjau',
                        'lolos_administrasi',
                        'tahap_seleksi',
                    ]);
                },
                'lamaran as pelamar_diterima_count' => function ($q) {
                    $q->where('status', 'diterima');
                },
                'lamaran as pelamar_ditolak_count' => function ($q) {
                    $q->where('status', 'tidak_lolos');
                },
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode_ref', 'like', "%{$search}%")
                    ->orWhere('departemen', 'like', "%{$search}%");
            });
        }

        if (in_array($request->status, ['buka', 'tutup'])) {
            $query->where('status', $request->status);
        }

        $pekerjaan = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPekerjaan = Lowongan::where('kategori', 'karier')->count();

        $pekerjaanBuka = Lowongan::where('kategori', 'karier')
            ->where('status', 'buka')
            ->count();

        $pekerjaanTutup = Lowongan::where('kategori', 'karier')
            ->where('status', 'tutup')
            ->count();

        $totalPelamar = Lamaran::whereHas('lowongan', function ($q) {
            $q->where('kategori', 'karier');
        })->count();

        $pelamarDiterima = Lamaran::where('status', 'diterima')
            ->whereHas('lowongan', function ($q) {
                $q->where('kategori', 'karier');
            })->count();

        $pelamarDitolak = Lamaran::where('status', 'tidak_lolos')
            ->whereHas('lowongan', function ($q) {
                $q->where('kategori', 'karier');
            })->count();

        return view('dasbor.admin.pekerjaan.index', [
            'pekerjaan' => $pekerjaan,
            'totalPekerjaan' => $totalPekerjaan,
            'pekerjaanBuka' => $pekerjaanBuka,
            'pekerjaanTutup' => $pekerjaanTutup,
            'totalPelamar' => $totalPelamar,
            'pelamarDiterima' => $pelamarDiterima,
            'pelamarDitolak' => $pelamarDitolak,
            'search' => $request->search,
            'statusAktif' => $request->status,
        ]);
    }

    // =====================================================
    // TAMBAH PEKERJAAN
    // =====================================================

    public function tambahPekerjaan()
    {
        return view('dasbor.admin.pekerjaan.create');
    }

    public function simpanPekerjaan(Request $request)
    {
        $validated = $request->validate([
            'kode_ref' => ['required', 'string', 'max:30', 'unique:lowongan,kode_ref'],
            'judul' => ['required', 'string', 'max:150'],
            'departemen' => ['nullable', 'string', 'max:100'],
            'tipe' => ['required', Rule::in(['Full Time', 'Magang', 'Kontrak'])],
            'deskripsi' => ['nullable', 'string'],
            'tanggung_jawab' => ['nullable', 'string'],
            'kualifikasi' => ['nullable', 'string'],
            'benefit' => ['nullable', 'string'],
            'min_pengalaman' => ['nullable', 'string', 'max:50'],
            'batas_lamaran' => ['required', 'date'],
            'status' => ['required', Rule::in(['buka', 'tutup'])],
        ]);

        $validated['kategori'] = 'karier';

        Lowongan::create($validated);

        return redirect()
            ->route('admin.pekerjaan')
            ->with('success', 'Lowongan pekerjaan berhasil ditambahkan.');
    }

    // =====================================================
    // EDIT PEKERJAAN
    // =====================================================

    public function editPekerjaan($lowongan)
    {
        $pekerjaan = Lowongan::where('kategori', 'karier')
            ->findOrFail($lowongan);

        return view('dasbor.admin.pekerjaan.edit', [
            'pekerjaan' => $pekerjaan,
        ]);
    }

    public function updatePekerjaan(Request $request, $lowongan)
    {
        $pekerjaan = Lowongan::where('kategori', 'karier')
            ->findOrFail($lowongan);

        $validated = $request->validate([
            'kode_ref' => [
                'required',
                'string',
                'max:30',
                Rule::unique('lowongan', 'kode_ref')->ignore($pekerjaan->id),
            ],
            'judul' => ['required', 'string', 'max:150'],
            'departemen' => ['nullable', 'string', 'max:100'],
            'tipe' => ['required', Rule::in(['Full Time', 'Magang', 'Kontrak'])],
            'deskripsi' => ['nullable', 'string'],
            'tanggung_jawab' => ['nullable', 'string'],
            'kualifikasi' => ['nullable', 'string'],
            'benefit' => ['nullable', 'string'],
            'min_pengalaman' => ['nullable', 'string', 'max:50'],
            'batas_lamaran' => ['required', 'date'],
            'status' => ['required', Rule::in(['buka', 'tutup'])],
        ]);

        $pekerjaan->update($validated);

        return redirect()
            ->route('admin.pekerjaan')
            ->with('success', 'Data pekerjaan berhasil diperbarui.');
    }

    // =====================================================
    // UBAH STATUS PEKERJAAN
    // =====================================================

    public function ubahStatusPekerjaan($lowongan)
    {
        $pekerjaan = Lowongan::where('kategori', 'karier')
            ->findOrFail($lowongan);

        $pekerjaan->status = $pekerjaan->status === 'buka'
            ? 'tutup'
            : 'buka';

        $pekerjaan->save();

        return redirect()
            ->route('admin.pekerjaan')
            ->with('success', 'Status lowongan berhasil diubah menjadi ' . $pekerjaan->status . '.');
    }

    // =====================================================
    // HAPUS PEKERJAAN
    // =====================================================

    public function hapusPekerjaan($lowongan)
    {
        $pekerjaan = Lowongan::where('kategori', 'karier')
            ->findOrFail($lowongan);

        if ($pekerjaan->lamaran()->exists()) {
            return redirect()
                ->route('admin.pekerjaan')
                ->with('error', 'Lowongan tidak dapat dihapus karena sudah memiliki pelamar. Silakan tutup lowongan sebagai alternatif.');
        }

        $pekerjaan->delete();

        return redirect()
            ->route('admin.pekerjaan')
            ->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }

    // =====================================================
    // DETAIL PEKERJAAN
    // =====================================================

    public function detailPekerjaan($lowongan)
    {
        $pekerjaan = Lowongan::where('kategori', 'karier')
            ->with(['lamaran.user'])
            ->withCount([
                'lamaran',
                'lamaran as pelamar_dalam_proses_count' => function ($q) {
                    $q->whereIn('status', [
                        'menunggu',
                        'ditinjau',
                        'lolos_administrasi',
                        'tahap_seleksi',
                    ]);
                },
                'lamaran as pelamar_diterima_count' => function ($q) {
                    $q->where('status', 'diterima');
                },
                'lamaran as pelamar_ditolak_count' => function ($q) {
                    $q->where('status', 'tidak_lolos');
                },
            ])
            ->findOrFail($lowongan);

        return view('dasbor.admin.pekerjaan.detail', [
            'pekerjaan' => $pekerjaan,
        ]);
    }

    // =====================================================
    // PROGRAM MAGANG
    // =====================================================

    public function monitoringMagang(Request $request)
    {
        $query = Lowongan::where('kategori', 'magang')
            ->withCount([
                'lamaran',
                'lamaran as pelamar_dalam_proses_count' => function ($q) {
                    $q->whereIn('status', [
                        'menunggu',
                        'ditinjau',
                        'lolos_administrasi',
                        'tahap_seleksi',
                    ]);
                },
                'lamaran as pelamar_diterima_count' => function ($q) {
                    $q->where('status', 'diterima');
                },
                'lamaran as pelamar_ditolak_count' => function ($q) {
                    $q->where('status', 'tidak_lolos');
                },
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode_ref', 'like', "%{$search}%")
                    ->orWhere('departemen', 'like', "%{$search}%");
            });
        }

        if (in_array($request->status, ['buka', 'tutup'])) {
            $query->where('status', $request->status);
        }

        $magang = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dasbor.admin.magang.index', [
            'magang' => $magang,
            'totalMagang' => Lowongan::where('kategori', 'magang')->count(),
            'magangBuka' => Lowongan::where('kategori', 'magang')
                ->where('status', 'buka')->count(),
            'magangTutup' => Lowongan::where('kategori', 'magang')
                ->where('status', 'tutup')->count(),
            'totalPelamar' => Lamaran::whereHas('lowongan', function ($q) {
                $q->where('kategori', 'magang');
            })->count(),
            'search' => $request->search,
            'statusAktif' => $request->status,
        ]);
    }

    public function tambahMagang()
    {
        return view('dasbor.admin.magang.create');
    }

    public function simpanMagang(Request $request)
    {
        $validated = $request->validate([
            'kode_ref' => ['required', 'string', 'max:30', 'unique:lowongan,kode_ref'],
            'judul' => ['required', 'string', 'max:150'],
            'departemen' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'tanggung_jawab' => ['nullable', 'string'],
            'kualifikasi' => ['nullable', 'string'],
            'benefit' => ['nullable', 'string'],
            'batas_lamaran' => ['required', 'date'],
            'status' => ['required', Rule::in(['buka', 'tutup'])],
        ]);

        $validated['kategori'] = 'magang';
        $validated['tipe'] = 'Magang';

        Lowongan::create($validated);

        return redirect()
            ->route('admin.magang')
            ->with('success', 'Program magang berhasil ditambahkan.');
    }

    public function editMagang($lowongan)
    {
        $magang = Lowongan::where('kategori', 'magang')
            ->findOrFail($lowongan);

        return view('dasbor.admin.magang.edit', [
            'magang' => $magang,
        ]);
    }

    public function updateMagang(Request $request, $lowongan)
    {
        $magang = Lowongan::where('kategori', 'magang')
            ->findOrFail($lowongan);

        $validated = $request->validate([
            'kode_ref' => [
                'required',
                'string',
                'max:30',
                Rule::unique('lowongan', 'kode_ref')->ignore($magang->id),
            ],
            'judul' => ['required', 'string', 'max:150'],
            'departemen' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'tanggung_jawab' => ['nullable', 'string'],
            'kualifikasi' => ['nullable', 'string'],
            'benefit' => ['nullable', 'string'],
            'batas_lamaran' => ['required', 'date'],
            'status' => ['required', Rule::in(['buka', 'tutup'])],
        ]);

        $magang->update($validated);

        return redirect()
            ->route('admin.magang')
            ->with('success', 'Program magang berhasil diperbarui.');
    }

    public function ubahStatusMagang($lowongan)
    {
        $magang = Lowongan::where('kategori', 'magang')
            ->findOrFail($lowongan);

        $magang->status = $magang->status === 'buka'
            ? 'tutup'
            : 'buka';

        $magang->save();

        return redirect()
            ->route('admin.magang')
            ->with('success', 'Status program magang berhasil diubah.');
    }

    public function hapusMagang($lowongan)
    {
        $magang = Lowongan::where('kategori', 'magang')
            ->findOrFail($lowongan);

        if ($magang->lamaran()->exists()) {
            return redirect()
                ->route('admin.magang')
                ->with('error', 'Program tidak dapat dihapus karena sudah memiliki pendaftar. Silakan tutup program sebagai alternatif.');
        }

        $magang->delete();

        return redirect()
            ->route('admin.magang')
            ->with('success', 'Program magang berhasil dihapus.');
    }

    // =====================================================
    // MONITORING PELAMAR
    // =====================================================

    public function monitoringPelamar(Request $request)
    {
        $query = Lamaran::with([
            'user',
            'lowongan',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('no_registrasi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('lowongan', function ($lowongan) use ($search) {
                        $lowongan->where('judul', 'like', "%{$search}%")
                            ->orWhere('kode_ref', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($request->kategori, ['karier', 'magang'])) {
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

        $pelamar = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dasbor.admin.pelamar.index', [
            'pelamar' => $pelamar,
            'totalPelamar' => Lamaran::count(),
            'totalMenunggu' => Lamaran::where('status', 'menunggu')->count(),
            'totalDiproses' => Lamaran::whereIn('status', [
                'ditinjau',
                'lolos_administrasi',
                'tahap_seleksi',
            ])->count(),
            'totalDiterima' => Lamaran::where('status', 'diterima')->count(),
            'totalDitolak' => Lamaran::where('status', 'tidak_lolos')->count(),
            'search' => $request->search,
            'kategoriAktif' => $request->kategori,
            'statusAktif' => $request->status,
            'daftarStatus' => Lamaran::STATUS,
        ]);
    }

    // =====================================================
    // LAPORAN TAHUNAN
    // =====================================================

    public function laporan(Request $request)
    {
        $tahunSekarang = (int) date('Y');
        $tahun = (int) $request->input('tahun', $tahunSekarang);

        if ($tahun < 2000 || $tahun > $tahunSekarang) {
            $tahun = $tahunSekarang;
        }

        $queryLamaran = Lamaran::whereYear('created_at', $tahun);

        $totalPelamar = (clone $queryLamaran)->count();

        $totalMenunggu = (clone $queryLamaran)
            ->where('status', 'menunggu')->count();

        $totalDiproses = (clone $queryLamaran)
            ->whereIn('status', [
                'ditinjau',
                'lolos_administrasi',
                'tahap_seleksi',
            ])->count();

        $totalDiterima = (clone $queryLamaran)
            ->where('status', 'diterima')->count();

        $totalDitolak = (clone $queryLamaran)
            ->where('status', 'tidak_lolos')->count();

        $pelamarKarier = (clone $queryLamaran)
            ->whereHas('lowongan', function ($q) {
                $q->where('kategori', 'karier');
            })->count();

        $pelamarMagang = (clone $queryLamaran)
            ->whereHas('lowongan', function ($q) {
                $q->where('kategori', 'magang');
            })->count();

        $dataBulanan = (clone $queryLamaran)
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'bulan');

        $grafikBulanan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $grafikBulanan[] = (int) ($dataBulanan[$bulan] ?? 0);
        }

        $totalPekerjaan = Lowongan::where('kategori', 'karier')
            ->whereYear('created_at', $tahun)->count();

        $totalMagang = Lowongan::where('kategori', 'magang')
            ->whereYear('created_at', $tahun)->count();

        $daftarTahun = Lamaran::selectRaw('YEAR(created_at) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($item) => (int) $item)
            ->push($tahunSekarang)
            ->unique()
            ->sortDesc()
            ->values();

        return view('dasbor.admin.laporan', compact(
            'tahun',
            'tahunSekarang',
            'daftarTahun',
            'totalPelamar',
            'totalMenunggu',
            'totalDiproses',
            'totalDiterima',
            'totalDitolak',
            'pelamarKarier',
            'pelamarMagang',
            'grafikBulanan',
            'totalPekerjaan',
            'totalMagang'
        ));
    }

    // =====================================================
    // EXPORT LAPORAN TAHUNAN
    // =====================================================

    public function exportLaporan(Request $request)
    {
        $tahunSekarang = (int) date('Y');
        $tahun = (int) $request->input('tahun', $tahunSekarang);

        if ($tahun < 2000 || $tahun > $tahunSekarang) {
            $tahun = $tahunSekarang;
        }

        $data = Lamaran::with(['user', 'lowongan'])
            ->whereYear('created_at', $tahun)
            ->orderBy('created_at')
            ->get();

        $namaFile = 'laporan-rekrutmen-' . $tahun . '.csv';

        return response()->streamDownload(function () use ($data, $tahun) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['LAPORAN TAHUNAN EWF CAREER']);
            fputcsv($file, ['Tahun', $tahun]);
            fputcsv($file, []);

            fputcsv($file, [
                'No',
                'Nomor Registrasi',
                'Nama Pelamar',
                'Email',
                'Posisi',
                'Kategori',
                'Tanggal Pendaftaran',
                'Status Seleksi',
            ]);

            foreach ($data as $index => $item) {
                $status = Lamaran::STATUS[$item->status] ?? $item->status;

                fputcsv($file, [
                    $index + 1,
                    $item->no_registrasi,
                    $item->user->name ?? '-',
                    $item->user->email ?? '-',
                    $item->lowongan->judul ?? '-',
                    ($item->lowongan->kategori ?? '') === 'magang'
                        ? 'Magang'
                        : 'Pekerjaan',
                    $item->created_at
                        ? $item->created_at->format('d-m-Y')
                        : '-',
                    $status,
                ]);
            }

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
