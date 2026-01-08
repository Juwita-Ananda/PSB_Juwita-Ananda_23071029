<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonSiswa extends Model
{
    protected $fillable = [
    'nik',
    'nama_lengkap',
    'asal_sekolah',
    'alamat'
];

}
