<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // --- REGISTER METHODS ---

    public function register()
    {
        return view('auth.register');
    }

    public function storeUser(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // 2. Buat User Baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. Otomatis Login setelah Registrasi
        Auth::login($user);

        // 4. Redirect ke Dashboard
        return redirect()->route('dashboard');
    }


    // --- LOGIN METHODS ---

    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        // 1. Validasi Kredensial
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Proses Otentikasi
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Berhasil Login, Redirect ke Dashboard
            return redirect()->intended('/dashboard');
        }

        // Gagal Login, Kembalikan ke Form dengan Error
        throw ValidationException::withMessages([
            'email' => trans('auth.failed'), // Menggunakan pesan error default Laravel
        ]);
    }

    // --- LOGOUT METHOD ---

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}