<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggajianController extends Controller
{
    public function index()
    {
        // mengambil data dari table penggajian
        $penggajian = DB::table('penggajian')->get();

        // mengirim data penggajian ke view eas_index
        return view('eas_index', ['penggajian' => $penggajian]);
    }

    // method untuk menampilkan view form tambah penggajian
    public function tambah()
    {
        // mengambil semua nip yang sudah ada untuk validasi unik di client side
        $existingNips = DB::table('penggajian')->pluck('nip')->toArray();

        // memanggil view eas_tambah
        return view('eas_tambah', ['existingNips' => $existingNips]);
    }

    // method untuk insert data ke table penggajian
    public function store(Request $request)
    {
        // insert data ke table penggajian
        DB::table('penggajian')->insert([
            'nip' => $request->nip,
            'gajipokok' => $request->gajipokok,
            'potongan' => $request->potongan
        ]);
        // alihkan halaman ke halaman eas (index penggajian)
        return redirect('/eas');
    }
}
