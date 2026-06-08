@extends('template')

@section('title', 'Beli Barang')
@section('konten')
<div class="container py-5">
    <h2>Form Beli Barang</h2>

    <form action="/keranjangbelanja/store" method="post">
        {{ csrf_field() }}

        <div class="mb-3">
            <label for="kodebarang" class="form-label">Kode Barang</label>
            <input type="text" name="kodebarang" id="kodebarang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="text" name="jumlah" id="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="text" name="harga" id="harga" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/keranjangbelanja" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
