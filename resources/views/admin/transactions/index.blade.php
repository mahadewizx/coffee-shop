@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Daftar Transaksi</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>User</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>{{ $transaction->invoice }}</td>
                <td>{{ $transaction->user->name }}</td>
                <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                <td>{{ ucfirst($transaction->status) }}</td>
                <td>
                    @if(in_array($transaction->status, ['selesai', 'dibatalkan']))
                        <!-- Jika status sudah selesai/dibatalkan, tampilkan teks saja -->
                        <span class="text-muted">{{ ucfirst($transaction->status) }}</span>
                    @else
                        <!-- Form untuk update status -->
                        <form action="{{ route('admin.transactions.updateStatus', $transaction->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select d-inline w-auto">
                                <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="dikirim" {{ $transaction->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                <option value="selesai" {{ $transaction->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ $transaction->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
