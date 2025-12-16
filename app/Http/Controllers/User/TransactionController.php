<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth; // <- Tambahkan ini

class TransactionController extends Controller
{
    // Riwayat transaksi
    public function index()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->orderBy('id', 'DESC')
            ->get();

        return view('user.transactions', compact('transactions'));
    }

    // Detail transaksi
    public function show($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);

        return view('user.transactions', compact('transaction'));
    }
    
    // Struk transaksi
    public function struk(Transaction $transaction)
    {
        // Pastikan user hanya melihat struk miliknya
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.struk', compact('transaction'));
    }

    
}
