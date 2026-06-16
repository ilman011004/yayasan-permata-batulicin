<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /* ================= LOGIN ================= */

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            // Admin selalu ke dashboard
            if (Auth::user()->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            // ✅ User biasa: redirect ke halaman yang dituju sebelum login
            // Jika tidak ada (langsung buka /login), fallback ke '/'
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah'
        ]);
    }

    /* ================= REGISTER (USER ONLY) ================= */

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user'
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login');
    }

    /* ================= LOGOUT ================= */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}