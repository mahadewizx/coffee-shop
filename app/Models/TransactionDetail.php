<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'name',
        'address',
        'phone',
        'payment',
        'cash_amount',  // Tambahkan kolom cash_amount
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
