@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-2xl bg-gradient-to-b from-gray-50 to-white rounded-2xl shadow-lg border border-gray-200">

    {{-- 🕒 Judul --}}
    <h1 class="text-3xl font-extrabold mb-6 text-center text-gray-800 tracking-tight">
        Absensi Hari Ini <br>
        <span class="text-blue-700 text-xl">({{ \Carbon\Carbon::now()->toDateString() }})</span>
    </h1>

    {{-- ✅ Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 p-3 mb-4 rounded-lg shadow-sm text-center">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-800 p-3 mb-4 rounded-lg shadow-sm text-center">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    {{-- ✅ Info Absensi --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-blue-50 border border-blue-200 rounded-xl py-4 text-center shadow-sm">
            <p class="text-gray-600 font-medium">Jam Masuk</p>
            <p class="text-lg font-semibold text-blue-700">
                {{ $absensi->jam_masuk ?? '—' }}
            </p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl py-4 text-center shadow-sm">
            <p class="text-gray-600 font-medium">Jam Pulang</p>
            <p class="text-lg font-semibold text-yellow-700">
                {{ $absensi->jam_pulang ?? '—' }}
            </p>
        </div>
    </div>

    {{-- ✅ Tombol Check In / Out --}}
    <div class="text-center space-x-4 mb-6">
        @if(!$absensi || !$absensi->jam_masuk)
            <form id="checkinForm" action="{{ route('absensi.checkin') }}" method="POST"
                  onsubmit="return validateLocation('in')" class="inline-block">
                @csrf
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                <input type="hidden" name="lokasi" id="lokasi">
                <button id="checkinBtn"
                        class="px-5 py-2 bg-gradient-to-r from-blue-600 to-indigo-500 text-white rounded-lg font-semibold shadow hover:scale-105 hover:shadow-md transition transform duration-200">
                    🚀 ABSEN MASUK
                </button>
            </form>
        @endif

        @if($absensi && !$absensi->jam_pulang)
            <form id="checkoutForm" action="{{ route('absensi.checkout') }}" method="POST"
                  class="inline-block" onsubmit="return validateLocation('out')">
                @csrf
                <input type="hidden" name="latitude" id="latitude_out">
                <input type="hidden" name="longitude" id="longitude_out">
                <input type="hidden" name="lokasi" id="lokasi_out">
                <button id="checkoutBtn"
                        class="px-5 py-2 bg-gradient-to-r from-yellow-500 to-orange-400 text-white rounded-lg font-semibold shadow hover:scale-105 hover:shadow-md transition transform duration-200">
                    🏁 ABSEN PULANG
                </button>
            </form>
        @endif
    </div>

    {{-- ✅ Peta Lokasi --}}
    <div id="map" class="w-full h-64 rounded-xl shadow-inner hidden border border-gray-200"></div>

    {{-- ✅ Tombol Riwayat --}}
    <div class="mt-8 text-center">
        <a href="{{ route('absensi.history') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg font-semibold shadow hover:shadow-xl hover:scale-105 transform transition duration-200">
            📅 <span>Lihat Riwayat Absensi</span>
        </a>
    </div>
</div>

{{-- ✅ Script ambil lokasi & tampilkan peta --}}
<script>
let lat = null, lon = null;

// Ambil lokasi segera setelah halaman dimuat
document.addEventListener("DOMContentLoaded", function () {
    getLocation();
});

function getLocation() {
    if ("geolocation" in navigator) {
        navigator.geolocation.getCurrentPosition(
            async function (position) {
                lat = position.coords.latitude;
                lon = position.coords.longitude;

                // tampilkan di map
                showMap(lat, lon);

                // reverse geocoding → ubah koordinat ke alamat (pakai API Nominatim OpenStreetMap)
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`);
                    const data = await res.json();
                    const alamat = data.display_name || `Lat: ${lat}, Lng: ${lon}`;

                    document.getElementById('lokasi').value = alamat;
                    if (document.getElementById('lokasi_out'))
                        document.getElementById('lokasi_out').value = alamat;
                } catch (err) {
                    console.warn("Gagal ambil alamat:", err);
                }

                // isi koordinat
                if (document.getElementById('latitude')) {
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lon;
                }
                if (document.getElementById('latitude_out')) {
                    document.getElementById('latitude_out').value = lat;
                    document.getElementById('longitude_out').value = lon;
                }

                console.log('✅ Lokasi berhasil diambil:', lat, lon);
            },
            function (error) {
                alert('⚠️ Gagal mendapatkan lokasi: ' + error.message);
                console.error(error);
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
        );
    } else {
        alert("Browser kamu tidak mendukung fitur lokasi.");
    }
}

function validateLocation(type) {
    if (!lat || !lon) {
        alert("⏳ Lokasi belum terdeteksi. Tunggu sebentar lalu coba lagi.");
        return false;
    }
    return true;
}

function showMap(lat, lon) {
    const mapDiv = document.getElementById('map');
    mapDiv.classList.remove('hidden');
    const map = L.map('map').setView([lat, lon], 17);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    const marker = L.marker([lat, lon]).addTo(map);
    marker.bindPopup('<b>📍 Lokasi Kamu Sekarang</b>').openPopup();
}
</script>

{{-- ✅ Tambahkan CDN Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endsection
