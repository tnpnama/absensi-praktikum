<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'id_mapel';
    protected $fillable = ['nama_mapel', 'kode_mapel'];

    public function jadwalPelajaran()
    {
        return $this->hasMany(JadwalPelajaran::class, 'id_mapel', 'id_mapel');
    }

    public function sesiAbsensi()
    {
        return $this->hasMany(SesiAbsensi::class, 'id_mapel', 'id_mapel');
    }
}