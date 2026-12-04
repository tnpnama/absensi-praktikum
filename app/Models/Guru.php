<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    protected $fillable = ['id_user', 'nip', 'nama_lengkap'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function jadwalPelajaran()
    {
        return $this->hasMany(JadwalPelajaran::class, 'id_guru', 'id_guru');
    }

    public function sesiAbsensi()
    {
        return $this->hasMany(SesiAbsensi::class, 'id_guru', 'id_guru');
    }
}