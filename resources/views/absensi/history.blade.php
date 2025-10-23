@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Riwayat Absensi</h1>

    {{-- ✅ Filter tanggal --}}
    <form method="GET" class="mb-6 flex flex-wrap gap-4 items-end bg-gray-50 p-4 rounded shadow">
        <div>
            <label for="from" class="block text-sm text-gray-700 mb-1">Dari Tanggal</label>
            <input type="date" id="from" name="from" value="{{ request('from') }}"
                   class="border rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>
        <div>
            <label for="to" class="block text-sm text-gray-700 mb-1">Sampai Tanggal</label>
            <input type="date" id="to" name="to" value="{{ request('to') }}"
                   class="border rounded p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
            Filter
        </button>
        @if(request('from') || request('to'))
            <a href="{{ route('absensi.history') }}"
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded transition">
               Reset
            </a>
        @endif
    </form>

    {{-- ✅ Tabel data absensi --}}
    @if($items->isEmpty())
        <p class="text-gray-600">Belum ada data absensi yang tersedia.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse bg-white shadow rounded overflow-hidden">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Jam Masuk</th>
                        <th class="p-3 text-left">Jam Pulang</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $absensi)
                        <tr class="border-b hover:bg-gray-100">
                            <td class="p-3">{{ $absensi->tanggal }}</td>
                            <td class="p-3">{{ $absensi->jam_masuk ?? '-' }}</td>
                            <td class="p-3">{{ $absensi->jam_pulang ?? '-' }}</td>

                            {{-- Status kehadiran --}}
                            <td class="p-3">
                                @if ($absensi->jam_masuk && $absensi->jam_pulang)
                                    <span class="text-green-600 font-semibold">Lengkap</span>
                                @elseif ($absensi->jam_masuk)
                                    <span class="text-yellow-600 font-semibold">Belum Pulang</span>
                                @else
                                    <span class="text-red-600 font-semibold">Tidak Hadir</span>
                                @endif
                            </td>

                            {{-- Kolom lokasi --}}
                            <td class="p-3">
                                @if($absensi->lokasi)
                                    <p class="text-gray-800 text-sm leading-tight mb-1">
                                        {{ Str::limit($absensi->lokasi, 80) }}
                                    </p>
                                    @if($absensi->latitude && $absensi->longitude)
                                        <a href="https://www.google.com/maps?q={{ $absensi->latitude }},{{ $absensi->longitude }}"
                                           target="_blank"
                                           class="text-blue-600 underline text-sm">
                                           📍 Lihat di Maps
                                        </a>
                                    @endif
                                @elseif($absensi->latitude && $absensi->longitude)
                                    <a href="https://www.google.com/maps?q={{ $absensi->latitude }},{{ $absensi->longitude }}"
                                       target="_blank"
                                       class="text-blue-600 underline text-sm">
                                       📍 Koordinat: {{ $absensi->latitude }}, {{ $absensi->longitude }}
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $items->links() }}
        </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('absensi.index') }}" class="underline text-blue-600">⬅️ Kembali ke halaman utama</a>
    </div>
</div>
@endsection
