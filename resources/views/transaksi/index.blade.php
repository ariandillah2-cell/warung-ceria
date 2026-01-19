@extends('layout')

@section('content')

<div class="page-container">

    <!-- HEADER -->
    <div class="page-header">
        <h2>Riwayat Transaksi</h2>
        <a href="{{ route('transaksi.create') }}" class="btn-primary">
            + Tambah Transaksi
        </a>
    </div>

    <!-- FILTER -->
    <form method="GET" class="filter-box">
        <button name="filter" value="today"
            class="btn {{ ($filter ?? 'today') == 'today' ? 'btn-active' : '' }}">
            Hari Ini
        </button>

        <button name="filter" value="week"
            class="btn {{ ($filter ?? '') == 'week' ? 'btn-active' : '' }}">
            Minggu Ini
        </button>

        <button name="filter" value="month"
            class="btn {{ ($filter ?? '') == 'month' ? 'btn-active' : '' }}">
            Bulan Ini
        </button>

        <input type="date" name="from" value="{{ request('from') }}">
        <input type="date" name="to" value="{{ request('to') }}">

        <button name="filter" value="range" class="btn btn-dark">
            🔍 Filter
        </button>
    </form>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="table-wrapper">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                @forelse($riwayat as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->kode }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            Rp {{ number_format($r->total_harga,0,',','.') }}
                        </td>
                        <td>
                            <a href="{{ route('transaksi.show', $r->id) }}"
                               class="btn-detail">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Tidak ada transaksi
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

<style>
/* FILTER */
.filter-box {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin: 15px 0;
}

.filter-box input[type="date"] {
    padding: 6px 8px;
    border-radius: 6px;
    border: 1px solid #ddd;
}

.btn {
    padding: 7px 12px;
    border-radius: 6px;
    border: none;
    background: #e5e7eb;
    color: #111;
    cursor: pointer;
    font-weight: 600;
}

.btn-dark {
    background: #111827;
    color: #fff;
}

.btn-active {
    background: #2563eb;
    color: #fff;
}

.btn:hover {
    opacity: 0.85;
}

/* ALERT */
.alert-success {
    background:#d1fae5;
    color:#065f46;
    padding:12px;
    border-radius:8px;
    margin:15px 0;
    font-weight:600;
}

.alert-error {
    background:#fee2e2;
    color:#7f1d1d;
    padding:12px;
    border-radius:8px;
    margin:15px 0;
    font-weight:600;
}

/* TABLE */
.table-wrapper {
    margin-top: 10px;
}

.table-modern {
    width: 100%;
    border-collapse: collapse;
}

.table-modern th {
    background: #f3f4f6;
    text-align: left;
    padding: 12px;
}

.table-modern td {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
}

.btn-detail {
    padding: 6px 12px;
    background: #2563eb;
    color: white;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
}

.btn-detail:hover {
    background: #1d4ed8;
}

.empty {
    text-align: center;
    padding: 20px;
    color: #6b7280;
}
</style>

@endsection
