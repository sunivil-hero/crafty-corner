<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SellerProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'shop_name',
        'shop_slug',
        'business_description',
        'business_address',
        'business_phone',
        'business_email',
        'logo',
        'approval_status',
        'approval_date',
        'approved_by',
        'wallet_balance_tsh',
        'lifetime_sales_tsh',
        'total_products',
        'total_orders',
        'average_rating',
        'is_active',
    ];

    protected $casts = [
        'approval_date' => 'datetime',
        'wallet_balance_tsh' => 'decimal:2',
        'lifetime_sales_tsh' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'is_active' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // Relationships

    /**
     * Get the user that owns the seller profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who approved this profile.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helper methods

    /**
     * Check if seller is approved
     */
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Check if seller is pending
     */
    public function isPending(): bool
    {
        return $this->approval_status === 'pending';
    }

    /**
     * Check if seller is rejected
     */
    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }
}