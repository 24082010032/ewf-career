<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoProfilController extends Controller
{
    /**
     * Simpan foto profil (hasil crop dari browser), lalu hapus foto lama.
     */
    public function simpan(Request $request): JsonResponse
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Pilih foto terlebih dahulu.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus JPG, PNG, atau WebP.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();
        $lama = $user->foto_profil;

        $user->foto_profil = $request->file('foto')->store('foto-profil', 'public');
        $user->save();

        if ($lama) {
            Storage::disk('public')->delete($lama);
        }

        return response()->json(['url' => $user->fotoUrl()]);
    }

    /**
     * Hapus foto profil, avatar kembali ke huruf depan nama.
     */
    public function hapus(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
            $user->foto_profil = null;
            $user->save();
        }

        return response()->json(['ok' => true]);
    }
}
