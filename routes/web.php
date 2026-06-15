<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PegawaiDBController;
use App\Http\Controllers\keranjangController;
use App\Http\Controllers\TehController;
use App\Http\Controllers\NilaiKuliahController;
use App\Http\Controllers\PenggajianController;



Route::get('/', function () {
return view('welcome');
});

Route::get('halo', function () {
return "<h1>Halo, Selamat datang</h1> di tutorial laravel <i>www.malasngoding.com</i>";
});

Route::get('blog', function () {
return view('blog');
});

Route::get('pert5', function () {
return view('pertemuan5');
});

Route::get('dosen', [DosenController::class, 'index']);

Route::get('biodata', [DosenController::class, 'biodata']);

Route::get('pert1', function () {
return view('pertemuan1');
});

Route::get('pert2part1', function () {
return view('pertemuan2part1');
});

Route::get('pert2part2', function () {
return view('pertemuan2part2');
});

Route::get('pert3part1', function () {
return view('pertemuan3part1');
});

Route::get('pert3part2', function () {
return view('pertemuan3part2');
});

Route::get('tugaspert3', function () {
return view('tugasPertemuan3');
});

Route::get('pert4', function () {
return view('pertemuan4');
});

Route::get('pert5part2', function () {
return view('pertemuan5part2');
});

Route::get('tugaspert5', function () {
return view('tugasPertemuan5');
});

//crud tabel pegawai
Route::get('/pegawai', [PegawaiDBController::class, 'index']);
Route::get('/pegawaitambah', [PegawaiDBController::class, 'tambah']);
Route::post('/pegawaistore', [PegawaiDBController::class, 'store']);
Route::get('/pegawaiedit/{id}', [PegawaiDBController::class, 'edit']);
Route::post('/pegawaiupdate', [PegawaiDBController::class, 'update']);
Route::get('/pegawaihapus/{id}', [PegawaiDBController::class, 'hapus']);
Route::get('/pegawaicari', [PegawaiDBController::class, 'cari']);

//crud tabel keranjangbelanja
Route::get('/keranjangbelanja', [keranjangController::class, 'index_keranjang']);
Route::get('/keranjangbeli', [keranjangController::class, 'beli']);
Route::post('/keranjangstore', [keranjangController::class, 'storeKeranjang']);
Route::get('/keranjangbatal/{id}', [keranjangController::class, 'batal']);

//crud tabel teh
Route::get('/teh', [TehController::class, 'index']);
Route::get('/tehtambah', [TehController::class, 'tambah']);
Route::post('/tehstore', [TehController::class, 'store']);
Route::get('/tehedit/{id}', [TehController::class, 'edit']);
Route::post('/tehupdate', [TehController::class, 'update']);
Route::get('/tehhapus/{id}', [TehController::class, 'hapus']);
Route::get('/tehcari', [TehController::class, 'cari']);

//crud tabel nilaikuliah
Route::get('/nilaikuliah', [NilaiKuliahController::class, 'index']);
Route::get('/nilaikuliahtambah', [NilaiKuliahController::class, 'tambah']);
Route::post('/nilaikuliahstore', [NilaiKuliahController::class, 'store']);

//crud tabel penggajian (EAS)
Route::get('/eas', [PenggajianController::class, 'index']);
Route::get('/eastambah', [PenggajianController::class, 'tambah']);
Route::post('/easstore', [PenggajianController::class, 'store']);
