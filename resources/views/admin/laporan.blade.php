@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- 🔹 Judul Halaman --}}
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-2">📍 Laporan Absensi Karyawan</h1>
        <p class="text-gray-500">Lihat data absensi lengkap beserta lokasi check-in & check-out</p>
    </div>

    {{-- 🔹 Filter Rentang Tanggal --}}
    <div class="bg-white p-4 rounded-lg shadow-md mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between">
        <form method="GET" action="{{ route('admin.laporan') }}" class="flex flex-wrap gap-3 items-center">
            <div>
                <label for="from" class="text-sm text-gray-600">Dari:</label>
                <input type="date" id="from" name="from" value="{{ request('from') }}"
                    class="border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label for="to" class="text-sm text-gray-600">Sampai:</label>
                <input type="date" id="to" name="to" value="{{ request('to') }}"
                    class="border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <button type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center gap-2">
                🔍 Filter
            </button>

            <a href="{{ route('admin.laporan.export_csv') }}"
                class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition flex items-center gap-2">
                ⬇️ Export CSV
            </a>
        </form>
    </div>

    {{-- 🔹 Tabel Data --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="min-w-full text-sm text-left border-collapse">
            <thead class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Jam Masuk</th>
                    <th class="p-4">Jam Pulang</th>
                    <th class="p-4">Lokasi</th>
                    <th class="p-4 text-center">Lihat di Map</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $row)
                    <tr class="border-b hover:bg-gray-100 transition">
                        <td class="p-4 font-semibold text-gray-700">{{ $row->user->name }}</td>
                        <td class="p-4">{{ $row->tanggal }}</td>
                        <td class="p-4">{{ $row->jam_masuk ?? '-' }}</td>
                        <td class="p-4">{{ $row->jam_pulang ?? '-' }}</td>
                        <td class="p-4 text-gray-600 max-w-xs truncate">
                            {{ $row->lokasi ?? 'Tidak diketahui' }}
                        </td>
                        <td class="p-4 text-center">
                            @if($row->latitude && $row->longitude)
                                <a href="https://www.google.com/maps?q={{ $row->latitude }},{{ $row->longitude }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-800 underline">
                                   📍 Lihat Map
                                </a>
                            @else
                                <span class="text-gray-400 italic">Tidak ada lokasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data absensi ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 🔹 Pagination --}}
    <div class="mt-6">
        {{ $items->links() }}
    </div>

    {{-- 🔹 Tombol Kembali --}}
    <div class="mt-6 text-center">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 underline font-medium">
           ⬅️ Kembali ke Dashboard
        </a>
    </div>

</div>
@endsection
