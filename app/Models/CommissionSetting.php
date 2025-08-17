<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'vendor_id',
        'commission_rate',
        'type',
        'is_active',
        'effective_from',
        'effective_until',
        'notes',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'commission_rate' => 'decimal:4',
        'is_active' => 'boolean',
        'effective_from' => 'datetime',
        'effective_until' => 'datetime',
    ];

    /**
     * Get the category that the commission setting belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the vendor that the commission setting belongs to.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Get the user who created the commission setting.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if commission setting is currently effective
     */
    public function isCurrentlyEffective(): bool
    {
        $now = now();
        
        if (!$this->is_active) {
            return false;
        }
        
        if ($this->effective_from && $this->effective_from->isFuture()) {
            return false;
        }
        
        if ($this->effective_until && $this->effective_until->isPast()) {
            return false;
        }
        
        return true;
    }

    /**
     * Check if commission setting is global
     */
    public function isGlobal(): bool
    {
        return $this->type === 'global';
    }

    /**
     * Check if commission setting is category-specific
     */
    public function isCategorySpecific(): bool
    {
        return $this->type === 'category';
    }

    /**
     * Check if commission setting is vendor-specific
     */
    public function isVendorSpecific(): bool
    {
        return $this->type === 'vendor';
    }

    /**
     * Get commission rate as percentage
     */
    public function getCommissionPercentageAttribute(): float
    {
        return $this->commission_rate * 100;
    }

    /**
     * Scope to filter active settings
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter currently effective settings
     */
    public function scopeCurrentlyEffective($query)
    {
        $now = now();
        
        return $query->where('is_active', true)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('effective_from')
                          ->orWhere('effective_from', '<=', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('effective_until')
                          ->orWhere('effective_until', '>=', $now);
                    });
    }

    /**
     * Scope to filter by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to filter global settings
     */
    public function scopeGlobal($query)
    {
        return $query->where('type', 'global');
    }

    /**
     * Scope to filter category-specific settings
     */
    public function scopeForCategory($query, $categoryId)
    {
        return $query->where('type', 'category')
                    ->where('category_id', $categoryId);
    }

    /**
     * Scope to filter vendor-specific settings
     */
    public function scopeForVendor($query, $vendorId)
    {
        return $query->where('type', 'vendor')
                    ->where('vendor_id', $vendorId);
    }
}
