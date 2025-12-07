<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ... route lain ...

// Route::get('/dashboard', function () {
    // Pastikan user sudah login (opsional, jika menggunakan autentikasi)
    // return view('dashboard');

    // Jika Anda menggunakan Breeze/Jetstream, route ini mungkin sudah ada.
    // Jika tidak, tambahkan ini:
    // return view('dashboard');
// })->name('dashboard'); // Berikan nama pada route ini untuk kemudahan referensi.

// --- GUEST ROUTES (Akses sebelum Login) ---
Route::middleware('guest')->group(function () {
    // Register
    Route::get('register', [AuthController::class, 'register'])->name('register');
    Route::post('register', [AuthController::class, 'storeUser'])->name('register.post');

    // Login
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('login.post');
});

// --- AUTHENTICATED ROUTES (Akses setelah Login) ---
Route::middleware('auth')->group(function () {
    
    // Dashboard (Gunakan Controller yang sesuai atau closure seperti sebelumnya)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Logout
    // Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('logout-link', [AuthController::class, 'logout'])->name('logout.get');

    // Tambahkan routes lain yang memerlukan autentikasi di sini (seperti /users, /settings)
    Route::get('/users', function () { /* ... */ })->name('users');
    Route::get('/settings', function () { /* ... */ })->name('settings');

});

// Route Default / Homepage
Route::get('/', function () {
    return redirect()->route('login');
});