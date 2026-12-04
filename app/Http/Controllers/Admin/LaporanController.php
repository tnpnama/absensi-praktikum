<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $mapel = MataPelajaran::all();

        $query = Absensi::with([
            'siswa.kelas',
            'sesiAbsensi.mataPelajaran',
            'sesiAbsensi.guru'
        ]);

        if ($request->id_kelas) {
            $query->whereHas('siswa', fn($q) => $q->where('id_kelas', $request->id_kelas));
        }

        if ($request->id_mapel) {
            $query->whereHas('sesiAbsensi', fn($q) => $q->where('id_mapel', $request->id_mapel));
        }

        if ($request->tanggal_mulai) {
            $query->whereHas('sesiAbsensi', fn($q) => $q->where('tanggal', '>=', $request->tanggal_mulai));
        }

        if ($request->tanggal_selesai) {
            $query->whereHas('sesiAbsensi', fn($q) => $q->where('tanggal', '<=', $request->tanggal_selesai));
        }

        $absensi = $query->orderBy('created_at', 'desc')->get();

        $totalHadir = $absensi->where('status_kehadiran', 'hadir')->count();
        $totalSakit = $absensi->where('status_kehadiran', 'sakit')->count();
        $totalIzin = $absensi->where('status_kehadiran', 'izin')->count();
        $totalAlpha = $absensi->where('status_kehadiran', 'alpha')->count();

        return view('admin.laporan.index', compact(
            'absensi', 'kelas', 'mapel',
            'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpha'
        ));
    }
}