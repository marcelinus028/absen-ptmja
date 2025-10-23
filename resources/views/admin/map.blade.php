@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4 text-center">📍 Peta Lokasi Absensi Karyawan</h1>

    <div id="map" class="w-full h-[600px] rounded-lg shadow"></div>
</div>

{{-- ✅ Tambahkan Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi peta
    const map = L.map('map').setView([-6.2, 106.8], 10); // Default: Jakarta area

    // Tambahkan tile layer dari OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a>'
    }).addTo(map);

    // Data dari Laravel (PHP -> JS)
    const absensiData = @json($absensis);

    // Tambahkan marker untuk setiap absensi
    absensiData.forEach(item => {
        if (item.latitude && item.longitude) {
            const marker = L.marker([item.latitude, item.longitude]).addTo(map);
            marker.bindPopup(`
                <strong>${item.user.name}</strong><br>
                📅 ${item.tanggal}<br>
                ⏰ Masuk: ${item.jam_masuk ?? '-'}<br>
                ⏰ Pulang: ${item.jam_pulang ?? '-'}<br>
                📍 ${item.lokasi ?? 'Lokasi tidak diketahui'}
            `);
        }
    });

    // Auto zoom ke area marker-marker
    const markers = absensiData
        .filter(i => i.latitude && i.longitude)
        .map(i => [i.latitude, i.longitude]);

    if (markers.length > 0) {
        const bounds = L.latLngBounds(markers);
        map.fitBounds(bounds, { padding: [50, 50] });
    }
});
</script>
@endsection
