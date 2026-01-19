@extends('layout')

@section('content')

<h1 style="margin-bottom: 20px;">Dashboard</h1>

<div class="cards-container">

    <div class="card">
        <h3>Total Produk</h3>
        <p>{{ $totalProduk }}</p>
    </div>

    <div class="card">
        <h3>Total Kategori</h3>
        <p>{{ $totalKategori }}</p>
    </div>

    <div class="card">
        <h3>Total Transaksi</h3>
        <p>{{ $totalTransaksi }}</p>
    </div>

    <div class="card">
        <h3>Pendapatan Hari Ini</h3>
        <p>Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
    </div>

</div>

@endsection
