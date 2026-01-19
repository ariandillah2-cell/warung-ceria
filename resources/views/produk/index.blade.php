@extends('layout')

@section('content')

<div class="page-container">

    <div class="page-header">
        <h2>Data Produk</h2>

        {{-- Tombol Tambah --}}
        <a href="{{ route('produk.create') }}" class="btn-primary">+ Tambah Produk</a>
    </div>

    {{-- Table Produk --}}
    <div class="table-wrapper">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td>{{ number_format($p->harga, 0, ',', '.') }}</td>
                   <td style="display: flex; gap: 10px; justify-content: center; align-items: center;">
    <a href="{{ route('produk.edit', $p->id) }}" class="btn-edit">Edit</a>

    <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="form-delete">
        @csrf
        @method('DELETE')
        <button type="button" class="btn-delete" onclick="confirmDelete(this)">Hapus</button>
    </form>
</td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada produk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- Toast & Konfirmasi Hapus --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Toast notifikasi sukses
    @if(session('success'))
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
    @endif

    // Konfirmasi hapus
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if(result.isConfirmed){
                    button.closest('form').submit();
                }
            });
        });
    });
});
</script>

@endsection
