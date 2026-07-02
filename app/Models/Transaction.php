<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'payment_id',
        'order_id',
        'seller_id',
        'buyer_id',
        'transaction_reference',
        'reference_number',
        'transaction_type',
        'amount_tsh',
        'direction',
        'balance_before_tsh',
        'balance_after_tsh',
        'description',
        'metadata',
        'status',
        'processed_at'
    ];

    protected $casts = [
        'amount_tsh' => 'decimal:2',
        'balance_before_tsh' => 'decimal:2',
        'balance_after_tsh' => 'decimal:2',
        'metadata' => 'array',
        'processed_at' => 'datetime'
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
