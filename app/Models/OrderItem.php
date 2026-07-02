<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id', 
        'seller_id',
        'product_name',
        'product_description',
        'product_sku',
        'quantity',
        'unit_price_tsh',
        'subtotal_tsh',
        'product_snapshot'
    ];

    protected $casts = [
        'product_snapshot' => 'array',
        'unit_price_tsh' => 'decimal:2',
        'subtotal_tsh' => 'decimal:2'
    ];

    // Status constants for tracking ($FR22)
    const TRACKING_STATUS_PROCESSING = 'processing';
    const TRACKING_STATUS_CONFIRMED = 'confirmed';
    const TRACKING_STATUS_SHIPPED = 'shipped';
    const TRACKING_STATUS_DELIVERED = 'delivered';
    const TRACKING_STATUS_CANCELLED = 'cancelled';

    // Escrow state constants ($FR7)
    const ESCROW_STATE_HELD = 'held';
    const ESCROW_STATE_RELEASED = 'released';
    const ESCROW_STATE_REFUNDED = 'refunded';

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Get the escrow ledger entry for this order item
     */
    public function escrowLedger()
    {
        return $this->hasOne(EscrowLedger::class);
    }

    public function transactions()
    {
        return $this->hasManyThrough(
            Transaction::class,
            Payment::class,
            'order_id', // Foreign key on payments table
            'payment_id', // Foreign key on transactions table
            'order_id', // Local key on order_items table
            'id' // Local key on payments table
        )->where('transactions.seller_id', $this->seller_id);
    }

    /**
     * Check if item is in processing state
     */
    public function isProcessing(): bool
    {
        return $this->tracking_status === self::TRACKING_STATUS_PROCESSING;
    }

    /**
     * Check if item is confirmed
     */
    public function isConfirmed(): bool
    {
        return $this->tracking_status === self::TRACKING_STATUS_CONFIRMED;
    }

    /**
     * Check if item is shipped
     */
    public function isShipped(): bool
    {
        return $this->tracking_status === self::TRACKING_STATUS_SHIPPED;
    }

    /**
     * Check if item is delivered
     */
    public function isDelivered(): bool
    {
        return $this->tracking_status === self::TRACKING_STATUS_DELIVERED;
    }

    /**
     * Check if escrow is held
     */
    public function isEscrowHeld(): bool
    {
        return $this->escrow_state === self::ESCROW_STATE_HELD;
    }

    /**
     * Check if escrow is released
     */
    public function isEscrowReleased(): bool
    {
        return $this->escrow_state === self::ESCROW_STATE_RELEASED;
    }

    /**
     * Get tracking status display name
     */
    public function getTrackingStatusDisplayAttribute(): string
    {
        return match($this->tracking_status) {
            self::TRACKING_STATUS_PROCESSING => 'Processing',
            self::TRACKING_STATUS_CONFIRMED => 'Confirmed',
            self::TRACKING_STATUS_SHIPPED => 'Shipped',
            self::TRACKING_STATUS_DELIVERED => 'Delivered',
            self::TRACKING_STATUS_CANCELLED => 'Cancelled',
            default => 'Unknown'
        };
    }

    /**
     * Get escrow state display name
     */
    public function getEscrowStateDisplayAttribute(): string
    {
        return match($this->escrow_state) {
            self::ESCROW_STATE_HELD => 'Held',
            self::ESCROW_STATE_RELEASED => 'Released',
            self::ESCROW_STATE_REFUNDED => 'Refunded',
            default => 'Unknown'
        };
    }
}
