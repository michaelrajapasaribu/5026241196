<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tab Dasar - Bootstrap</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body class="container py-4">

    <h5 class="mb-3">Toggleable Tabs</h5>

    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#home">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#makanan">Makanan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#snack">Snack</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#minuman">Minuman</a>
        </li>
    </ul>

    <div class="tab-content border border-top-0 p-3 bg-white">

        <div class="tab-pane active" id="home">
            <h5>Selamat Datang!</h5>
            <p>Ini adalah halaman <strong>Home</strong>. Di sini Anda bisa melihat ringkasan informasi terbaru.</p>
            <div class="row mt-3">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Total Pengguna</h6>
                            <h2 class="card-text">1,284</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Transaksi Hari Ini</h6>
                            <h2 class="card-text">342</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Pendapatan</h6>
                            <h2 class="card-text">Rp 5,2jt</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane" id="makanan">
            <h5>Menu Makanan </h5>
            <p>Pilihan menu makanan tersedia setiap hari pukul 07.00 – 21.00.</p>
            <table class="table table-bordered table-hover mt-2">
                <thead class="thead-dark">
                    <tr>
                        <th></th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Nasi Goreng Spesial</td>
                        <td>Rp 25.000</td>
                        <td><span class="badge badge-success">Tersedia</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Mie Ayam Bakso</td>
                        <td>Rp 20.000</td>
                        <td><span class="badge badge-success">Tersedia</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Ayam Bakar Madu</td>
                        <td>Rp 35.000</td>
                        <td><span class="badge badge-warning">Terbatas</span></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Soto Ayam Lamongan</td>
                        <td>Rp 18.000</td>
                        <td><span class="badge badge-danger">Habis</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="tab-pane" id="snack">
            <h5>Menu Snack</h5>
            <p>Tersedia pilihan camilan dan untuk menemani aktivitas Anda.</p>
            <div class="row mt-2">
                <div class="col-md-6">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Pisang Goreng Crispy <span class="badge badge-primary badge-pill">Rp 8.000</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Tahu Bakso <span class="badge badge-primary badge-pill">Rp 10.000</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Cireng Bumbu Rujak <span class="badge badge-primary badge-pill">Rp 7.000</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="tab-pane" id="minuman">
            <h5>Menu Minuman</h5>
            <p>Tersedia pilihan minuman segar untuk menemani aktivitas Anda.</p>
            <div class="row mt-2">
                <div class="col-md-6">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Matcha Espresso <span class="badge badge-primary badge-pill">15.000</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Matcha Latte <span class="badge badge-primary badge-pill">15.000</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Americano <span class="badge badge-primary badge-pill"> 17.000</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
