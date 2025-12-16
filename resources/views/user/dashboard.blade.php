@extends('layouts.user')
@section('title', 'Dashboard')

@section('content')

{{-- SWEET ALERT --}}
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    timer: 1500,
    showConfirmButton: false
});
</script>
@endif

<div class="row">
{{-- ================= SEARCH ================= --}}
<div class="col-12 mb-3">
    <input type="text"
           id="searchInput"
           class="form-control"
           placeholder="🔍 Cari produk...">
</div>

{{-- ================= KATEGORI ================= --}}
<div class="col-12 mb-3 text-center">
    <div class="btn-group flex-wrap">
        <button class="btn btn-outline-primary active category-btn" data-category="all">
            Semua
        </button>
        @foreach($categories as $cat)
            <button class="btn btn-outline-primary category-btn"
                    data-category="{{ $cat->id }}">
                {{ $cat->name }}
            </button>
        @endforeach
    </div>
</div>

{{-- ================= PRODUK ================= --}}
<div class="col-md-8">
    <div class="row g-3">
        @foreach($categories as $cat)
            @foreach($cat->products as $product)
            <div class="col-6 col-md-3 product-item"
                 data-category="{{ $product->category_id }}">

                <div class="card h-100">
                    <img src="{{ $product->image
                        ? asset('uploads/products/'.$product->image)
                        : 'https://via.placeholder.com/300' }}">

                    <div class="card-body d-flex flex-column">
                        <h6 class="text-truncate">{{ $product->name }}</h6>
                        <span class="fw-bold text-danger">
                            Rp {{ number_format($product->price) }}
                        </span>

                        <form action="{{ route('user.cart.store') }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="qty" value="1">
                            <button class="btn btn-primary w-100"
                                {{ $product->stock == 0 ? 'disabled' : '' }}>
                                🛒 Tambah
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            @endforeach
        @endforeach
    </div>
</div>

{{-- ================= CART / CHECKOUT ================= --}}
@if($cartItems->count())
<div class="col-md-4">
    <div class="card shadow-lg h-100">
        <div class="card-body">

            {{-- ===== CART VIEW ===== --}}
            <div id="cartBox">
                <h5 class="mb-3">🧾 Keranjang</h5>

                @foreach($cartItems as $item)
                <div class="border-bottom mb-2 pb-2">
                    <strong>{{ $item->product->name }}</strong>

                    <div class="d-flex align-items-center gap-2 mt-2">

                        {{-- MINUS --}}
                        <form action="{{ route('user.cart.update', $item->id) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="qty" value="{{ $item->qty - 1 }}">
                            <button class="btn btn-sm btn-outline-secondary"
                                {{ $item->qty <= 1 ? 'disabled' : '' }}>−</button>
                        </form>

                        <span class="fw-bold">{{ $item->qty }}</span>

                        {{-- PLUS --}}
                        <form action="{{ route('user.cart.update', $item->id) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="qty" value="{{ $item->qty + 1 }}">
                            <button class="btn btn-sm btn-outline-secondary">+</button>
                        </form>
                          {{-- DELETE --}}
    <form action="{{ route('user.cart.destroy', $item->id) }}"
          method="POST"
          class="ms-auto delete-form">
        @csrf
        @method('DELETE')
        <button type="button"
                class="btn btn-sm btn-outline-danger btn-delete">
            🗑
        </button>
    </form>
                    </div>

                    <small class="text-muted">
                        Rp {{ number_format($item->qty * $item->product->price) }}
                    </small>
                </div>
                @endforeach

                <hr>

                <div class="fw-bold mb-2">
                    Total: Rp {{ number_format($total) }}
                </div>

                <button class="btn btn-success w-100"
                        onclick="showCheckout()">
                    💳 Proses Pembayaran
                </button>
            </div>

            {{-- ===== CHECKOUT VIEW ===== --}}
            <div id="checkoutBox" style="display:none;">
                <h5 class="mb-3">💳 Checkout</h5>

                <form action="{{ route('user.checkout.store') }}" method="POST">
                    @csrf

                    <div class="mb-2">
                        <label class="small">Nama</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ Auth::user()->name }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="small">Alamat</label>
                        <textarea name="address"
                                  class="form-control"
                                  required>{{ $profile->address ?? '' }}</textarea>
                    </div>

                    <div class="mb-2">
                        <label class="small">No HP</label>
                        <input type="text" name="phone"
                               class="form-control"
                               value="{{ $profile->phone ?? '' }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="small">Metode Pembayaran</label>
                        <select name="payment_method"
                                id="paymentMethod"
                                class="form-control" required>
                            <option value="">Pilih</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>

                    <div id="cashBox" class="mb-2" style="display:none;">
                        <label class="small">Uang Diterima</label>
                        <input type="number" name="cash_amount"
                               class="form-control"
                               min="{{ $total }}"
                               value="{{ $total }}">
                    </div>

                    <button class="btn btn-primary w-100 mt-2">
                        Bayar Sekarang
                    </button>

                    <button type="button"
                            class="btn btn-link w-100 mt-1"
                            onclick="hideCheckout()">
                        ← Kembali ke Keranjang
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endif

</div>

{{-- ================= SCRIPT ================= --}}
<script>
const searchInput = document.getElementById('searchInput');
const categoryButtons = document.querySelectorAll('.category-btn');
const products = document.querySelectorAll('.product-item');

let activeCategory = 'all';

// FILTER KATEGORI
categoryButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        categoryButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        activeCategory = btn.dataset.category;
        filterProducts();
    });
});

// SEARCH PRODUK
searchInput.addEventListener('input', () => {
    filterProducts();
});

// FUNGSI FILTER UTAMA
function filterProducts() {
    const keyword = searchInput.value.toLowerCase();

    products.forEach(product => {
        const name = product.querySelector('h6').innerText.toLowerCase();
        const category = product.dataset.category;

        const matchCategory =
            activeCategory === 'all' || category === activeCategory;

        const matchSearch =
            name.includes(keyword);

        product.style.display =
            matchCategory && matchSearch ? 'block' : 'none';
    });
}
</script>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');

        Swal.fire({
            title: 'Hapus item?',
            text: 'Produk akan dihapus dari keranjang',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>


@endsection
