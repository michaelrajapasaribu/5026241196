<?php

use Illuminate\Support\Facades\Route;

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

Route::get('dosen', [UserController::class, 'DosenController']);
