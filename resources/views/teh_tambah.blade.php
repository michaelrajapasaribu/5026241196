<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Tambah Teh')
@section('konten')

    <section class="light-background">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Form Tambah Data Teh</h5>
                        </div>

                        <div class="card-body">
                            <form action="/tehstore" method="post">
                                {{ csrf_field() }}

                                <div class="row mb-3">
                                    <label for="merkteh" class="col-sm-2 col-form-label">Merk Teh</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="merkteh" id="merkteh" class="form-control" maxlength="30" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="stockteh" class="col-sm-2 col-form-label">Stock Teh</label>
                                    <div class="col-sm-10">
                                        <input type="number" name="stockteh" id="stockteh" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="tersedia" class="col-sm-2 col-form-label">Tersedia</label>
                                    <div class="col-sm-10">
                                        <select name="tersedia" id="tersedia" class="form-select" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Y">Ya</option>
                                            <option value="T">Tidak</option>
                                        </select>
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
                        <a href="/teh" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>

@endsection
