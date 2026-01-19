@extends('layout')

@section('content')

<div class="page-container">

    <div class="page-header">
        <h2>Tambah Produk</h2>
        <a href="{{ route('produk.index') }}" class="btn-primary">← Kembali</a>
    </div>

   <div class="form-wrapper" style="padding: 25px;">


        <form action="{{ route('produk.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="input-modern" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" class="input-modern" required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="input-modern" required>
            </div>


            <button class="btn-primary" style="margin-top: 10px;">Simpan</button>
        </form>

    </div>

</div>

@endsection
