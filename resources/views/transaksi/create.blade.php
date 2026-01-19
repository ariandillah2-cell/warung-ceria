@extends('layout')

@section('content')

<div class="transaksi-container">

    <!-- KIRI -->
    <div>
        <div class="header-row">
            <h2>Transaksi Baru</h2>
            <a href="{{ route('transaksi.index') }}" class="btn-primary">⬅ Kembali</a>
        </div>

        <!-- PRODUK PER KATEGORI -->
        @foreach($produk as $namaKategori => $items)
    <h3 class="kategori-title">{{ $namaKategori }}</h3>

    <div class="produk-list">
        @foreach($items as $p)
            <div class="produk-card"
                 onclick="tambahProduk('{{ $p->id }}', '{{ $p->nama }}', {{ $p->harga }})">
                <h4>{{ $p->nama }}</h4>
                <div class="harga">
                    Rp {{ number_format($p->harga,0,',','.') }}
                </div>
            </div>
        @endforeach
    </div>
@endforeach

    </div>

    <!-- KANAN -->
    <div class="cart-section">
        <div class="cart-card">
            <h3>Keranjang</h3>

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div id="keranjangList"></div>

                <div class="cart-total">
                    <strong>Total:</strong>
                    Rp <span id="grandTotal">0</span>
                </div>

                <!-- INPUT UANG BAYAR -->
                <div style="margin-top:12px;">
                    <label><strong>Uang Bayar</strong></label>
                    <input type="text"
                           id="uangBayar"
                           placeholder="Rp 0"
                           oninput="formatBayar(this)"
                           required
                           style="width:100%; padding:8px;">
                </div>

                <!-- KEMBALIAN -->
                <div style="margin-top:10px;">
                    <label><strong>Kembalian</strong></label>
                    <input type="text"
                           id="kembalian"
                           readonly
                           style="width:100%; padding:8px; background:#f3f4f6;">
                </div>

                <!-- HIDDEN -->
                <input type="hidden" name="total_harga" id="totalInput">
                <input type="hidden" name="uang_bayar" id="uangBayarValue">
                <input type="hidden" name="kembalian" id="kembalianValue">

                <button class="btn-pay" style="margin-top:15px;">
                    💳 Bayar Transaksi
                </button>
            </form>
        </div>
    </div>

</div>

<script>
let keranjang = [];

function tambahProduk(id, nama, harga) {
    let item = keranjang.find(p => p.id == id);
    item ? item.qty++ : keranjang.push({ id, nama, harga, qty: 1 });
    renderKeranjang();
}

function renderKeranjang() {
    let wrap = document.getElementById('keranjangList');
    wrap.innerHTML = "";
    let total = 0;

    keranjang.forEach((item, i) => {
        total += item.qty * item.harga;

        wrap.innerHTML += `
        <div class="cart-row">
            <div>
                <strong>${item.nama}</strong><br>
                <small>Rp ${item.harga.toLocaleString('id-ID')}</small>
            </div>
            <div>
                <input type="hidden" name="produk_id[]" value="${item.id}">
                <input type="number" name="qty[]" value="${item.qty}" min="1"
                       oninput="ubahQty(${i}, this.value)"
                       style="width:60px;">
                <button type="button" onclick="hapus(${i})">✖</button>
            </div>
        </div>`;
    });

    document.getElementById('grandTotal').innerText =
        total.toLocaleString('id-ID');

    document.getElementById('totalInput').value = total;
    hitungKembalian();
}

function ubahQty(i, q) {
    keranjang[i].qty = parseInt(q || 1);
    renderKeranjang();
}

function hapus(i) {
    keranjang.splice(i, 1);
    renderKeranjang();
}

function formatBayar(input) {
    let angka = input.value.replace(/[^0-9]/g, '');
    let bayar = parseInt(angka || 0);

    input.value = 'Rp ' + bayar.toLocaleString('id-ID');
    document.getElementById('uangBayarValue').value = bayar;
    hitungKembalian();
}

function hitungKembalian() {
    let total = parseInt(document.getElementById('totalInput').value || 0);
    let bayar = parseInt(document.getElementById('uangBayarValue').value || 0);
    let kembali = bayar - total;

    document.getElementById('kembalian').value =
        kembali >= 0 ? 'Rp ' + kembali.toLocaleString('id-ID') : 'Uang kurang';

    document.getElementById('kembalianValue').value =
        kembali >= 0 ? kembali : 0;
}
</script>

<style>
.kategori-title {
    margin-top: 20px;
    margin-bottom: 10px;
    color: #2563eb;
}

.empty {
    color:#9ca3af;
    font-style: italic;
}
</style>

@endsection
