@extends('layout')

@section('content')

<div class="page-container">

    <!-- STRUK -->
    <div class="struk-wrapper" id="printArea">
        <div class="center">
            <h3>WARUNG CERIA</h3>
            <p>Jl. Dalanan Bypass No. 21</p>
            <p>Telp: 0856-0482-7973</p>
        </div>

        <hr>

        <p>Kode : {{ $transaksi->kode }}</p>
        <p>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}</p>

        <hr>

        <table class="struk-table">
            @foreach($items as $item)
                <tr>
                    <td colspan="3">{{ $item['nama'] }}</td>
                </tr>
                <tr>
                    <td>{{ $item['qty'] }} x</td>
                    <td>Rp {{ number_format($item['harga'],0,',','.') }}</td>
                    <td class="right">
                        Rp {{ number_format($item['subtotal'],0,',','.') }}
                    </td>
                </tr>
            @endforeach
        </table>

        <hr>

        <table class="struk-total">
            <tr>
                <td>Total</td>
                <td class="right">Rp {{ number_format($transaksi->total_harga,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Bayar</td>
                <td class="right">Rp {{ number_format($transaksi->uang_bayar,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td class="right">Rp {{ number_format($transaksi->kembalian,0,',','.') }}</td>
            </tr>
        </table>

        <hr>

        <p class="center">Terima kasih 🙏</p>
        <p class="center">Barang yang sudah dibeli</p>
        <p class="center">tidak dapat dikembalikan</p>
    </div>

    <!-- TOMBOL -->
    <div class="button-area no-print">
        <button onclick="window.print()" class="btn btn-print">
            🖨 Print
        </button>

        <a href="{{ route('transaksi.pdf', $transaksi->id) }}" class="btn btn-pdf">
            📄 PDF
        </a>

        <a href="{{ route('transaksi.index') }}" class="btn btn-back">
            ⬅ Kembali
        </a>
    </div>

</div>

<style>
/* LAYOUT */
.page-container {
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* STRUK */
.struk-wrapper {
    width: 80mm;
    font-family: monospace;
    font-size: 13px;
    background: #fff;
    padding: 10px;
    border: 1px dashed #999;
}

.center {
    text-align: center;
}

.right {
    text-align: right;
}

table {
    width: 100%;
}

td {
    padding: 2px 0;
}

/* TOMBOL */
.button-area {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}

.btn {
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
    color: #fff;
    border: none;
    cursor: pointer;
}

.btn-print {
    background: #0d6efd;
}

.btn-pdf {
    background: #198754;
}

.btn-back {
    background: #6c757d;
}

.btn:hover {
    opacity: 0.85;
}

/* PRINT MODE */
@media print {
    body * {
        visibility: hidden;
    }

    #printArea, #printArea * {
        visibility: visible;
    }

    #printArea {
        position: absolute;
        left: 0;
        top: 0;
    }

    .no-print {
        display: none !important;
    }
}
</style>

@endsection
