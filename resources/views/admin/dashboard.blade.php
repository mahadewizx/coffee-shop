@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<h3 class="mb-4">Selamat Datang, Admin ☕</h3>

<div class="row g-3">

    {{-- TOTAL PRODUK --}}
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100 border-0 rounded-4" style="background: #d7c4a3;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-dark"><i class="bi bi-cup"></i> Total Produk</h6>
                            <h3 class="text-dark mt-2">{{ $totalProducts }}</h3>
                        </div>
                        <i class="bi bi-cup text-dark display-6"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- TOTAL KATEGORI --}}
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100 border-0 rounded-4" style="background: #9dc3e6;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-dark"><i class="bi bi-layers"></i> Total Kategori</h6>
                            <h3 class="text-dark mt-2">{{ $totalCategories }}</h3>
                        </div>
                        <i class="bi bi-layers text-dark display-6"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- TOTAL PELANGGAN --}}
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100 border-0 rounded-4" style="background: #8fd19e;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-dark"><i class="bi bi-people"></i> Total Pelanggan</h6>
                            <h3 class="text-dark mt-2">{{ $totalUsers }}</h3>
                        </div>
                        <i class="bi bi-people text-dark display-6"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- PRODUK HABIS STOK --}}
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100 border-0 rounded-4 bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title"><i class="bi bi-exclamation-triangle"></i> Produk Habis Stok</h6>
                            <h3 class="mt-2">{{ $outOfStockProducts->count() }}</h3>
                            @if($outOfStockProducts->count() > 0)
                                <small>
                                    @foreach($outOfStockProducts->take(2) as $product)
                                        {{ $product->name }}@if(!$loop->last), @endif
                                    @endforeach
                                    @if($outOfStockProducts->count() > 2)
                                        dan {{ $outOfStockProducts->count() - 2 }} lainnya...
                                    @endif
                                </small>
                            @endif
                        </div>
                        <i class="bi bi-exclamation-triangle display-6"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

{{-- FILTER GRAFIK --}}
{{-- <form action="{{ route('admin.dashboard') }}" method="GET" class="mb-3 d-flex flex-wrap align-items-center gap-2 mt-4">
    <select name="type" class="form-select" style="max-width: 150px;">
        <option value="month" {{ request('type') == 'month' ? 'selected' : '' }}>Per Bulan</option>
        <option value="day" {{ request('type') == 'day' ? 'selected' : '' }}>Per Hari</option>
    </select>

    <input type="month" name="month" class="form-control" style="max-width: 180px;" value="{{ request('month', date('Y-m')) }}">
    
    <button type="submit" class="btn btn-primary">Tampilkan</button>
</form> --}}

{{-- STATISTIK PENJUALAN --}}
{{-- <div class="card shadow-sm border-0 rounded-4 p-4 mt-3">
    <h5 class="mb-3"><i class="bi bi-bar-chart"></i> Statistik Penjualan</h5>
    <div style="height:400px;">
        <canvas id="salesChart"></canvas>
    </div>
</div> --}}

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>

@php
    if($type == 'day') {
        $formattedLabels = array_map(fn($d) => 'Hari ' . $d, array_keys($salesData));
    } else {
        $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $formattedLabels = array_map(fn($m) => $months[$m-1], array_keys($salesData));
    }
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
    const data = {!! json_encode(array_values($salesData)) !!}.map(Number);
    const labels = {!! json_encode($formattedLabels) !!};

    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Penjualan',
                data: data,
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: true },
                tooltip: { enabled: true }
            },
            scales: {
                y: { beginAtZero: true },
                x: { ticks: { autoSkip: false } }
            }
        }
    });
});
</script>
@endsection
