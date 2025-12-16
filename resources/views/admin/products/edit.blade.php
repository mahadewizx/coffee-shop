@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')

<h2 class="fw-bold mb-4">Edit Produk</h2>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body">

        <form action="{{ route('admin.products.update', $product->id) }}" 
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Nama Produk --}}
            <div class="mb-3">
                <label class="fw-semibold">Nama Produk</label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name', $product->name) }}" 
                       class="form-control rounded-3" 
                       required>
            </div>

            {{-- Kategori --}}
            <div class="mb-3">
                <label class="fw-semibold">Kategori</label>
                <select name="category_id" class="form-select rounded-3" required>
                    <option value="">-- pilih kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                            @selected(old('category_id', $product->category_id) == $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Harga (Minimarket hanya 1 harga) --}}
            <div class="mb-3">
                <label class="fw-semibold">Harga Produk</label>
                <input type="number" 
                       name="price" 
                       class="form-control rounded-3" 
                       value="{{ old('price', $product->price) }}" 
                       required>
            </div>

            {{-- Stok --}}
            <div class="mb-3">
                <label class="fw-semibold">Stok Produk</label>
                <input type="number" 
                       name="stock" 
                       class="form-control rounded-3" 
                       value="{{ old('stock', $product->stock) }}" 
                       min="0" 
                       required>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-3">
                <label class="fw-semibold">Deskripsi</label>
                <textarea name="description" 
                          class="form-control rounded-3"
                          rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Gambar --}}
            <div class="mb-3">
                <label class="fw-semibold">Gambar Produk</label>
                <input type="file" 
                       name="image" 
                       class="form-control rounded-3">

                @if($product->image)
                    <div class="mt-3">
                        <img src="{{ asset('uploads/products/' . $product->image) }}"
                             class="rounded shadow-sm border"
                             width="120" height="120"
                             style="object-fit: cover;">
                    </div>
                @endif
            </div>

            <button class="btn btn-warning px-4 py-2">
                <i class="bi bi-arrow-repeat"></i> Update Produk
            </button>

        </form>

    </div>
</div>

@endsection
