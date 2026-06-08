@extends('template')

@section('title', 'Keranjang Belanja')
@section('konten')
<div class="container py-5">
    <h2>Keranjang Belanja</h2>

    <a href="/keranjangbelanja/beli" class="btn btn-success mb-3">Beli</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Kode Pembelian</th>
                <th>Kode Barang</th>
                <th>Jumlah Pembelian</th>
                <th>Harga per item</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->kodebarang }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</td>
                <td>
                    <a href="/keranjangbelanja/beli" class="btn btn-primary btn-sm">Beli</a>
                    <a href="/keranjangbelanja/batal/{{ $item->id }}" class="btn btn-danger btn-sm">Batal</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
