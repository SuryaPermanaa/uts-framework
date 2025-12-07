@extends('layouts.app')

@section('title', 'Dashboard - Ringkasan')

@section('header', 'Ringkasan Utama')

@section('content')

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        {{-- Card 1: Total Pengguna --}}
        <div class="bg-white shadow-lg rounded-xl p-5 border-l-4 border-indigo-500 hover:shadow-xl transition duration-300">
            <p class="text-sm font-medium text-gray-500">Total Pengguna Aktif</p>
            <div class="flex items-center mt-1">
                <p class="text-3xl font-bold text-gray-900">1,250</p>
                <span class="ml-3 text-xs text-green-500 font-semibold bg-green-100 px-2 py-0.5 rounded-full">+12%</span>
            </div>
        </div>

        {{-- Card 2: Pesanan Baru --}}
        <div class="bg-white shadow-lg rounded-xl p-5 border-l-4 border-yellow-500 hover:shadow-xl transition duration-300">
            <p class="text-sm font-medium text-gray-500">Pesanan Hari Ini</p>
            <div class="flex items-center mt-1">
                <p class="text-3xl font-bold text-gray-900">15</p>
                <span class="ml-3 text-xs text-red-500 font-semibold bg-red-100 px-2 py-0.5 rounded-full">-2%</span>
            </div>
        </div>

        {{-- Card 3: Pendapatan Total --}}
        <div class="bg-white shadow-lg rounded-xl p-5 border-l-4 border-green-500 hover:shadow-xl transition duration-300">
            <p class="text-sm font-medium text-gray-500">Pendapatan Bulan Ini</p>
            <div class="flex items-center mt-1">
                <p class="text-3xl font-bold text-gray-900">Rp 50 Juta</p>
                <span class="ml-3 text-xs text-green-500 font-semibold bg-green-100 px-2 py-0.5 rounded-full">+5%</span>
            </div>
        </div>
        
        {{-- Card 4: Kunjungan Situs --}}
        <div class="bg-white shadow-lg rounded-xl p-5 border-l-4 border-purple-500 hover:shadow-xl transition duration-300">
            <p class="text-sm font-medium text-gray-500">Kunjungan Situs</p>
            <div class="flex items-center mt-1">
                <p class="text-3xl font-bold text-gray-900">25,800</p>
                <span class="ml-3 text-xs text-green-500 font-semibold bg-green-100 px-2 py-0.5 rounded-full">+8%</span>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Tren Penjualan (6 Bulan Terakhir)</h2>
            <div class="h-80 flex items-center justify-center text-gray-400 border border-dashed rounded-lg p-4">
                Area ini untuk visualisasi data/grafik interaktif.
            </div>
        </div>

        <div class="lg:col-span-1 bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Aktivitas Terbaru</h2>
            <ul class="space-y-3 text-sm">
                <li class="flex justify-between items-start p-3 hover:bg-gray-50 rounded transition duration-150 border-b">
                    <div>
                        <p class="font-medium text-gray-800">Pesanan #987 diterima.</p>
                        <p class="text-xs text-indigo-500">Lihat Detail</p>
                    </div>
                    <span class="text-xs text-gray-500 flex-shrink-0">5 menit lalu</span>
                </li>
                <li class="flex justify-between items-start p-3 hover:bg-gray-50 rounded transition duration-150 border-b">
                    <div>
                        <p class="font-medium text-gray-800">Pengguna "Rina" telah mendaftar.</p>
                        <p class="text-xs text-indigo-500">Lihat Profil</p>
                    </div>
                    <span class="text-xs text-gray-500 flex-shrink-0">1 jam lalu</span>
                </li>
                <li class="flex justify-between items-start p-3 hover:bg-gray-50 rounded transition duration-150">
                    <div>
                        <p class="font-medium text-gray-800">Laporan bulanan telah dibuat.</p>
                        <p class="text-xs text-indigo-500">Unduh Laporan</p>
                    </div>
                    <span class="text-xs text-gray-500 flex-shrink-0">Kemarin</span>
                </li>
            </ul>
        </div>

    </div>

@endsection