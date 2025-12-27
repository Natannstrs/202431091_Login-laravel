<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Proses Autentikasi
        if (Auth::attempt($credentials)) {
            // KEAMANAN DASAR: Regenerasi session ID sesuai ketentuan tugas
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->withErrors(['loginError' => 'Username atau password salah!']);
    }

    public function dashboard() {
        return view('dashboard');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}