<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Edit Pegawai')
@section('konten')

    <section class="light-background">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <a href="/pegawai" class="btn btn-secondary mb-4">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    @foreach($pegawai as $p)

                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">Form Edit Data Pegawai</h5>
                        </div>

                        <div class="card-body">
                            <form action="/pegawai/update" method="post">
                                {{ csrf_field() }}

                                <input type="hidden" name="id" value="{{ $p->pegawai_id }}">

                                <div class="row mb-3">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="text"
                                            name="nama"
                                            id="nama"
                                            class="form-control"
                                            required
                                            value="{{ $p->pegawai_nama }}"
                                        >
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="jabatan" class="col-sm-2 col-form-label">Jabatan</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="text"
                                            name="jabatan"
                                            id="jabatan"
                                            class="form-control"
                                            required
                                            value="{{ $p->pegawai_jabatan }}"
                                        >
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="umur" class="col-sm-2 col-form-label">Umur</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="number"
                                            name="umur"
                                            id="umur"
                                            class="form-control"
                                            required
                                            value="{{ $p->pegawai_umur }}"
                                        >
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                                    <div class="col-sm-10">
                                        <textarea
                                            name="alamat"
                                            id="alamat"
                                            class="form-control"
                                            rows="4"
                                            required
                                        >{{ $p->pegawai_alamat }}</textarea>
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
