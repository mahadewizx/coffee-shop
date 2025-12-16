@extends('layouts.user')

@section('content')
<div class="container" style="max-width: 900px">
    <h3 class="mb-3">Checkout</h3>

    {{-- LIST PRODUK DI CART --}}
    @foreach ($cart as $item)
        <div class="card p-3 mb-2 d-flex align-items-center" data-stock="{{ $item->product->stock }}">
            <div class="d-flex justify-content-between align-items-center w-100">
                <div>
                    <strong>{{ $item->product->name }} ({{ $item->size }})</strong>
                    <p>Harga: Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                </div>
                <div class="d-flex align-items-center">
                    {{-- FORM UPDATE QTY --}}
                    <form action="{{ route('user.checkout.updateCartItem', $item->id) }}" method="POST" class="d-flex align-items-center">
                        @csrf
                        @method('PUT')
                        <button type="submit" name="qty" value="{{ $item->qty - 1 }}" class="btn btn-sm btn-outline-secondary me-1" {{ $item->qty <= 1 ? 'disabled' : '' }}>-</button>
                        <input type="text" value="{{ $item->qty }}" class="form-control form-control-sm text-center me-1" style="width: 50px;" readonly>
                        <button type="submit" name="qty" value="{{ $item->qty + 1 }}" class="btn btn-sm btn-outline-secondary btn-increase" {{ $item->qty >= $item->product->stock ? 'disabled' : '' }}>+</button>
                    </form>

                    {{-- FORM HAPUS --}}
                    <form action="{{ route('user.checkout.removeCartItem', $item->id) }}" method="POST" class="ms-2">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">x</button>
                    </form>
                </div>
            </div>
            <p class="mt-2">Total: Rp {{ number_format($item->qty * $item->product->price, 0, ',', '.') }}</p>
        </div>
    @endforeach

    <h4 class="mt-3">
        Total Pembayaran: 
        <strong class="text-success">Rp {{ number_format($total, 0, ',', '.') }}</strong>
    </h4>

    <hr>

    {{-- FORM CHECKOUT --}}
    <form action="{{ route('user.checkout.store') }}" method="POST">
        @csrf
        @php $profile = Auth::user()->profile ?? null; @endphp

        {{-- Nama Penerima --}}
        <div class="mb-2">
            <label>Nama Penerima</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
        </div>

        {{-- Alamat Lengkap --}}
        <div class="mb-2">
            <label>Alamat Lengkap</label>
            <textarea name="address" class="form-control" required>{{ old('address', $profile->address ?? '') }}</textarea>
        </div>

        {{-- Nomor Telepon --}}
        <div class="mb-2">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile->phone ?? '') }}" minlength="10" required>
        </div>

        {{-- Metode Pembayaran --}}
        <div class="mb-3">
            <label>Metode Pembayaran</label>
            <select name="payment_method" id="payment-method" class="form-control" required>
                <option value="">-- Pilih Metode --</option>
                {{-- <option value="transfer">Transfer Bank</option>
                <option value="qr">QR Code</option> --}}
                <option value="cash">Cash</option>
            </select>
        </div>

        {{-- TRANSFER BANK --}}
        {{-- <div id="bank-box" class="p-3 border rounded mb-3" style="display:none;">
            <h5>Transfer Bank</h5>
            <ul class="mb-0">
                <li><strong>BCA:</strong> 123 456 7890 a.n Coffee Shop</li>
                <li><strong>BRI:</strong> 9876 5432 1098 a.n Coffee Shop</li>
                <li><strong>Mandiri:</strong> 1122 3344 5566 a.n Coffee Shop</li>
            </ul>
        </div> --}}

        {{-- QR PAYMENT
        <div id="qr-box" class="p-3 border rounded mb-3" style="display:none;">
            <h5>Pembayaran QR</h5>
            <p>Scan QR berikut untuk melakukan pembayaran:</p>
            {!! QrCode::size(250)->generate('PAYMENT-COFFEESHOP-TOTAL-' . $total) !!}
            <p class="mt-2 text-muted">Gunakan aplikasi e-wallet untuk scan dan bayar sesuai nominal.</p>
        </div> --}}

      {{-- CASH PAYMENT --}}
<div id="cash-box" class="mb-3" style="display:none;">
    <label>Uang Diterima (Cash)</label>
    <input type="number" name="cash_amount" class="form-control" min="{{ $total }}" value="{{ old('cash_amount', $total) }}">
</div>

        <button class="btn btn-primary mt-2 w-100">Bayar Sekarang</button>
    </form>
</div>

<script>
const method = document.getElementById('payment-method');
const bank   = document.getElementById('bank-box');
const qr     = document.getElementById('qr-box');
const cash   = document.getElementById('cash-box');

method.addEventListener('change', function () {
    bank.style.display = qr.style.display = cash.style.display = 'none';
    if (this.value === 'transfer') bank.style.display = 'block';
    else if (this.value === 'qr') qr.style.display = 'block';
    else if (this.value === 'cash') cash.style.display = 'block';
});

</script>
@endsection
