<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
        }
        .wrapper {
            width: 280px;
            margin: auto;
        }
        .center {
            text-align: center;
        }
        table {
            width: 100%;
        }
        td {
            padding: 2px 0;
        }
        .right {
            text-align: right;
        }
        hr {
            border: none;
            border-top: 1px dashed #000;
        }
    </style>
</head>
<body>

<div class="wrapper">

    <div class="center">
        <h3>WARUNG CERIA</h3>
        <p>Jl. Dalanan Bypass No. 21</p>
        <p>Telp: 0856-0482-7973 </p>
        <hr>
        <p>Kode : {{ $transaksi->kode }}</p>
        <p>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}</p>
        <hr>
    </div>

    <table>
        @foreach($items as $item)
        <tr>
            <td colspan="3">{{ $item['nama'] }}</td>
        </tr>
        <tr>
            <td>{{ $item['qty'] }} x</td>
            <td>Rp {{ number_format($item['harga']) }}</td>
            <td class="right">Rp {{ number_format($item['subtotal']) }}</td>
        </tr>
        @endforeach
    </table>

    <hr>

    <table>
        <tr>
            <td>Total</td>
            <td class="right">Rp {{ number_format($transaksi->total_harga) }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="right">Rp {{ number_format($transaksi->uang_bayar) }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="right">Rp {{ number_format($transaksi->kembalian) }}</td>
        </tr>
    </table>

    <hr>

    <p class="center">Terima kasih 🙏</p>
    <p class="center">Barang yang sudah dibeli</p>
    <p class="center">tidak dapat dikembalikan</p>

</div>

</body>
</html>
