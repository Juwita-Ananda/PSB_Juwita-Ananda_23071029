<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PsbController extends Controller
{
    public function home()
    {
        return view('home');
    }

    // 1. FORM DAFTAR
    public function formDaftar()
    {
        return view('daftar');
    }

public function simpanDaftar(Request $r)
{
    $noPendaftaran = 'PSB-' . time();

    $calonId = DB::table('calon_siswas')->insertGetId([
        'nik' => $r->nik,
        'nama_lengkap' => $r->nama,
        'asal_sekolah' => $r->asal_sekolah,
        'alamat' => $r->alamat,
        'jurusan' => $r->jurusan,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    $pendaftaranId = DB::table('pendaftarans')->insertGetId([
        'calon_siswa_id' => $calonId,
        'no_pendaftaran' => $noPendaftaran,
        'status' => 'proses',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return view('sukses', compact('noPendaftaran','pendaftaranId'));
}


    // 2. UPLOAD BERKAS
    public function formUpload($id)
    {
        return view('upload', compact('id'));
    }

    public function simpanUpload(Request $r, $id)
    {
        $file = $r->file('file')->store('berkas');

        DB::table('berkas')->insert([
            'pendaftaran_id'=>$id,
            'jenis'=>$r->jenis,
            'file'=>$file,
            'status'=>'menunggu',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);

        return back();
    }

    // 3. VERIFIKASI
    public function verifikasi()
    {
        $data = DB::table('berkas')->get();
        return view('verifikasi', compact('data'));
    }

    public function prosesVerifikasi(Request $r, $id)
    {
        DB::table('berkas')->where('id',$id)->update([
            'status'=>$r->status,
            'catatan'=>$r->catatan
        ]);
        return back();
    }

    // 4. PENILAIAN
    public function formNilai()
    {
        return view('nilai');
    }

    public function simpanNilai(Request $r)
    {
        $total = ($r->rapor + $r->tes) / 2;

        DB::table('nilais')->insert([
            'pendaftaran_id'=>$r->pendaftaran_id,
            'nilai_rapor'=>$r->rapor,
            'nilai_tes'=>$r->tes,
            'total'=>$total,
            'created_at'=>now(),
            'updated_at'=>now()
        ]);

        DB::table('pendaftarans')->where('id',$r->pendaftaran_id)->update([
            'status'=>$total >= 75 ? 'lulus' : 'tidak lulus'
        ]);

        return back();
    }

    // 5. PENGUMUMAN
    public function pengumuman()
    {
        $data = DB::table('pendaftarans')
            ->join('calon_siswas','calon_siswas.id','=','pendaftarans.calon_siswa_id')
            ->select('calon_siswas.nama_lengkap','pendaftarans.status')
            ->get();

        return view('pengumuman', compact('data'));
    }

    // 6. LAPORAN
    public function laporan()
    {
        $data = DB::table('pendaftarans')
            ->join('calon_siswas','calon_siswas.id','=','pendaftarans.calon_siswa_id')
            ->get();

        return view('laporan', compact('data'));
    }
}
