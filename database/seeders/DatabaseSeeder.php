<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\MataPelajaran;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Admin
        $admin = User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Buat akun Guru
        $userGuru = User::create([
            'name' => 'Budi Santoso',
            'email' => 'guru@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        $guru = Guru::create([
            'id_user' => $userGuru->id,
            'nip' => '198501012010011001',
            'nama_lengkap' => 'Budi Santoso',
        ]);

        // Buat Kelas
        $kelas = Kelas::create([
            'nama_kelas' => 'X RPL 1',
            'tingkat' => 'X',
            'tahun_ajaran' => '2025/2026',
        ]);

        // Buat akun Siswa
        $userSiswa = User::create([
            'name' => 'Andi Pratama',
            'email' => 'siswa@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        Siswa::create([
            'id_user' => $userSiswa->id,
            'id_kelas' => $kelas->id_kelas,
            'nisn' => '0012345678',
            'nama_lengkap' => 'Andi Pratama',
            'jenis_kelamin' => 'L',
        ]);

        // Buat Mata Pelajaran
        MataPelajaran::create([
            'nama_mapel' => 'Pemrograman Web',
            'kode_mapel' => 'PWE001',
        ]);

        MataPelajaran::create([
            'nama_mapel' => 'Basis Data',
            'kode_mapel' => 'BSD001',
        ]);
    }
}