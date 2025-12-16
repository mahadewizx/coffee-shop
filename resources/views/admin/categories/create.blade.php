@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')

<div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 600px;">
    <div class="card-body">

        <h2 class="fw-bold mb-4">Tambah Kategori</h2>

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name"
                       class="form-control rounded-3"
                       placeholder="Contoh: Coffee, Non-Coffee, Snack..."
                       required>
            </div>

            <button class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Simpan
            </button>

        </form>

    </div>
</div>

@endsection
