<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EscrowLedger extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_item_id',
        'seller_id',
        'total_amount_tsh',
        'commission_held_tsh',
        'vendor_amount_held_tsh',
        'status',
        'released_at',
        'refunded_at',
        'notes'
    ];

    protected $casts = [
        'total_amount_tsh' => 'decimal:2',
        'commission_held_tsh' => 'decimal:2',
        'vendor_amount_held_tsh' => 'decimal:2',
        'released_at' => 'datetime',
        'refunded_at' => 'datetime'
    ];

    // Escrow status constants
    const STATUS_HELD = 'held';
    const STATUS_RELEASED = 'released';
    const STATUS_REFUNDED = 'refunded';
    const STATUS_DISPUTED = 'disputed';

    /**
     * Get the order item that this escrow entry belongs to
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * Get the seller that this escrow entry belongs to
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Get the order through the order item
     */
    public function order()
    {
        return $this->hasOneThrough(
            Order::class,
            OrderItem::class,
            'id',
            'id',
            'order_item_id',
            'order_id'
        );
    }

    /**
     * Check if escrow is held
     */
    public function isHeld(): bool
    {
        return $this->status === self::STATUS_HELD;
    }

    /**
     * Check if escrow is released
     */
    public function isReleased(): bool
    {
        return $this->status === self::STATUS_RELEASED;
    }

    /**
     * Check if escrow is refunded
     */
    public function isRefunded(): bool
    {
        return $this->status === self::STATUS_REFUNDED;
    }

    /**
     * Release the escrow funds to vendor
     */
    public function release(string $notes = null): void
    {
        $this->update([
            'status' => self::STATUS_RELEASED,
            'released_at' => now(),
            'notes' => $notes
        ]);

        // Update related order item escrow state
        $this->orderItem->update([
            'escrow_state' => OrderItem::ESCROW_STATE_RELEASED
        ]);
    }

    /**
     * Refund the escrow funds
     */
    public function refund(string $notes = null): void
    {
        $this->update([
            'status' => self::STATUS_REFUNDED,
            'refunded_at' => now(),
            'notes' => $notes
        ]);

        // Update related order item escrow state
        $this->orderItem->update([
            'escrow_state' => OrderItem::ESCROW_STATE_REFUNDED
        ]);
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total_amount_tsh, 0) . ' Tsh';
    }

    /**
     * Get formatted commission amount
     */
    public function getFormattedCommissionAttribute(): string
    {
        return number_format($this->commission_held_tsh, 0) . ' Tsh';
    }

    /**
     * Get formatted vendor amount
     */
    public function getFormattedVendorAmountAttribute(): string
    {
        return number_format($this->vendor_amount_held_tsh, 0) . ' Tsh';
    }

    /**
     * Scope to get held escrow entries
     */
    public function scopeHeld($query)
    {
        return $query->where('status', self::STATUS_HELD);
    }

    /**
     * Scope to get released escrow entries
     */
    public function scopeReleased($query)
    {
        return $query->where('status', self::STATUS_RELEASED);
    }

    /**
     * Scope for a specific seller
     */
    public function scopeForSeller($query, int $sellerId)
    {
        return $query->where('seller_id', $sellerId);
    }
}