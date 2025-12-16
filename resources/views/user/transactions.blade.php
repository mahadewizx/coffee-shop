@extends('layouts.user')

@section('content')
<div class="container" style="max-width: 800px">

    <h3 class="mb-4 fw-bold">Riwayat Transaksi</h3>

    @forelse ($transactions as $trx)
        <div class="card shadow-sm mb-3 border-0" style="border-radius: 12px;">
            <div class="card-body">

                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong class="fs-5">#{{ $trx->invoice }}</strong>
                        <p class="text-muted mb-0" style="font-size: 13px;">
                            {{ $trx->created_at->format('d M Y - H:i') }}
                        </p>
                    </div>

                    {{-- STATUS BADGE --}}
                    @php
                        $statusColor = [
                            'diproses' => 'warning',
                            'dikirim' => 'primary',
                            'diterima' => 'success'
                        ][$trx->status ?? ''] ?? 'secondary';
                    @endphp

                    <span class="badge bg-{{ $statusColor }} px-3 py-2" style="font-size: 13px; border-radius: 8px;">
                        {{ ucfirst($trx->status ?? 'pending') }}
                    </span>
                </div>

                <hr>

                {{-- BODY --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <p class="mb-1 text-muted">Total Pembayaran</p>
                        <strong class="fs-5 text-dark">
                            Rp {{ number_format($trx->total_price ?? 0, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="text-end">
                        {{-- Tombol toggle detail --}}
                        <button class="btn btn-outline-primary btn-sm px-3" type="button"
                                data-bs-toggle="collapse" data-bs-target="#detail-{{ $trx->id }}"
                                aria-expanded="false" aria-controls="detail-{{ $trx->id }}"
                                style="border-radius: 10px;">
                            Lihat Detail
                        </button>

                        {{-- Tombol Struk --}}
                        <a href="{{ route('user.transactions.struk', $trx->id) }}" 
                           target="_blank"
                           class="btn btn-outline-success btn-sm ms-2 px-3" 
                           style="border-radius: 10px;">
                            Struk
                        </a>
                    </div>
                </div>

                {{-- DETAIL ITEMS --}}
                <div class="collapse mt-3" id="detail-{{ $trx->id }}">
                    <div class="card card-body shadow-sm border-0" style="border-radius: 12px;">
                        <h6>Detail Pembelian</h6>

                        @if (!empty($trx->items) && is_array($trx->items))
                            <ul class="list-group mb-3">
                                @foreach ($trx->items as $item)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $item['product']['name'] ?? 'Produk' }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Qty: {{ $item['qty'] ?? 1 }}
                                            </small>
                                        </div>
                                        <span>Rp {{ number_format($item['product']['price'] ?? 0, 0, ',', '.') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Tidak ada item di transaksi ini.</p>
                        @endif

                        <hr>

                        {{-- DATA DETAIL --}}
                        <p><strong>Nama:</strong> {{ $trx->detail->name ?? '-' }}</p>
                        <p><strong>Alamat:</strong> {{ $trx->detail->address ?? '-' }}</p>
                        <p><strong>Telepon:</strong> {{ $trx->detail->phone ?? '-' }}</p>
                        <p><strong>Pembayaran:</strong> {{ ucfirst($trx->detail->payment ?? '-') }}</p>

                        {{-- KEMBALIAN JIKA CASH --}}
                        @if (($trx->detail->payment ?? '') === 'cash' && isset($trx->detail->cash_amount))
                            @php
                                $change = $trx->detail->cash_amount - $trx->total_price;
                            @endphp
                            <p><strong>Uang Diterima:</strong> Rp {{ number_format($trx->detail->cash_amount, 0, ',', '.') }}</p>
                            <p><strong>Kembalian:</strong> Rp {{ number_format($change, 0, ',', '.') }}</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    @empty
        {{-- TAMPILAN JIKA KOSONG --}}
        <div class="text-center mt-5">
            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076505.png"
                 width="140" class="mb-3 opacity-75">
            <h5 class="fw-bold">Belum Ada Transaksi</h5>
            <p class="text-muted">Pembelian kamu akan muncul di sini setelah checkout.</p>
        </div>
    @endforelse

</div>
@endsection
