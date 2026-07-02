<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'buyer_id',
        'seller_id',
        'delivery_address_id',
        'order_number',
        'subtotal_tsh',
        'commission_tsh',
        'delivery_fee_tsh',
        'total_tsh',
        'order_status',
        'payment_status',
        'delivery_status',
        'order_notes',
        'cancellation_reason',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at'
    ];

    protected $casts = [
        'subtotal_tsh' => 'decimal:2',
        'commission_tsh' => 'decimal:2',
        'delivery_fee_tsh' => 'decimal:2',
        'total_tsh' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime'
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'id', 'order_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Order status constants
    const STATUS_PROCESSING = 'processing';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    // Payment status constants
    const PAYMENT_STATUS_PENDING = 'pending';
    const PAYMENT_STATUS_PAID = 'paid';
    const PAYMENT_STATUS_FAILED = 'failed';
    const PAYMENT_STATUS_REFUNDED = 'refunded';

    // Delivery status constants
    const DELIVERY_STATUS_PENDING = 'pending';
    const DELIVERY_STATUS_SHIPPED = 'shipped';
    const DELIVERY_STATUS_DELIVERED = 'delivered';

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function deliveryAddress(): BelongsTo
    {
        return $this->belongsTo(DeliveryAddress::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Check if order is a master order (multi-seller)
     */
    public function isMasterOrder(): bool
    {
        return is_null($this->seller_id);
    }

    /**
     * Get all unique sellers from order items
     */
    public function getUniqueSellers()
    {
        return $this->orderItems()
            ->with('seller')
            ->get()
            ->groupBy('seller_id')
            ->map(function ($items) {
                return $items->first()->seller;
            });
    }

    /**
     * Get order items grouped by seller
     */
    public function getItemsBySeller()
    {
        return $this->orderItems()
            ->with(['seller', 'seller.sellerProfile', 'product'])
            ->get()
            ->groupBy('seller_id');
    }

    /**
     * Check if order is processing
     */
    public function isProcessing(): bool
    {
        return $this->order_status === self::STATUS_PROCESSING;
    }

    /**
     * Check if order is confirmed
     */
    public function isConfirmed(): bool
    {
        return $this->order_status === self::STATUS_CONFIRMED;
    }

    /**
     * Check if order is paid
     */
    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_PAID;
    }

    /**
     * Check if order is delivered
     */
    public function isDelivered(): bool
    {
        return $this->delivery_status === self::DELIVERY_STATUS_DELIVERED;
    }
}
