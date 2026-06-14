<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Data Nilai Kuliah')
@section('konten')

    <section class="light-background">
        <div class="container">

            <h5 class="mb-3" style="color: var(--heading-color);">Data Nilai Kuliah</h5>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>NRP</th>
                            <th>Nilai Angka</th>
                            <th>SKS</th>
                            <th>Nilai Huruf</th>
                            <th>Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($nilaikuliah as $nk)
                            <tr>
                                <td>{{ $nk->id }}</td>
                                <td>{{ $nk->NRP }}</td>
                                <td>{{ $nk->NilaiAngka }}</td>
                                <td>{{ $nk->SKS }}</td>
                                <td>
                                    @if ($nk->NilaiAngka >= 81)
                                        <span class="badge bg-success">A</span>
                                    @elseif ($nk->NilaiAngka >= 61)
                                        <span class="badge bg-primary">B</span>
                                    @elseif ($nk->NilaiAngka >= 41)
                                        <span class="badge bg-warning text-dark">C</span>
                                    @else
                                        <span class="badge bg-danger">D</span>
                                    @endif
                                </td>
                                <td>{{ $nk->NilaiAngka * $nk->SKS }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center my-4">
                {{ $nilaikuliah->links() }}
            </div>

            <!-- Tambah Data Button -->
            <div class="text-center">
                <a href="/nilaikuliahtambah" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Data
                </a>
            </div>

        </div>
    </section>

@endsection
