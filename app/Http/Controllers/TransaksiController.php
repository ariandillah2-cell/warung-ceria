<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    /**
     * RIWAYAT TRANSAKSI + FILTER
     */
    public function index(Request $request)
    {
        $filter = $request->filter ?? 'today';

        $query = DB::table('transaksi');

        if ($filter === 'today') {
            $query->whereDate('tanggal', Carbon::today());
        }
        elseif ($filter === 'week') {
            $query->whereBetween('tanggal', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
        }
        elseif ($filter === 'month') {
            $query->whereMonth('tanggal', Carbon::now()->month)
                  ->whereYear('tanggal', Carbon::now()->year);
        }
        elseif ($filter === 'range') {
            if ($request->from && $request->to) {
                $query->whereBetween('tanggal', [
                    $request->from . ' 00:00:00',
                    $request->to . ' 23:59:59'
                ]);
            }
        }

        $riwayat = $query
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('transaksi.index', compact('riwayat', 'filter'));
    }

    /**
     * FORM TAMBAH TRANSAKSI
     */
   public function create()
{
    $produk = \DB::table('produk')
        ->orderByRaw("
            CASE kategori
                WHEN 'Minuman' THEN 1
                WHEN 'Makanan' THEN 2
                WHEN 'Camilan' THEN 3
                ELSE 4
            END
        ")
        ->orderBy('harga', 'asc') // TERMURAH DULU
        ->get()
        ->groupBy('kategori');

    return view('transaksi.create', compact('produk'));
}


    /**
     * SIMPAN TRANSAKSI
     */
    public function store(Request $request)
    {
        $produkIds = $request->produk_id ?? [];
        $qtys      = $request->qty ?? [];

        if (count($produkIds) === 0) {
            return back()->with('error', 'Pilih minimal 1 produk');
        }

        $items = [];
        $total = 0;

        foreach ($produkIds as $i => $pid) {
            $qty = (int) ($qtys[$i] ?? 1);

            $produk = DB::table('produk')->where('id', $pid)->first();
            if (!$produk) continue;

            $subtotal = $produk->harga * $qty;
            $total += $subtotal;

            $items[] = [
                'produk_id' => $produk->id,
                'nama'      => $produk->nama,
                'harga'     => $produk->harga,
                'qty'       => $qty,
                'subtotal'  => $subtotal,
            ];
        }

        $uangBayar = (int) $request->uang_bayar;

        if ($uangBayar < $total) {
            return back()->with('error', 'Uang pembayaran kurang');
        }

        $id = DB::table('transaksi')->insertGetId([
            'kode'        => 'TRX-' . date('YmdHis'),
            'items'       => json_encode($items),
            'total_harga' => $total,
            'uang_bayar'  => $uangBayar,
            'kembalian'   => $uangBayar - $total,
            'tanggal'     => now(),
            'status'      => 'lunas',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()
            ->route('transaksi.show', $id)
            ->with('success', '✅ Transaksi berhasil');
    }

    /**
     * DETAIL / STRUK
     */
    public function show($id)
    {
        $transaksi = DB::table('transaksi')->where('id', $id)->first();
        abort_if(!$transaksi, 404);

        $items = json_decode($transaksi->items, true);

        return view('transaksi.detail', compact('transaksi', 'items'));
    }

    /**
     * PDF STRUK (THERMAL 80mm)
     */
    public function pdf($id)
    {
        $transaksi = DB::table('transaksi')->where('id', $id)->first();
        abort_if(!$transaksi, 404);

        $items = json_decode($transaksi->items, true);

        $pdf = Pdf::loadView('transaksi.struk_pdf', compact('transaksi', 'items'))
            ->setPaper([0, 0, 302.36, 1000], 'portrait'); // ✅ 80mm thermal

        return $pdf->download('struk-' . $transaksi->kode . '.pdf');
    }
}
