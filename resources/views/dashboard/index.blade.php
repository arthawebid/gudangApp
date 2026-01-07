<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - GudangApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

@include('layouts.navbar')

<div class="container mt-4">
    <h4>Dashboard Pengolahan Data Gudang</h4>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h6>Total Barang</h6>
                    <h3>{{ $totalBarang }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h6>Total Gudang</h6>
                    <h3>{{ $totalGudang }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h6>Barang Masuk</h6>
                    <h3>{{ $barangMasuk }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <h6>Barang Keluar</h6>
                    <h3>{{ $barangKeluar }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
