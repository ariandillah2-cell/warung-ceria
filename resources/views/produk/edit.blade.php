@extends('layout')

@section('content')

<div class="page-container">

    <div class="page-header">
        <h2>Edit Produk</h2>
        <a href="{{ route('produk.index') }}" class="btn-primary">← Kembali</a>
    </div>

    <div class="table-wrapper" style="padding: 25px; height:auto;">

        <form action="{{ route('produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="input-modern" value="{{ $produk->nama }}" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" class="input-modern" value="{{ $produk->kategori }}" required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="input-modern" value="{{ $produk->harga }}" required>
            </div>

            <button class="btn-primary" style="margin-top: 10px;">Update</button>
        </form>

    </div>

</div>

@endsection
