<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangBelanjaController extends Controller
{
    public function index()
    {
        $items = DB::table('keranjangbelanja')->get();
        return view('keranjang.index', compact('items'));
    }

    public function beli()
    {
        return view('keranjang.beli');
    }

    public function store(Request $request)
    {
        DB::table('keranjangbelanja')->insert([
            'kodebarang' => $request->kodebarang,
            'jumlah' => $request->jumlah,
            'harga' => $request->harga,
        ]);
        return redirect('/keranjangbelanja');
    }

    public function batal($id)
    {
        DB::table('keranjangbelanja')->where('id', $id)->delete();
        return redirect('/keranjangbelanja');
    }
}
