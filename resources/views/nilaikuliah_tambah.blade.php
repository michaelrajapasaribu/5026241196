<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Tambah Nilai Kuliah')
@section('konten')

    <section class="light-background">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Form Tambah Data Nilai Kuliah</h5>
                        </div>

                        <div class="card-body">
                            <form action="/nilaikuliahstore" method="post">
                                {{ csrf_field() }}

                                <div class="row mb-3">
                                    <label for="NRP" class="col-sm-3 col-form-label">NRP</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="NRP" id="NRP" class="form-control" maxlength="6" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="NilaiAngka" class="col-sm-3 col-form-label">Nilai Angka</label>
                                    <div class="col-sm-9">
                                        <input type="number" name="NilaiAngka" id="NilaiAngka" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="SKS" class="col-sm-3 col-form-label">SKS</label>
                                    <div class="col-sm-9">
                                        <input type="number" name="SKS" id="SKS" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="offset-sm-3 col-sm-9">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Simpan Data
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="/nilaikuliah" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>

@endsection
