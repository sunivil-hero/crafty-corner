<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FeaturedArtisan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'specialty',
        'location',
        'description',
        'experience',
        'product_count',
        'profile_photo',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'product_count' => 'integer',
        'sort_order' => 'integer'
    ];

    /**
     * Get profile photo URL with fallback
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        // First priority: Check for uploaded photo
        if ($this->profile_photo && Storage::disk('public')->exists($this->profile_photo)) {
            return asset('storage/' . $this->profile_photo);
        }
        
        // Second priority: Use specific high-quality images for each artisan
        $artisanPhotos = [
            'fadhila-mdachi' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
            'maximillian-william' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
            'ambrose-julius' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
            'heri-ngorinde' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
        ];

        // If we have a specific photo for this artisan, use it
        if (isset($artisanPhotos[$this->slug])) {
            return $artisanPhotos[$this->slug];
        }
        
        // Last fallback: Default avatar based on artisan's initials
        $initials = collect(explode(' ', $this->name))
            ->take(2)
            ->map(fn($name) => strtoupper($name[0]))
            ->implode('');
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&background=FF6B35&color=ffffff&size=200';
    }

    /**
     * Scope for active artisans
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered artisans
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
