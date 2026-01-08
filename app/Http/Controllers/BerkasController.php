<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BerkasController extends Controller
{
    public function form()
    {
        return view('berkas.form');
    }

    public function store(Request $request)
    {
        $file = $request->file('file')->store('berkas');

        DB::table('berkas')->insert([
            'pendaftaran_id' => 1,
            'jenis' => $request->jenis,
            'file' => $file,
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Berkas berhasil diupload');
    }

}
