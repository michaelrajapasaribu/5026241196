<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Form Pembelian')
@section('konten')

    <section class="light-background">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-6">

                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Form Pembelian Barang</h5>
                        </div>

                        <div class="card-body">
                            <form action="/keranjangstore" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="KodeBarang" class="form-label">Pilih Barang</label>
                                    <select class="form-select" id="KodeBarang" name="KodeBarang" required onchange="setHarga()">
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($barang as $b)
                                            <option value="{{ $b->ID }}" data-harga="{{ $b->Harga }}">
                                                {{ $b->NamaBarang }} - Rp {{ number_format($b->Harga, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="Jumlah" class="form-label">Jumlah Pembelian</label>
                                    <input type="number" class="form-control" id="Jumlah" name="Jumlah" min="1" required>
                                </div>

                                <div class="mb-3">
                                    <label for="Harga" class="form-label">Harga per Item</label>
                                    <input type="number" class="form-control" id="Harga" name="Harga" readonly>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-save"></i> Simpan
                                    </button>
                                    <a href="/keranjangbelanja" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <script>
    function setHarga() {
        var select = document.getElementById('KodeBarang');
        var harga = select.options[select.selectedIndex].getAttribute('data-harga');
        document.getElementById('Harga').value = harga;
    }
    </script>

@endsection
