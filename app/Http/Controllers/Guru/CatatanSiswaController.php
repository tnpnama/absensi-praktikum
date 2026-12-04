<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\CatatanSiswa;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class CatatanSiswaController extends Controller
{
    public function index()
    {
        $guru = Guru::where('id_user', auth()->id())->first();
        $catatan = CatatanSiswa::where('id_user', auth()->id())
            ->with('siswa.kelas')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.catatan.index', compact('catatan', 'guru'));
    }

    public function create()
    {
        $kelas = Kelas::with('siswa')->get();
        return view('guru.catatan.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required|exists:siswa,id_siswa',
            'isi_catatan' => 'required|string',
        ]);

        CatatanSiswa::create([
            'id_siswa' => $request->id_siswa,
            'id_user' => auth()->id(),
            'isi_catatan' => $request->isi_catatan,
            'tanggal_catatan' => now(),
        ]);

        return redirect()->route('guru.catatan.index')
            ->with('success', 'Catatan berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        CatatanSiswa::findOrFail($id)->delete();
        return back()->with('success', 'Catatan berhasil dihapus!');
    }
}