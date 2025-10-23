<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ✅ Halaman utama absensi (Check-in / Check-out)
    public function index()
    {
        $user = auth()->user();
        $today = now()->toDateString();
        $absensi = Absensi::where('user_id', $user->id)
                          ->where('tanggal', $today)
                          ->first();

        return view('absensi.index', compact('absensi'));
    }

    // ✅ Ambil nama lokasi dari koordinat (pakai OpenStreetMap API)
    private function getAddressFromCoordinates($lat, $lon)
    {
        if (!$lat || !$lon) return null;

        try {
            $url = "https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat={$lat}&lon={$lon}";
            $context = stream_context_create([
                "http" => [
                    "header" => "User-Agent: LaravelAbsensiApp/1.0\r\n"
                ]
            ]);
            $response = file_get_contents($url, false, $context);
            $data = json_decode($response, true);

            return $data['display_name'] ?? 'Lokasi tidak terdeteksi';
        } catch (\Exception $e) {
            return 'Lokasi gagal diambil';
        }
    }

    // ✅ Aksi Check-In
    public function checkIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ], [
            'latitude.required' => 'Lokasi tidak terdeteksi. Aktifkan GPS sebelum check-in.',
            'longitude.required' => 'Lokasi tidak terdeteksi. Aktifkan GPS sebelum check-in.',
        ]);

        $user = auth()->user();
        $today = now()->toDateString();

        $existing = Absensi::where('user_id', $user->id)
                            ->where('tanggal', $today)
                            ->first();

        if ($existing && $existing->jam_masuk) {
            return back()->with('error', 'Kamu sudah check-in hari ini.');
        }

        $address = $this->getAddressFromCoordinates($request->latitude, $request->longitude);

        Absensi::updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => $today],
            [
                'jam_masuk' => now(),
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'lokasi' => $address,
            ]
        );

        return back()->with('success', 'Check-in berhasil! Lokasi: ' . $address);
    }

    // ✅ Aksi Check-Out
    public function checkOut(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ], [
            'latitude.required' => 'Lokasi tidak terdeteksi. Aktifkan GPS sebelum check-out.',
            'longitude.required' => 'Lokasi tidak terdeteksi. Aktifkan GPS sebelum check-out.',
        ]);

        $user = auth()->user();
        $today = now()->toDateString();

        $absensi = Absensi::where('user_id', $user->id)
                          ->where('tanggal', $today)
                          ->first();

        if (!$absensi || $absensi->jam_pulang) {
            return back()->with('error', 'Kamu belum check-in atau sudah check-out hari ini.');
        }

        $address = $this->getAddressFromCoordinates($request->latitude, $request->longitude);

        $absensi->update([
            'jam_pulang' => now(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'lokasi' => $address,
        ]);

        return back()->with('success', 'Check-out berhasil! Lokasi: ' . $address);
    }

    // ✅ Riwayat absensi karyawan
    public function history(Request $request)
    {
        $user = $request->user();
        $query = Absensi::where('user_id', $user->id)
                        ->orderBy('tanggal', 'desc');

        // filter tanggal (opsional)
        if ($request->filled('from')) {
            $query->where('tanggal', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('tanggal', '<=', $request->to);
        }

        $items = $query->paginate(15);

        return view('absensi.history', compact('items'));
    }
}
