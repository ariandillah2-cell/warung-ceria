<!DOCTYPE html>
<html>
<head>
    <title>Kasir Offline</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="p-4">

    <div class="container">
        <h3 class="mb-4">Aplikasi Kasir </h3>

        <div class="card">
            <div class="card-body">

                <div class="mb-3">
                    <label>Nama Barang</label>
                    <input type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" class="form-control">
                </div>

                <button class="btn btn-primary">Tambah</button>
            </div>
        </div>

    </div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
