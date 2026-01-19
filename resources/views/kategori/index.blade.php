@extends('layout')

@section('content')

<h1>Kategori</h1>

<div class="table">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Produk</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($kategoris as $i => $k)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $k->kategori }}</td>
                <td>{{ $k->jumlah }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
