<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Edit Teh')
@section('konten')

    <section class="light-background">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <a href="/teh" class="btn btn-secondary mb-4">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    @foreach($teh as $t)

                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">Form Edit Data Teh</h5>
                        </div>

                        <div class="card-body">
                            <form action="/tehupdate" method="post">
                                {{ csrf_field() }}

                                <input type="hidden" name="id" value="{{ $t->kodeteh }}">

                                <div class="row mb-3">
                                    <label for="merkteh" class="col-sm-2 col-form-label">Merk Teh</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="merkteh" id="merkteh" class="form-control" maxlength="30" required value="{{ $t->merkteh }}">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="stockteh" class="col-sm-2 col-form-label">Stock Teh</label>
                                    <div class="col-sm-10">
                                        <input type="number" name="stockteh" id="stockteh" class="form-control" required value="{{ $t->stockteh }}">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="tersedia" class="col-sm-2 col-form-label">Tersedia</label>
                                    <div class="col-sm-10">
                                        <select name="tersedia" id="tersedia" class="form-select" required>
                                            <option value="Y" {{ $t->tersedia == 'Y' ? 'selected' : '' }}>Ya</option>
                                            <option value="T" {{ $t->tersedia == 'T' ? 'selected' : '' }}>Tidak</option>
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

                    @endforeach

                </div>
            </div>

        </div>
    </section>

@endsection
