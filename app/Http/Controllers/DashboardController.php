<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   public function index()
{
    $totalProduk = DB::table('produk')->count();

    $totalKategori = DB::table('produk')
        ->distinct()
        ->count('kategori');

    $totalTransaksi = DB::table('transaksi')->count();

    $pendapatanHariIni = DB::table('transaksi')
        ->whereDate('created_at', date('Y-m-d'))
        ->sum('total_harga'); // ⬅️ SESUAI KOLOM

    return view('dashboard', compact(
        'totalProduk',
        'totalKategori',
        'totalTransaksi',
        'pendapatanHariIni'
    ));
}

}
