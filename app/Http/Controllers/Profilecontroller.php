<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;

class ProfileController extends Controller
{
    public function showProfile()
    {
        $user = Auth::user();
        return view('admin.content.Profil.index', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('admin.content.Profil.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login untuk update profil.'
            ], 401);
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id . ',id',
            'name' => 'required|string|max:255',
            'nama_lengkap' => 'nullable|string|max:255',
            'no_tlp' => 'nullable|string|max:20',
            'provinsi' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'desa' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'alamat' => 'nullable|string',
        ]);

        $user->update($validated);

        // PERBAIKAN: Return JSON response untuk AJAX
        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui!'
        ]);
    }

    public function updatePhoto(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $filename = "profiles/{$user->id}.jpg";
        $storage = Storage::disk('public');

        // 1. Cek perintah HAPUS FOTO menggunakan penanda 'action' dari Frontend
        if ($request->input('action') === 'delete_photo') {
            if ($storage->exists($filename)) {
                $storage->delete($filename); // Hapus file dari storage
            }

            // Tambahkan cache-buster (?v=...) ke URL default
            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil dihapus!',
                'photo_url' => Vite::asset('resources/img/download.jpeg') . '?v=' . time(),
            ]);
        }

        // 2. Kalau user upload foto baru
        if ($request->hasFile('photo')) {
            $request->validate([
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Hapus file lama (kalau ada)
            if ($storage->exists($filename)) {
                $storage->delete($filename);
            }

            // Simpan foto baru
            $request->file('photo')->storeAs('profiles', $user->id . '.jpg', 'public');

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil diperbarui!',
                'photo_url' => asset('storage/' . $filename) . '?v=' . time(),
            ]);
        }

        // Fallback jika tidak ada perubahan foto yang terdeteksi
        return response()->json(['success' => false, 'message' => 'Tidak ada perubahan foto yang terdeteksi.']);
    }
}
