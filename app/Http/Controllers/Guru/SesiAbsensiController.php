<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\SesiAbsensi;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SesiAbsensiController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_user', auth()->id())->first();
        $sesi = SesiAbsensi::where('id_guru', $guru?->id_guru)
            ->with(['kelas', 'mataPelajaran'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('guru.sesi.index', compact('sesi', 'guru'));
    }

    public function create()
    {
        $guru = Guru::where('id_user', auth()->id())->first();
        $kelas = Kelas::all();
        $mapel = MataPelajaran::all();
        return view('guru.sesi.create', compact('guru', 'kelas', 'mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required|exists:kelas,id_kelas',
            'id_mapel' => 'required|exists:mata_pelajaran,id_mapel',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        $guru = Guru::where('id_user', auth()->id())->first();

        $sesi = SesiAbsensi::create([
            'id_guru' => $guru->id_guru,
            'id_kelas' => $request->id_kelas,
            'id_mapel' => $request->id_mapel,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'status_sesi' => 'aktif',
        ]);

        // Otomatis buat record absensi untuk semua siswa di kelas
        $siswaList = Siswa::where('id_kelas', $request->id_kelas)->get();
        foreach ($siswaList as $siswa) {
            Absensi::create([
                'id_sesi' => $sesi->id_sesi,
                'id_siswa' => $siswa->id_siswa,
                'status_kehadiran' => 'alpha',
                'status_verifikasi' => 'pending',
            ]);
        }

        return redirect()->route('guru.sesi.show', $sesi->id_sesi)
            ->with('success', 'Sesi absensi berhasil dibuat!');
    }

    public function show($id)
    {
        $sesi = SesiAbsensi::with(['kelas', 'mataPelajaran', 'guru'])->findOrFail($id);
        $absensi = Absensi::where('id_sesi', $id)->with('siswa')->get();
        return view('guru.sesi.show', compact('sesi', 'absensi'));
    }

    public function updateStatus(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->update([
            'status_kehadiran' => $request->status_kehadiran,
            'status_verifikasi' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'waktu_absen' => now(),
        ]);

        return back()->with('success', 'Status absensi diupdate!');
    }

    public function tutupSesi($id)
    {
        SesiAbsensi::findOrFail($id)->update(['status_sesi' => 'selesai']);
        return redirect()->route('guru.sesi.index')->with('success', 'Sesi absensi ditutup!');
    }
}