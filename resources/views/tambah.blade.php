<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Tambah Pegawai')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')

    <section class="light-background">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Form Tambah Data Pegawai</h5>
                        </div>

                        <div class="card-body">
                            <form action="/pegawaistore" method="post">
                                {{ csrf_field() }}

                                <div class="row mb-3">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="nama" id="nama" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="jabatan" class="col-sm-2 col-form-label">Jabatan</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="jabatan" id="jabatan" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="umur" class="col-sm-2 col-form-label">Umur</label>
                                    <div class="col-sm-10">
                                        <input type="number" name="umur" id="umur" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                                    <div class="col-sm-10">
                                        <textarea name="alamat" id="alamat" class="form-control" rows="4" required></textarea>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="offset-sm-2 col-sm-10">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Simpan Data
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="/pegawai" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>

@endsection
