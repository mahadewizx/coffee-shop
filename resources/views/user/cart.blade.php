@extends('layouts.user')

@section('content')
<div class="container mt-5">

    <h3 class="mb-4">🛒 Keranjang Belanja</h3>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($cartItems->isEmpty())
        <div class="alert alert-info text-center">
            Keranjang kosong. <a href="{{ route('user.dashboard') }}" class="text-decoration-underline">Belanja sekarang</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach ($cartItems as $item)
                    <div class="card mb-3 shadow-sm border-0 rounded-4">
                        <div class="row g-0 align-items-center p-3">
                            {{-- Gambar produk --}}
                            <div class="col-4 col-md-3">
                                <img src="{{ $item->product->image ? asset('uploads/products/'.$item->product->image) : 'https://via.placeholder.com/150x150?text=No+Image' }}" 
                                     class="img-fluid rounded-3" alt="{{ $item->product->name }}">
                            </div>

                            <div class="col-8 col-md-9">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="mb-1">{{ $item->product->name }}</h5>
                                    <form action="{{ route('user.cart.destroy', $item->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="mb-2 text-muted">
                                    Size: <span class="badge bg-secondary">{{ $item->size }}</span>
                                </div>

                                <div class="mb-2 fw-bold text-primary">
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                </div>

                                {{-- Update quantity --}}
                                <form action="{{ route('user.cart.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" 
                                           name="qty" 
                                           class="form-control w-25" 
                                           value="{{ $item->qty }}" 
                                           min="1" 
                                           max="{{ $item->product->stock }}"
                                           oninput="checkStock(this, {{ $item->product->stock }})">
                                    <button class="btn btn-sm btn-success">Update</button>
                                </form>
                                <small class="text-danger" id="stock-alert-{{ $item->id }}"></small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary & Checkout --}}
            <div class="col-lg-4">
                <div class="card shadow-sm rounded-4 p-4">
                    <h5 class="mb-3">Ringkasan Belanja</h5>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Barang
                            <span>{{ $cartItems->sum('qty') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Harga
                            <span class="fw-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </li>
                    </ul>
                    <a href="{{ route('user.checkout') }}" class="btn btn-lg btn-success w-100 fw-bold">
                        <i class="bi bi-bag-check me-2"></i> Checkout
                    </a>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left me-2"></i> Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Optional: CSS tambahan --}}
<style>
.card img {
    object-fit: cover;
    height: 100%;
}
.btn-sm {
    border-radius: 8px;
}
.card.shadow-sm {
    transition: transform 0.2s, box-shadow 0.2s;
}
.card.shadow-sm:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
</style>

{{-- JS validasi stok --}}
<script>
function checkStock(input, maxStock) {
    const alertEl = input.closest('form').querySelector('small');
    if (parseInt(input.value) > maxStock) {
        alertEl.textContent = 'Jumlah melebihi stok tersedia (' + maxStock + ')';
        input.value = maxStock;
    } else {
        alertEl.textContent = '';
    }
}
</script>
@endsection
