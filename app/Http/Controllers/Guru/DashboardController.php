<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\SesiAbsensi;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_user', auth()->id())->first();

        $sesiAktif = SesiAbsensi::where('id_guru', $guru?->id_guru)
            ->where('status_sesi', 'aktif')
            ->with(['kelas', 'mataPelajaran'])
            ->get();

        $totalSiswa = Siswa::count();

        $hadirHariIni = Absensi::whereHas('sesiAbsensi', function($q) {
            $q->where('tanggal', today());
        })->where('status_kehadiran', 'hadir')->count();

        $tidakHadir = Absensi::whereHas('sesiAbsensi', function($q) {
            $q->where('tanggal', today());
        })->where('status_kehadiran', 'alpha')->count();

        $sesiHariIni = SesiAbsensi::where('id_guru', $guru?->id_guru)
            ->where('tanggal', today())
            ->with(['kelas', 'mataPelajaran'])
            ->get();

        // Grafik kehadiran per kelas
        $kelas = Kelas::with('siswa')->get();
        $kehadiranPerKelas = [];
        foreach ($kelas as $k) {
            $totalSiswaKelas = $k->siswa->count();
            if ($totalSiswaKelas == 0) continue;

            $hadirKelas = Absensi::whereHas('sesiAbsensi', function($q) use ($k) {
                $q->where('id_kelas', $k->id_kelas)->where('tanggal', today());
            })->where('status_kehadiran', 'hadir')->count();

            $kehadiranPerKelas[] = [
                'nama_kelas' => $k->nama_kelas,
                'total' => $totalSiswaKelas,
                'hadir' => $hadirKelas,
                'persen' => $totalSiswaKelas > 0 ? round(($hadirKelas / $totalSiswaKelas) * 100) : 0,
            ];
        }

        // Grafik rekap mingguan (Senin - Jumat minggu ini)
        $rekapMinggu = [];
        $hariList = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'];
        $startOfWeek = Carbon::now()->startOfWeek();
        for ($i = 0; $i < 5; $i++) {
            $tanggal = $startOfWeek->copy()->addDays($i);
            $hadir = Absensi::whereHas('sesiAbsensi', fn($q) => $q->where('tanggal', $tanggal->format('Y-m-d')))
                ->where('status_kehadiran', 'hadir')->count();
            $izinSakit = Absensi::whereHas('sesiAbsensi', fn($q) => $q->where('tanggal', $tanggal->format('Y-m-d')))
                ->whereIn('status_kehadiran', ['izin', 'sakit'])->count();
            $alpha = Absensi::whereHas('sesiAbsensi', fn($q) => $q->where('tanggal', $tanggal->format('Y-m-d')))
                ->where('status_kehadiran', 'alpha')->count();

            $rekapMinggu[] = [
                'hari' => $hariList[$i],
                'hadir' => $hadir,
                'izin_sakit' => $izinSakit,
                'alpha' => $alpha,
            ];
        }

        return view('guru.dashboard', compact(
            'guru', 'sesiAktif', 'totalSiswa',
            'hadirHariIni', 'tidakHadir', 'sesiHariIni',
            'kehadiranPerKelas', 'rekapMinggu'
        ));
    }
}