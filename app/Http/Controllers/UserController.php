<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Proses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            $user = Auth::user();
            if ($user->role == User::ROLE_ADMIN) {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Proses Register (Hanya untuk Nasabah)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'no_telp' => 'required',
            'kategori_nasabah' => 'required', // 1: Individu, 2: Instansi
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_telp' => $request->no_telp,
            'kategori_nasabah' => $request->kategori_nasabah,
            'role' => User::ROLE_NASABAH, // Default saat daftar adalah Nasabah
        ]);

        Auth::login($user);

        return redirect('/login');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/dashboard');
    }

    public static function checkAuthStatus()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return [
                'isLoggedIn' => true,
                'user' => $user,
                'role' => $user->role,
                'name' => $user->name,
                'isAdmin' => $user->role == User::ROLE_ADMIN,
                'isNasabah' => $user->role == User::ROLE_NASABAH
            ];
        }

        return [
            'isLoggedIn' => false
        ];
    }
}
