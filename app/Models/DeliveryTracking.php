<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryTracking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'logistics_partner_id',
        'status',
        'description',
        'location',
        'coordinates',
        'photos',
        'tracked_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'coordinates' => 'array',
        'photos' => 'array',
        'tracked_at' => 'datetime',
    ];

    /**
     * Get the order that owns the delivery tracking.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the logistics partner that created the tracking.
     */
    public function logisticsPartner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logistics_partner_id');
    }

    /**
     * Check if tracking status is delivered
     */
    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    /**
     * Check if tracking status is failed delivery
     */
    public function isFailedDelivery(): bool
    {
        return $this->status === 'failed_delivery';
    }

    /**
     * Check if tracking has photos
     */
    public function hasPhotos(): bool
    {
        return !empty($this->photos);
    }

    /**
     * Check if tracking has location coordinates
     */
    public function hasCoordinates(): bool
    {
        return !empty($this->coordinates) && 
               isset($this->coordinates['lat']) && 
               isset($this->coordinates['lng']);
    }

    /**
     * Get the main photo URL
     */
    public function getMainPhotoAttribute(): ?string
    {
        $photos = $this->photos ?? [];
        return !empty($photos) ? $photos[0] : null;
    }

    /**
     * Scope to filter by order
     */
    public function scopeByOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    /**
     * Scope to filter by logistics partner
     */
    public function scopeByLogisticsPartner($query, $partnerId)
    {
        return $query->where('logistics_partner_id', $partnerId);
    }

    /**
     * Scope to filter by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to order by tracked date
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('tracked_at', 'desc');
    }
}
