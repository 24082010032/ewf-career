<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function dasbor()
    {
        $perRole = User::selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('dasbor.admin', [
            'totalAkun'   => User::count(),
            'perRole'     => $perRole,
            'lowongan'    => Lowongan::aktif()->count(),
            'pendaftaran' => Lamaran::count(),
            'akunTerbaru' => User::latest()->take(8)->get(),
        ]);
    }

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

    // Menampilkan daftar HRD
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

    // Menampilkan formulir tambah HRD
    public function tambahHrd()
    {
        return view('dasbor.admin.hrd.create');
    }

    // Menyimpan akun HRD baru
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

    // Menampilkan formulir edit HRD
    public function editHrd(User $user)
    {
        abort_unless($user->role === 'hrd', 404);

        return view('dasbor.admin.hrd.edit', [
            'hrd' => $user,
        ]);
    }

    // Memperbarui data HRD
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

    // Mengaktifkan atau menonaktifkan HRD
    public function ubahStatusHrd(User $user)
    {
        abort_unless($user->role === 'hrd', 404);

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()
            ->route('admin.hrd')
            ->with('success', 'Status akun HRD berhasil diperbarui.');
    }

    // Menghapus akun HRD jika tidak memiliki data terkait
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
}
