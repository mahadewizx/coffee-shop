@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="fw-bold mb-0">Daftar Produk</h2>
    </div>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Produk
    </a>
</div>



{{-- SweetAlert Success --}}
@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: "success",
    title: "Berhasil!",
    text: "{{ session('success') }}",
    showConfirmButton: false,
    timer: 1700
});
</script>
@endif

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stock</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $p)
                <tr>
                    {{-- Gambar --}}
                    <td>
                        @if($p->image)
                            <img src="{{ asset('uploads/products/' . $p->image) }}"
                                 alt="{{ $p->name }}"
                                 class="rounded"
                                 style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>

                    {{-- Nama Produk --}}
                    <td class="fw-semibold">{{ $p->name }}</td>

                    {{-- Kategori --}}
                    <td>{{ $p->category->name ?? '-' }}</td>

                    {{-- Harga --}}
                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>

                    {{-- Stock --}}
                    <td>{{ $p->stock }}</td>

                    {{-- Aksi --}}
                    <td class="text-center">
                        <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <form action="{{ route('admin.products.destroy', $p->id) }}"
                              method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')

                            <button type="button" class="btn btn-danger btn-sm btn-delete">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

<div class="mt-3">
    {{ $products->links() }}
</div>

@endsection

{{-- SWEETALERT DELETE CONFIRMATION --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const deleteButtons = document.querySelectorAll(".btn-delete");

    deleteButtons.forEach(button => {
        button.addEventListener("click", function () {

            let form = button.closest("form");

            Swal.fire({
                title: "Hapus Produk?",
                text: "Produk yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Ya, hapus",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); 
                }
            });

        });
    });

});
</script>
@endpush
