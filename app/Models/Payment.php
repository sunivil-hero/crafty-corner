<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'buyer_id', 
        'seller_id',
        'payment_method',
        'payment_provider',
        'transaction_reference',
        'reference_number',
        'external_reference',
        'amount_tsh',
        'amount_paid_tsh',
        'commission_tsh',
        'seller_amount_tsh',
        'platform_fee_tsh',
        'fee_tsh',
        'payment_status',
        'escrow_status',
        'payment_details',
        'phone_number',
        'bank_name',
        'notes',
        'admin_notes',
        'failure_reason',
        'processed_at',
        'confirmed_at',
        'confirmed_by',
        'released_at',
        'failed_at'
    ];

    protected $casts = [
        'amount_tsh' => 'decimal:2',
        'amount_paid_tsh' => 'decimal:2',
        'commission_tsh' => 'decimal:2', 
        'seller_amount_tsh' => 'decimal:2',
        'platform_fee_tsh' => 'decimal:2',
        'fee_tsh' => 'decimal:2',
        'processed_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'released_at' => 'datetime',
        'failed_at' => 'datetime'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
