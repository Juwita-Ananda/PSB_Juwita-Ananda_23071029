<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PengumumanController extends Controller
{
    public function index()
    {
        $data = DB::table('pendaftarans')
            ->join('calon_siswas', 'calon_siswas.id', '=', 'pendaftarans.calon_siswa_id')
            ->select('calon_siswas.nama_lengkap', 'pendaftarans.status')
            ->get();

        return view('pengumuman.index', compact('data'));
    }
}
