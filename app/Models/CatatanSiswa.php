<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanSiswa extends Model
{
    protected $table = 'catatan_siswa';
    protected $primaryKey = 'id_catatan';
    protected $fillable = ['id_siswa', 'id_user', 'isi_catatan', 'tanggal_catatan'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}