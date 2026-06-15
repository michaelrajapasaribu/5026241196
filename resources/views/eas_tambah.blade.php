<!-- Menghubungkan dengan view template -->
@extends('template')

@section('title', 'Kode Soal penggajian')
@section('konten')

    <section class="light-background">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Form Tambah Data Penggajian</h5>
                        </div>

                        <div class="card-body">
                            <form action="/easstore" method="post" onsubmit="return validasiForm()">
                                {{ csrf_field() }}

                                <div class="row mb-3">
                                    <label for="nip" class="col-sm-3 col-form-label">NIP</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="nip" id="nip" class="form-control" maxlength="8" required>
                                        <div id="nipError" class="text-danger" style="display:none;"></div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="gajipokok" class="col-sm-3 col-form-label">Gaji Pokok</label>
                                    <div class="col-sm-9">
                                        <input type="number" name="gajipokok" id="gajipokok" class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="potongan" class="col-sm-3 col-form-label">Potongan</label>
                                    <div class="col-sm-9">
                                        <input type="number" name="potongan" id="potongan" class="form-control" required>
                                        <div id="potonganError" class="text-danger" style="display:none;"></div>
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
                        <a href="/eas" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <script>
        // Daftar NIP yang sudah ada di database
        var existingNips = @json($existingNips);

        function validasiForm() {
            var nip = document.getElementById('nip').value;
            var gajipokok = parseInt(document.getElementById('gajipokok').value);
            var potongan = parseInt(document.getElementById('potongan').value);
            var valid = true;

            // Reset error messages
            document.getElementById('nipError').style.display = 'none';
            document.getElementById('potonganError').style.display = 'none';

            // Validasi NIP harus unik
            if (existingNips.includes(nip)) {
                document.getElementById('nipError').innerText = 'NIP "' + nip + '" sudah ada di tabel. NIP harus unik!';
                document.getElementById('nipError').style.display = 'block';
                valid = false;
            }

            // Validasi Potongan < (Gaji Pokok * 30%)
            var batasPotongan = gajipokok * 0.3;
            if (potongan >= batasPotongan) {
                document.getElementById('potonganError').innerText = 'Potongan harus kurang dari 30% Gaji Pokok (< ' + batasPotongan + ')';
                document.getElementById('potonganError').style.display = 'block';
                valid = false;
            }

            return valid;
        }
    </script>

@endsection
