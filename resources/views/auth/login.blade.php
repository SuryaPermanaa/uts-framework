@extends('layouts.guest')

@section('title', 'Masuk ke Aplikasi')

@section('content')
    <div class="w-full max-w-md bg-white rounded-lg shadow-xl p-8">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Masuk</h2>

        {{-- Menampilkan pesan error (misalnya, kredensial salah) --}}
        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('status') }}
            </div>
        @endif
        @error('email')
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                {{ $message }}
            </div>
        @enderror

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-black">Alamat Email</label>
                <input type="email" name="email" id="email" required autofocus 
                    class="mt-1 block w-full border-white-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2
                    text-black"
                    value="{{ old('email') }}">
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-black">Kata Sandi</label>
                <input type="password" name="password" id="password" required 
                    class="mt-1 block w-full border-white-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2
                    text-black">
            </div>

            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">
                        Ingat Saya
                    </label>
                </div>
                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-500">Lupa Password?</a>
            </div>

            <button type="submit" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                Daftar sekarang
            </a>
        </p>
    </div>
@endsection