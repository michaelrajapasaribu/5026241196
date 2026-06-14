<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Keranjang Belanja')
@section('konten')

    <section class="light-background">
        <div class="container">

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode Pembelian</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Pembelian</th>
                            <th>Harga per Item</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($keranjang as $item)
                            <tr>
                                <td>{{ $item->ID }}</td>
                                <td>{{ $item->NamaBarang }}</td>
                                <td>{{ $item->Jumlah }}</td>
                                <td>Rp {{ number_format($item->Harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->Jumlah * $item->Harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="/keranjangbatal/{{ $item->ID }}" class="btn btn-danger btn-sm" onclick="return confirm('Yakin dihapus?')">Batal</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Keranjang kosong</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Add Button -->
            <div class="text-center">
                <a href="/keranjangbeli" class="btn btn-primary">
                    <i class="bi bi-cart-plus"></i> Beli
                </a>
            </div>

        </div>
    </section>

@endsection
