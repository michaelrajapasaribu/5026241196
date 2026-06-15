<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Kode Soal penggajian')
@section('konten')

    <section class="light-background">
        <div class="container">

            <h5 class="mb-3" style="color: var(--heading-color);">Data Penggajian</h5>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>NIP</th>
                            <th>Gaji Pokok</th>
                            <th>Potongan</th>
                            <th>Gaji Bersih</th>
                            <th>Persentase Potongan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penggajian as $pg)
                            <tr>
                                <td>{{ $pg->nip }}</td>
                                <td>{{ number_format($pg->gajipokok, 0, ',', '.') }}</td>
                                <td>{{ number_format($pg->potongan, 0, ',', '.') }}</td>
                                <td>{{ number_format($pg->gajipokok - $pg->potongan, 0, ',', '.') }}</td>
                                <td>
                                    @if ($pg->gajipokok > 0)
                                        {{ number_format(($pg->gajipokok - $pg->potongan) / $pg->gajipokok * 100, 2) }}%
                                    @else
                                        0%
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Tambah Data Button -->
            <div class="text-center">
                <a href="/eastambah" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Data
                </a>
            </div>

        </div>
    </section>

@endsection
