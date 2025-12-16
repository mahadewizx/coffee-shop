@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 600px;">
    <div class="card-body">

        <h2 class="fw-bold mb-4">Edit Kategori</h2>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name"
                       value="{{ $category->name }}"
                       class="form-control rounded-3"
                       required>
            </div>

            <button class="btn btn-warning text-white">
                <i class="bi bi-pencil-square"></i> Update
            </button>

        </form>

    </div>
</div>

@endsection
