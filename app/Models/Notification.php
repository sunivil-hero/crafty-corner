<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'recipient_id',
        'sender_id',
        'title',
        'message',
        'type',
        'data',
        'is_read',
        'read_at',
        'action_url',
        'priority'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime'
    ];

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    /**
     * Create a seller approval notification
     */
    public static function createSellerApprovalNotification(int $sellerId): self
    {
        return self::create([
            'recipient_id' => $sellerId,
            'sender_id' => auth()->id(),
            'title' => 'Akaunti yako imethibitishwa!',
            'message' => 'Hongera! Akaunti yako ya muuzaji imethibitishwa na Admin. Sasa unaweza kuanza kupandisha bidhaa zako kwa Tsh.',
            'type' => 'account',
            'data' => [
                'approval_date' => now()->toDateString(),
                'approved_by' => auth()->id()
            ],
            'action_url' => route('seller.products.create'),
            'priority' => 'high'
        ]);
    }

    /**
     * Get unread notifications for user
     */
    public static function getUnreadForUser(int $userId, string $type = null)
    {
        $query = self::where('recipient_id', $userId)
                     ->where('is_read', false)
                     ->orderBy('created_at', 'desc');
        
        if ($type) {
            $query->where('type', $type);
        }
        
        return $query->get();
    }
}
