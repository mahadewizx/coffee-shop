<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        // Mengambil semua transaksi beserta data user, terbaru di atas
        $transactions = Transaction::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    // public function updateStatus(Request $request, $id)
    // {
    //     $transaction = Transaction::findOrFail($id);

    //     // Cek apakah status sudah selesai atau dibatalkan
    //     if (in_array($transaction->status, ['selesai', 'dibatalkan'])) {
    //         return redirect()->back()->with('error', 'Status transaksi tidak dapat diubah lagi.');
    //     }

    //     // Validasi status baru
    //     $request->validate([
    //         'status' => 'required|in:pending,dikirim,selesai,dibatalkan',
    //     ]);

    //     // Update status
    //     $transaction->status = $request->status;
    //     $transaction->save();

    //     return redirect()->back()->with('success', 'Status transaksi berhasil diupdate!');
    // }
}
