<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';
    protected $fillable = ['id_sesi', 'id_siswa', 'waktu_absen', 'status_kehadiran', 'status_verifikasi', 'verified_by', 'verified_at'];

    public function sesiAbsensi()
    {
        return $this->belongsTo(SesiAbsensi::class, 'id_sesi', 'id_sesi');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}