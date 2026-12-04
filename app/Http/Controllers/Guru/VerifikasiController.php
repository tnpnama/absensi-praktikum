<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\SesiAbsensi;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_user', auth()->id())->first();

        $sesiAktif = SesiAbsensi::where('id_guru', $guru?->id_guru)
            ->where('status_sesi', 'aktif')
            ->with(['kelas', 'mataPelajaran'])
            ->get();

        $sesiSelesai = SesiAbsensi::where('id_guru', $guru?->id_guru)
            ->where('status_sesi', 'selesai')
            ->with(['kelas', 'mataPelajaran'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('guru.verifikasi.index', compact('sesiAktif', 'sesiSelesai'));
    }

    public function show($id_sesi)
    {
        $sesi = SesiAbsensi::with(['kelas', 'mataPelajaran', 'guru'])->findOrFail($id_sesi);
        $absensi = Absensi::where('id_sesi', $id_sesi)
            ->with('siswa')
            ->get();

        $totalHadir = $absensi->where('status_kehadiran', 'hadir')->count();
        $totalBelum = $absensi->where('status_kehadiran', 'alpha')
            ->where('status_verifikasi', 'pending')->count();

        return view('guru.verifikasi.show', compact('sesi', 'absensi', 'totalHadir', 'totalBelum'));
    }

    public function update(Request $request, $id_absensi)
    {
        $absensi = Absensi::findOrFail($id_absensi);
        $absensi->update([
            'status_kehadiran' => $request->status_kehadiran,
            'status_verifikasi' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'waktu_absen' => now(),
        ]);

        return back()->with('success', 'Status absensi berhasil diupdate!');
    }

    public function selesai($id_sesi)
    {
        SesiAbsensi::findOrFail($id_sesi)->update(['status_sesi' => 'selesai']);
        return redirect()->route('guru.verifikasi.index')
            ->with('success', 'Sesi berhasil ditutup!');
    }
}