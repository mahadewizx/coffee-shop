@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

<h2 class="fw-bold mb-4">Tambah Produk</h2>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Nama Produk --}}
            <div class="mb-3">
                <label class="fw-semibold">Nama Produk</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-control rounded-3" 
                    value="{{ old('name') }}" 
                    required>
            </div>

            {{-- Kategori --}}
            <div class="mb-3">
                <label class="fw-semibold">Kategori</label>
                <select name="category_id" class="form-select rounded-3" required>
                    <option value="">-- pilih kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                            @selected(old('category_id') == $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-3">
                <label class="fw-semibold">Deskripsi</label>
                <textarea name="description" class="form-control rounded-3">{{ old('description') }}</textarea>
            </div>

            {{-- Gambar Produk --}}
            <div class="mb-3">
                <label class="fw-semibold">Gambar Produk</label>
                <input type="file" name="image" class="form-control rounded-3">
            </div>

            {{-- Harga Produk --}}
            <div class="mb-3">
                <label class="fw-semibold">Harga Produk</label>
                <input 
                    type="number" 
                    name="price" 
                    class="form-control rounded-3" 
                    placeholder="Harga dalam rupiah" 
                    value="{{ old('price') }}" 
                    required>
            </div>

            {{-- Stok Produk --}}
            <div class="mb-3">
                <label class="fw-semibold">Stok Produk</label>
                <input 
                    type="number" 
                    name="stock" 
                    class="form-control rounded-3" 
                    value="{{ old('stock', 0) }}" 
                    min="0" 
                    required>
            </div>

            <button class="btn btn-primary px-4 py-2 mt-3">
                <i class="bi bi-save"></i> Simpan Produk
            </button>
        </form>

    </div>
</div>

@endsection
