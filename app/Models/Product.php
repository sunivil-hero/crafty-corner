<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'seller_id',
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price_tsh',
        'original_price_tsh',
        'stock_quantity',
        'minimum_order_quantity',
        'sku',
        'thumbnail',
        'specifications',
        'weight_kg',
        'dimensions',
        'is_active',
        'is_featured',
        'views_count',
        'sales_count',
        'average_rating',
        'reviews_count',
    ];

    protected $casts = [
        'price_tsh' => 'decimal:2',
        'original_price_tsh' => 'decimal:2',
        'weight_kg' => 'decimal:2',
        'specifications' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'average_rating' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    // Relationships

    /**
     * Get the seller that owns the product.
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the images for the product.
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Get the primary image for the product.
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Get the reviews for the product.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the comments for the product.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get the cart items for the product.
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the order items for the product.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper methods

    /**
     * Check if product is in stock
     */
    public function inStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Check if product has discount
     */
    public function hasDiscount(): bool
    {
        return $this->original_price_tsh && $this->original_price_tsh > $this->price_tsh;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentage(): float
    {
        if (!$this->hasDiscount()) {
            return 0;
        }

        return round((($this->original_price_tsh - $this->price_tsh) / $this->original_price_tsh) * 100, 2);
    }

    /**
     * Get the primary image URL with fallback
     */
    public function getImageUrl(): string
    {
        $primaryImage = $this->images()->where('is_primary', true)->first();
        $firstImage = $primaryImage ?: $this->images()->first();
        
        if ($firstImage && $firstImage->image_url) {
            // Check if it's already an external URL (starts with http:// or https://)
            if (str_starts_with($firstImage->image_url, 'http://') || str_starts_with($firstImage->image_url, 'https://')) {
                return $firstImage->image_url;
            }
            
            // For local files, prepend 'storage/'
            // The image_url already contains 'products/filename.jpg' from storeAs
            return asset('storage/' . $firstImage->image_url);
        }
        
        // Return default image if no images found
        return asset(env('DEFAULT_PRODUCT_IMAGE', 'images/default-product.svg'));
    }
}