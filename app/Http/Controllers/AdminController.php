<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        // Middleware bisa ditambahkan jika belum ada proteksi role admin
        $this->middleware(['auth']);
    }

    // ✅ Dashboard utama admin
    public function dashboard()
    {
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $today = now()->toDateString();
        $hadirHariIni = Absensi::where('tanggal', $today)->whereNotNull('jam_masuk')->count();
        $absensiHariIni = Absensi::where('tanggal', $today)->count();

        return view('admin.dashboard', compact('totalKaryawan', 'hadirHariIni', 'absensiHariIni'));
    }

    // ✅ Laporan Absensi
    public function laporan(Request $request)
    {
        $query = Absensi::with('user')->orderBy('tanggal', 'desc');

        if ($request->filled('from')) {
            $query->where('tanggal', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('tanggal', '<=', $request->to);
        }

        $items = $query->paginate(25);
        return view('admin.laporan', compact('items'));
    }

    // ✅ Export CSV
    public function exportCsv(Request $request)
    {
        $from = $request->from;
        $to = $request->to;

        $query = Absensi::with('user')->orderBy('tanggal', 'desc');
        if ($from) $query->where('tanggal', '>=', $from);
        if ($to) $query->where('tanggal', '<=', $to);
        $items = $query->get();

        $filename = 'laporan_absensi_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['NIK', 'Nama', 'Jabatan', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Keterangan'];

        $callback = function () use ($items, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($items as $row) {
                fputcsv($file, [
                    $row->user->nik ?? '-',
                    $row->user->name ?? '-',
                    $row->user->jabatan ?? '-',
                    $row->tanggal,
                    $row->jam_masuk ?? '-',
                    $row->jam_pulang ?? '-',
                    $row->keterangan ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ✅ Peta lokasi absensi semua karyawan
    public function map()
    {
        // Ambil semua data absensi yang memiliki koordinat
        $absensis = Absensi::with('user')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('tanggal', 'desc')
            ->get();

        // Kirim ke view admin.map
        return view('admin.map', compact('absensis'));
    }
}
