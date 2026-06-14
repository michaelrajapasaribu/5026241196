<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TehController extends Controller
{
    public function index()
    {
        // mengambil data dari table teh
        $teh = DB::table('teh')->paginate(10);

        // mengirim data teh ke view teh_index
        return view('teh_index', ['teh' => $teh]);
    }

    public function cari(Request $request)
    {
        // menangkap data pencarian
        $cari = $request->cari;

        // mengambil data dari table teh sesuai pencarian data
        $teh = DB::table('teh')
            ->where('merkteh', 'like', "%" . $cari . "%")
            ->paginate();

        // mengirim data teh ke view teh_index
        return view('teh_index', ['teh' => $teh]);
    }

    // method untuk menampilkan view form tambah teh
    public function tambah()
    {
        // memanggil view teh_tambah
        return view('teh_tambah');
    }

    // method untuk insert data ke table teh
    public function store(Request $request)
    {
        // insert data ke table teh
        DB::table('teh')->insert([
            'merkteh' => $request->merkteh,
            'stockteh' => $request->stockteh,
            'tersedia' => $request->tersedia
        ]);
        // alihkan halaman ke halaman teh
        return redirect('/teh');
    }

    // method untuk edit data teh
    public function edit($id)
    {
        // mengambil data teh berdasarkan id yang dipilih
        $teh = DB::table('teh')->where('kodeteh', $id)->get();
        // passing data teh yang didapat ke view teh_edit.blade.php
        return view('teh_edit', ['teh' => $teh]);
    }

    // update data teh
    public function update(Request $request)
    {
        // update data teh
        DB::table('teh')->where('kodeteh', $request->id)->update([
            'merkteh' => $request->merkteh,
            'stockteh' => $request->stockteh,
            'tersedia' => $request->tersedia
        ]);
        // alihkan halaman ke halaman teh
        return redirect('/teh');
    }

    // method untuk hapus data teh
    public function hapus($id)
    {
        // menghapus data teh berdasarkan id yang dipilih
        DB::table('teh')->where('kodeteh', $id)->delete();

        // alihkan halaman ke halaman teh
        return redirect('/teh');
    }
}
