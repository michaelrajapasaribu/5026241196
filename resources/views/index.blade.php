<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Data Pegawai')
@section('konten')

    <section class="light-background">
        <div class="container">

            <!-- Search Form -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="mb-3" style="color: var(--heading-color);">Cari Data Pegawai :</h5>
                    <form action="/pegawaicari" method="GET">
                        <div class="d-flex gap-2">
                            <input type="text" name="cari" placeholder="Cari Pegawai .."
                                class="form-control" style="max-width: 400px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Umur</th>
                            <th>Alamat</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pegawai as $p)
                            <tr>
                                <td>{{ $p->pegawai_nama }}</td>
                                <td>{{ $p->pegawai_jabatan }}</td>
                                <td>{{ $p->pegawai_umur }}</td>
                                <td>{{ $p->pegawai_alamat }}</td>
                                <td>
                                    <a href="/pegawaiedit/{{ $p->pegawai_id }}" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="/pegawaihapus/{{ $p->pegawai_id }}" class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center my-4">
                {{ $pegawai->links() }}
            </div>

            <!-- Add Button -->
            <div class="text-center">
                <a href="/pegawaitambah" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Pegawai Baru
                </a>
            </div>

        </div>
    </section>

@endsection
