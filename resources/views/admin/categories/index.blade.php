@extends('layouts.admin')

@section('title', 'Daftar Kategori')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
     <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
    <h2 class="fw-bold">Daftar Kategori</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">

        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Kategori</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td class="fw-semibold">{{ $cat->name }}</td>

                    <td class="text-center">

                        {{-- Tombol Edit --}}
                        <a href="{{ route('admin.categories.edit', $cat->id) }}"
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        {{-- Tombol Delete SweetAlert --}}
                        <button class="btn btn-danger btn-sm btn-delete"
                                data-id="{{ $cat->id }}">
                            <i class="bi bi-trash"></i> Hapus
                        </button>

                        <form id="delete-form-{{ $cat->id }}"
                              action="{{ route('admin.categories.destroy', $cat->id) }}"
                              method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

<div class="mt-3">
    {{ $categories->links() }}
</div>

@endsection


@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const deleteButtons = document.querySelectorAll(".btn-delete");

        deleteButtons.forEach(btn => {
            btn.addEventListener("click", function () {
                const id = this.getAttribute("data-id");

                Swal.fire({
                    title: "Yakin ingin menghapus?",
                    text: "Data kategori akan dihapus secara permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            });
        });

    });
</script>
@endpush
