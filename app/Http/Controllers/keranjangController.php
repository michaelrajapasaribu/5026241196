<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class keranjangController extends Controller
{
    public function index_keranjang()
    {
    	// mengambil data dari table keranjangbelanja dengan join ke barang
        $keranjang = DB::table('keranjangbelanja')
            ->join('barang', 'keranjangbelanja.KodeBarang', '=', 'barang.ID')
            ->select('keranjangbelanja.*', 'barang.NamaBarang')
            ->get();

    	// mengirim data keranjang ke view index_keranjang
    	return view('index_keranjang', ['keranjang' => $keranjang]);

    }

    // method untuk menampilkan view form tambah barang
	public function beli()
	{
		// mengambil data barang
		$barang = DB::table('barang')->get();
		// memanggil view form
		return view('form_keranjang', ['barang' => $barang]);

	}

	// method untuk insert data ke table keranjangbelanja
	public function storeKeranjang(Request $request)
	{
		// insert data ke table keranjangbelanja
		DB::table('keranjangbelanja')->insert([
			'KodeBarang' => $request->KodeBarang,
			'Jumlah' => $request->Jumlah,
			'Harga' => $request->Harga,
		]);
		// alihkan halaman ke halaman keranjang
		return redirect('/keranjangbelanja');

	}

	// method untuk batal
	public function batal($id)
	{
		// menghapus data pegawai berdasarkan id yang dipilih
		DB::table('keranjangbelanja')->where('ID',$id)->delete();

		// alihkan halaman ke halaman pegawai
		return redirect('/keranjangbelanja');
	}
}
