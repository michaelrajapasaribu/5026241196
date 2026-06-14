<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiKuliahController extends Controller
{
    public function index()
    {
        // mengambil data dari table nilaikuliah
        $nilaikuliah = DB::table('nilaikuliah')->paginate(10);

        // mengirim data nilaikuliah ke view nilaikuliah_index
        return view('nilaikuliah_index', ['nilaikuliah' => $nilaikuliah]);
    }

    // method untuk menampilkan view form tambah nilaikuliah
    public function tambah()
    {
        // memanggil view nilaikuliah_tambah
        return view('nilaikuliah_tambah');
    }

    // method untuk insert data ke table nilaikuliah
    public function store(Request $request)
    {
        // insert data ke table nilaikuliah
        DB::table('nilaikuliah')->insert([
            'NRP' => $request->NRP,
            'NilaiAngka' => $request->NilaiAngka,
            'SKS' => $request->SKS
        ]);
        // alihkan halaman ke halaman nilaikuliah
        return redirect('/nilaikuliah');
    }
}
