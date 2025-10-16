<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\user;
use Illuminate\Validation\ValidationException;


class Authcontroller extends Controller
{
    public function signup()
    {
        return view('admin.content.auth.signup');
    }

    public function signupSimpan(Request $request)
    {
        $request->validate([
            // 'id_admin' => 'required|unique:admins,id_admin',
            'name' => 'required|unique:users,name',
            // 'nama_lengkap' => 'required',
            'alamat' => 'nullable',
            'email' => 'required|email|unique:users,email',
            'no_tlp' => 'required|numeric',
            'password' => 'required|min:6',
        ]);

        User::create([
            // 'id_admin' => $request->id_admin,
            'name' => $request->name,
            // 'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat,
            'no_tlp' => $request->no_tlp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Nonuser'
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan masuk.');
    }

    public function login()
    {
        return view('admin.content.auth.login');
    }

    public function loginAksi(Request $request)
{
    $credentials = $request->validate([
        'name' => 'required',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect berdasarkan role
        if($user->role === 'Admin') {
            return redirect()->route('dashboard.admin');
        }
        elseif($user->role === 'Nonuser') {
            return redirect()->route('dashboard.nonuser');
        }

        // Default redirect jika role tidak dikenali
        return redirect()->route('dashboard.guest');
    }

    // Jika authentication gagal
    return back()->withErrors([
        'name' => 'Username atau password salah.',
    ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        return redirect('/');
    }
}
