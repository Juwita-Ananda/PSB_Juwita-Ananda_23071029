<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index()
    {
        $data = DB::table('calon_siswas')
            ->join('pendaftarans', 'calon_siswas.id', '=', 'pendaftarans.calon_siswa_id')
            ->select(
                'calon_siswas.nik',
                'calon_siswas.nama_lengkap',
                'calon_siswas.asal_sekolah',
                'pendaftarans.status'
            )
            ->get();

        return view('siswa', compact('data'));
    }
}
