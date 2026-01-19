<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Produk::select('kategori')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('kategori')
            ->get();

        return view('kategori.index', compact('kategoris'));
    }
}
