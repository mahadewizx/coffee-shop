@extends('layouts.user')

@section('content')
<div class="container" style="max-width: 600px; margin-top: 30px;">
    <div class="card p-4 shadow-sm">
        <h4 class="text-center mb-4">Struk Pembayaran</h4>

        <p><strong>Invoice:</strong> #{{ $transaction->invoice }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d M Y H:i') }}</p>
        <p><strong>Nama:</strong> {{ $transaction->detail->name ?? '-' }}</p>
        <p><strong>Alamat:</strong> {{ $transaction->detail->address ?? '-' }}</p>
        <p><strong>Telepon:</strong> {{ $transaction->detail->phone ?? '-' }}</p>
        <p><strong>Pembayaran:</strong> {{ ucfirst($transaction->detail->payment ?? '-') }}</p>

        @if($transaction->detail->payment === 'cash')
            <p><strong>Uang Diterima:</strong> Rp {{ number_format($transaction->detail->cash_amount ?? 0, 0, ',', '.') }}</p>
            <p><strong>Kembalian:</strong> Rp {{ number_format(($transaction->detail->cash_amount ?? 0) - $transaction->total_price, 0, ',', '.') }}</p>
        @endif

        <hr>
        <h6>Item Pembelian</h6>
        <ul class="list-group mb-3">
            @foreach ($transaction->items as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        {{ $item['product']['name'] ?? 'Produk' }}<br>
                        <small>
                            Qty: {{ $item['qty'] ?? 1 }}
                            {{-- , Size: {{ $item['size'] ?? '-' }} --}}
                        </small>
                    </div>
                    <span>Rp {{ number_format($item['product']['price'] ?? 0,0,',','.') }}</span>
                </li>
            @endforeach
        </ul>

        <hr>
        <h5 class="text-end">Total: Rp {{ number_format($transaction->total_price ?? 0,0,',','.') }}</h5>

        <div class="text-center mt-3">
            <a href="{{ route('user.dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    }
</script>
@endsection
