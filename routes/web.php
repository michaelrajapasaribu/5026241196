<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PegawaiDBController;
use App\Http\Controllers\KeranjangBelanjaController;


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

Route::get('pert1', function () {
	return view('pertemuan1');
});

Route::get('pert2', function () {
	return view('pertemuan2');
});

Route::get('pert3', function () {
	return view('pertemuan3');
});

Route::get('pert4', function () {
	return view('pertemuan4');
});

Route::get('tugaspert5', function () {
	return view('tugaspertemuan5');
});

//crud tabel pegawai
Route::get('/pegawai', [PegawaiDBController::class, 'index']);

Route::get('/pegawaitambah', [PegawaiDBController::class, 'tambah']);

Route::post('/pegawaistore', [PegawaiDBController::class, 'store']);

Route::get('/pegawaiedit/{id}', [PegawaiDBController::class, 'edit']);

Route::post('/pegawaiupdate', [PegawaiDBController::class, 'update']);

Route::get('/pegawaihapus/{id}', [PegawaiDBController::class, 'hapus']);

Route::get('/pegawaicari', [PegawaiDBController::class, 'cari']);

//crud keranjang belanja
Route::get('/keranjangbelanja', [KeranjangBelanjaController::class, 'index']);
Route::get('/keranjangbelanja/beli', [KeranjangBelanjaController::class, 'beli']);
Route::post('/keranjangbelanja/store', [KeranjangBelanjaController::class, 'store']);
Route::get('/keranjangbelanja/batal/{id}', [KeranjangBelanjaController::class, 'batal']);
