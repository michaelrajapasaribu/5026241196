<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Data Teh')
@section('konten')

    <section class="light-background">
        <div class="container">

            <!-- Search Form -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="mb-3" style="color: var(--heading-color);">Cari Data Teh :</h5>
                    <form action="/tehcari" method="GET">
                        <div class="d-flex gap-2">
                            <input type="text" name="cari" placeholder="Cari Teh .."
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
                            <th>Kode Teh</th>
                            <th>Merk Teh</th>
                            <th>Stock Teh</th>
                            <th>Tersedia</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teh as $t)
                            <tr>
                                <td>{{ $t->kodeteh }}</td>
                                <td>{{ $t->merkteh }}</td>
                                <td>{{ $t->stockteh }}</td>
                                <td>
                                    @if($t->tersedia == 'Y')
                                        <span class="badge bg-success">Ya</span>
                                    @else
                                        <span class="badge bg-danger">Tidak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="/tehedit/{{ $t->kodeteh }}" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="/tehhapus/{{ $t->kodeteh }}" class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center my-4">
                {{ $teh->links() }}
            </div>

            <!-- Add Button -->
            <div class="text-center">
                <a href="/tehtambah" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Teh Baru
                </a>
            </div>

        </div>
    </section>

@endsection
