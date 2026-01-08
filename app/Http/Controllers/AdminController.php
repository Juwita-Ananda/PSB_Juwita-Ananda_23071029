<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $data = DB::table('berkas')->get();
        return view('admin.berkas', compact('data'));
    }

    public function verifikasi(Request $request, $id)
    {
        DB::table('berkas')->where('id', $id)->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return back();
    }

    public function simpanNilai(Request $request)
{
    $request->validate([
        'pendaftaran_id' => 'required',
        'nilai_rapor' => 'required|integer',
        'nilai_tes' => 'required|integer',
    ]);

    $total = ($request->nilai_rapor + $request->nilai_tes) / 2;

    DB::table('nilais')->insert([
        'pendaftaran_id' => $request->pendaftaran_id,
        'nilai_rapor' => $request->nilai_rapor,
        'nilai_tes' => $request->nilai_tes,
        'total' => $total,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('pendaftarans')->where('id', $request->pendaftaran_id)->update([
        'status' => $total >= 75 ? 'lulus' : 'tidak lulus'
    ]);

    return back()->with('success', 'Nilai berhasil disimpan');
}

}
