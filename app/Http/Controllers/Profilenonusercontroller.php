<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;

class Profilenonusercontroller extends Controller
{
    public function showProfile()
    {
        $user = Auth::user();
        return view('nonuser.content.landingpage.profile', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('nonuser.content.landingpage.profile', compact('user'));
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
            'deskripsi_diri' => 'nullable|string|max:500',
            'pendidikan' => 'nullable|string',
            'organisasi' => 'nullable|string',
            'pengalaman_kerja' => 'nullable|string',
            'skill' => 'nullable|string',
            'instagram' => 'nullable|string|max:100',
            'twitter' => 'nullable|string|max:100',
            'website' => 'nullable|string|max:100',
            'linkedin' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'detailalamat' => 'nullable|string|max:100',
            'alamatlengkap' => 'nullable|string|max:100',
            'gender' => 'nullable|string|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'nullable|date',
            'password' => 'nullable|string|min:6',
            'minimal_gaji' => 'nullable|string|min:0',
            'maksimal_gaji' => 'nullable|string|min:0|gt:minimal_gaji',
        ]);

        $validated['minimal_gaji'] = $request->minimal_gaji ? str_replace('.', '', $request->minimal_gaji) : null;
        $validated['maksimal_gaji'] = $request->maksimal_gaji ? str_replace('.', '', $request->maksimal_gaji) : null;

        // Handle password update
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Handle photo actions
        $photoAction = $request->input('photo_action');
        $photoResponse = null;

        if ($photoAction === 'remove') {
            $photoResponse = $this->handleRemovePhoto($user);
        } elseif ($photoAction === 'upload' && $request->hasFile('photo')) {
            $photoResponse = $this->handleUploadPhoto($user, $request->file('photo'));
        }

        // Update user data
        $user->update($validated);

        $response = [
            'success' => true,
            'message' => 'Profil berhasil diperbarui!'
        ];

        // Add photo URL to response if photo was updated
        if ($photoResponse && isset($photoResponse['photo_url'])) {
            $response['photo_url'] = $photoResponse['photo_url'];
        }

        return response()->json($response);
    }


    private function handleRemovePhoto($user)
    {
        $filename = "profiles/{$user->id}.jpg";
        $storage = Storage::disk('public');

        if ($storage->exists($filename)) {
            $storage->delete($filename);
        }

        return [
            'success' => true,
            'photo_url' => Vite::asset('resources/img/download.jpeg') . '?v=' . time(),
        ];
    }

    public function updatePhoto(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $filename = "profiles/{$user->id}.jpg";
        $storage = Storage::disk('public');

        if ($request->input('action') === 'delete_photo') {
            if ($storage->exists($filename)) {
                $storage->delete($filename);
            }

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil dihapus!',
                'photo_url' => Vite::asset('resources/img/download.jpeg') . '?v=' . time(),
            ]);
        }

        if ($request->hasFile('photo')) {
            $request->validate([
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($storage->exists($filename)) {
                $storage->delete($filename);
            }

            $request->file('photo')->storeAs('profiles', $user->id . '.jpg', 'public');

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil diperbarui!',
                'photo_url' => asset('storage/' . $filename) . '?v=' . time(),
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Tidak ada perubahan foto yang terdeteksi.']);
    }

    private function handleUploadPhoto($user, $photoFile)
    {
        $filename = "profiles/{$user->id}.jpg";
        $storage = Storage::disk('public');

        // Validate photo
        $validated = validator(['photo' => $photoFile], [
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ])->validate();

        // Delete existing photo
        if ($storage->exists($filename)) {
            $storage->delete($filename);
        }

        // Store new photo
        $photoFile->storeAs('profiles', $user->id . '.jpg', 'public');

        return [
            'success' => true,
            'photo_url' => asset('storage/' . $filename) . '?v=' . time(),
        ];
    }

    public function alamat()
    {
        $user = Auth::user();
        return view('nonuser.content.landingpage.alamat', compact('user'));
    }
    public function daftaralamat()
    {
        $user = Auth::user();
        return view('nonuser.content.landingpage.daftaralamat',compact('user'));
    }
    public function updatealamat(Request $request)
    {
        // Mengambil ID user yang sedang login
        $userId = Auth::id();

        // Mengambil model User menggunakan User::find()
        $user = User::find($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan.')->withInput();
        }

        // 1. Validasi data
        $validated = $request->validate([
            'provinsi' => 'required|string|max:100',
            'kabupaten' => 'required|string|max:100',
            'kecamatan' => 'required|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'alamat' => 'nullable|string|max:255', // Label Alamat
            'detailalamat' => 'nullable|string|max:255',
            'alamatlengkap' => 'required|string|max:255',
        ]);

        // 2. Update data user
        try {
            // Menggunakan instance model yang sudah diambil ulang
            $user->update([
                'provinsi' => $validated['provinsi'],
                'kabupaten' => $validated['kabupaten'],
                'kecamatan' => $validated['kecamatan'],
                // 'desa' => null, // Opsional: set desa ke null jika Anda menghapusnya
                'kode_pos' => $validated['kode_pos'],
                'alamat' => $validated['alamat'],
                'detailalamat' => $validated['detailalamat'],
                'alamatlengkap' => $validated['alamatlengkap'],
            ]);

            // 3. Redirect kembali dengan pesan sukses
            return redirect()->route('daftaralamat.nonuser')->with('success', 'Alamat berhasil diperbarui!');
        } catch (\Exception $e) {
            // Tangani error jika gagal menyimpan
            return redirect()->back()->with('error', 'Gagal memperbarui alamat: ' . $e->getMessage())->withInput();
        }
    }
}
