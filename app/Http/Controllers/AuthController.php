<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // GET: tampilkan form login
    public function showLoginForm()
    {
        // kalau sudah login, jangan bisa akses /login lagi
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('login'); // resources/views/login.blade.php
    }

    // POST: proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // cari user by username
        $user = User::where('username', $request->username)->first();

        // cek kalau user ada & password cocok
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user); // ✅ Laravel simpan status login ke session
            $request->session()->regenerate(); // regenerate session ID

            return redirect()->route('home');
        }

        // gagal login
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    // POST: logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
