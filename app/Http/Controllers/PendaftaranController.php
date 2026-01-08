<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function index()
    {
        return view('pendaftaran.form');
    }

    public function store(Request $request)
    {
        $calonSiswaId = DB::table('calon_siswas')->insertGetId([
            'nik' => $request->nik,
            'nama_lengkap' => $request->nama_lengkap,
            'asal_sekolah' => $request->asal_sekolah,
            'alamat' => $request->alamat,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pendaftarans')->insert([
            'calon_siswa_id' => $calonSiswaId,
            'status' => 'proses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        

        return redirect('/upload');
    }



}
