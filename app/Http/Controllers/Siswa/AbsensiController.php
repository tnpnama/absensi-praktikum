<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\SesiAbsensi;

class AbsensiController extends Controller
{
    public function index()
    {
        $siswa = Siswa::where('id_user', auth()->id())->first();
        
        // Ambil sesi aktif di kelas siswa
        $sesiAktif = SesiAbsensi::where('id_kelas', $siswa?->id_kelas)
            ->where('status_sesi', 'aktif')
            ->with(['mataPelajaran', 'guru'])
            ->get();

        // Cek status absensi siswa di setiap sesi
        $statusAbsensi = [];
        foreach ($sesiAktif as $sesi) {
            $absensi = Absensi::where('id_sesi', $sesi->id_sesi)
                ->where('id_siswa', $siswa?->id_siswa)
                ->first();
            $statusAbsensi[$sesi->id_sesi] = $absensi;
        }

        return view('siswa.absen', compact('sesiAktif', 'statusAbsensi', 'siswa'));
    }

    public function absen($id_sesi)
    {
        $siswa = Siswa::where('id_user', auth()->id())->first();
        
        $sesi = SesiAbsensi::where('id_sesi', $id_sesi)
            ->where('status_sesi', 'aktif')
            ->firstOrFail();

        $absensi = Absensi::where('id_sesi', $id_sesi)
            ->where('id_siswa', $siswa->id_siswa)
            ->first();

        if ($absensi && $absensi->status_kehadiran == 'hadir') {
            return back()->with('info', 'Kamu sudah absen di sesi ini!');
        }

        if ($absensi) {
            $absensi->update([
                'status_kehadiran' => 'hadir',
                'status_verifikasi' => 'pending',
                'waktu_absen' => now(),
            ]);
        } else {
            Absensi::create([
                'id_sesi' => $id_sesi,
                'id_siswa' => $siswa->id_siswa,
                'status_kehadiran' => 'hadir',
                'status_verifikasi' => 'pending',
                'waktu_absen' => now(),
            ]);
        }

        return back()->with('success', 'Absensi berhasil dicatat!');
    }

    public function riwayat()
    {
        $siswa = Siswa::where('id_user', auth()->id())->first();

        $riwayat = Absensi::where('id_siswa', $siswa?->id_siswa)
            ->with(['sesiAbsensi.mataPelajaran', 'sesiAbsensi.kelas'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalHadir = $riwayat->where('status_kehadiran', 'hadir')->count();
        $totalSakit = $riwayat->where('status_kehadiran', 'sakit')->count();
        $totalIzin = $riwayat->where('status_kehadiran', 'izin')->count();
        $totalAlpha = $riwayat->where('status_kehadiran', 'alpha')->count();

        return view('siswa.riwayat', compact('riwayat', 'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpha', 'siswa'));
    }
}