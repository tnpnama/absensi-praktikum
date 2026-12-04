<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Absensi;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = Siswa::where('id_user', auth()->id())->first();
        $totalHadir = Absensi::where('id_siswa', $siswa?->id_siswa)
            ->where('status_kehadiran', 'hadir')
            ->count();

        return view('siswa.dashboard', compact('siswa', 'totalHadir'));
    }
}