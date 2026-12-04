<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiAbsensi extends Model
{
    protected $table = 'sesi_absensi';
    protected $primaryKey = 'id_sesi';
    protected $fillable = ['id_kelas', 'id_mapel', 'id_guru', 'tanggal', 'jam_mulai', 'jam_selesai', 'status_sesi'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_sesi', 'id_sesi');
    }
}