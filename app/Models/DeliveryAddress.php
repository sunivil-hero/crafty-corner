<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryAddress extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'order_id',
        'receiver_name',
        'receiver_phone',
        'region',
        'district',
        'ward',
        'street_address',
        'landmark',
        'postal_code',
        'latitude',
        'longitude',
        'is_default',
        'delivery_instructions'
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    /**
     * Get the user that owns the delivery address.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the orders that use this delivery address.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the full formatted address
     */
    public function getFullAddressAttribute(): string
    {
        $address = $this->street_address;
        
        if ($this->landmark) {
            $address .= ', ' . $this->landmark;
        }
        
        if ($this->ward) {
            $address .= ', ' . $this->ward;
        }
        
        $address .= ', ' . $this->district . ', ' . $this->region;
        
        return $address;
    }

    /**
     * Scope to get default addresses only
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Set this address as default and unset others for the user
     */
    public function setAsDefault(): void
    {
        // Remove default from other addresses
        self::where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);
            
        // Set this as default
        $this->update(['is_default' => true]);
    }
}
