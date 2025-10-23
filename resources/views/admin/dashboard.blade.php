@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- 🔹 Header --}}
    <div class="text-center mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">📊 Dashboard Admin</h1>
        <p class="text-gray-500 mt-1">Pantau aktivitas absensi karyawan dengan mudah</p>
    </div>

    {{-- 🔹 Statistik Box --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-blue-500 text-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-lg font-medium">👥 Total Karyawan</p>
            <h2 class="text-4xl font-extrabold mt-2">{{ $totalKaryawan }}</h2>
        </div>

        <div class="bg-green-500 text-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-lg font-medium">🕒 Hadir Hari Ini</p>
            <h2 class="text-4xl font-extrabold mt-2">{{ $hadirHariIni }}</h2>
        </div>

        <div class="bg-yellow-400 text-gray-900 p-6 rounded-2xl shadow hover:shadow-lg transition">
            <p class="text-lg font-medium">📅 Total Absensi Hari Ini</p>
            <h2 class="text-4xl font-extrabold mt-2">{{ $absensiHariIni }}</h2>
        </div>
    </div>

    {{-- 🔹 Aksi Navigasi --}}
    <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">

        <a href="{{ route('admin.laporan') }}"
           class="flex items-center gap-2 bg-indigo-600 text-white px-5 py-3 rounded-xl shadow hover:bg-indigo-700 transition duration-300">
            📑 Lihat Laporan Absensi
        </a>

        <a href="{{ route('admin.map') }}"
           class="flex items-center gap-2 bg-emerald-500 text-white px-5 py-3 rounded-xl shadow hover:bg-emerald-600 transition duration-300">
            🗺️ Lihat Lokasi Karyawan
        </a>
    </div>

    {{-- 🔹 Footer --}}
    <div class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Aplikasi Absensi — Dikelola oleh <span class="font-semibold text-gray-700">Admin</span>
    </div>
</div>
@endsection
