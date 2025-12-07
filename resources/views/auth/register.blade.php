@extends('layouts.guest')

@section('title', 'Daftar Akun Baru')

@section('content')
    <div class="w-full max-w-md bg-white rounded-lg shadow-xl p-8">
        <h2 class="text-3xl font-bold text-center text-gray-900 mb-6">Daftar Akun</h2> 
        {{-- Judul tetap menggunakan abu-abu gelap (mendekati hitam) --}}

        {{-- Menampilkan pesan error validasi (jika ada) --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            {{-- 1. Nama Lengkap --}}
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-black">Nama Lengkap</label>
                <input type="text" name="name" id="name" required autofocus 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2
                    text-black"
                    value="{{ old('name') }}">
            </div>

            {{-- 2. Alamat Email --}}
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-black">Alamat Email</label>
                <input type="email" name="email" id="email" required 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2
                    text-black"
                    value="{{ old('email') }}">
            </div>

            {{-- 3. Kata Sandi --}}
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-black">Kata Sandi</label>
                <input type="password" name="password" id="password" required 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2
                    text-black">
            </div>

            {{-- 4. Konfirmasi Kata Sandi --}}
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-black">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2
                    text-black">
            </div>

            <button type="submit" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                Daftar
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                Masuk di sini
            </a>
        </p>
    </div>
@endsection