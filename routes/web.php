<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\AdminController;

Route::get('/', [PendaftaranController::class, 'index']);
Route::post('/daftar', [PendaftaranController::class, 'store']);

Route::get('/siswa', [SiswaController::class, 'index']);


Route::get('/register', [AuthController::class,'registerForm']);
Route::post('/register', [AuthController::class,'register']);
Route::get('/login', [AuthController::class,'loginForm']);
Route::post('/login', [AuthController::class,'login']);
Route::post('/logout', [AuthController::class,'logout']);


Route::get('/dashboard', [PendaftaranController::class, 'index'])->middleware('auth');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->middleware('auth');


Route::get('/upload', [BerkasController::class, 'form'])->middleware('auth');
Route::post('/upload', [BerkasController::class, 'store'])->middleware('auth');





Route::get('/admin/berkas', [AdminController::class, 'index']);
Route::post('/admin/berkas/{id}', [AdminController::class, 'verifikasi']);
Route::get('/pengumuman', [PengumumanController::class, 'index'])->middleware('auth');



Route::get('/admin/nilai', function () {
    return view('admin.nilai');
});

Route::post('/admin/nilai', [AdminController::class, 'simpanNilai']);



Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

use App\Http\Controllers\PsbController;

Route::get('/', [PsbController::class, 'home']);

Route::get('/daftar', [PsbController::class, 'formDaftar']);
Route::post('/daftar', [PsbController::class, 'simpanDaftar']);

Route::get('/upload/{id}', [PsbController::class, 'formUpload']);
Route::post('/upload/{id}', [PsbController::class, 'simpanUpload']);

Route::get('/verifikasi', [PsbController::class, 'verifikasi']);
Route::post('/verifikasi/{id}', [PsbController::class, 'prosesVerifikasi']);

Route::get('/penilaian', [PsbController::class, 'formNilai']);
Route::post('/penilaian', [PsbController::class, 'simpanNilai']);

Route::get('/pengumuman', [PsbController::class, 'pengumuman']);

Route::get('/laporan', [PsbController::class, 'laporan']);

Route::get('/upload-berkas/{pendaftaran}', [BerkasController::class, 'create']);
Route::post('/upload-berkas', [BerkasController::class, 'store']);

Route::get('/pengumuman/{no}', [PengumumanController::class, 'show']);

