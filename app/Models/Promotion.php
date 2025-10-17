<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'name',
        'code',
        'description',
        'type',
        'discount_value',
        'min_purchase_amount',
        'max_discount_amount',
        'usage_limit',
        'usage_per_customer',
        'used_count',
        'applicable_products',
        'applicable_categories',
        'is_active',
        'starts_at',
        'expires_at'
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'applicable_products' => 'array',
        'applicable_categories' => 'array',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(PromotionUsage::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('starts_at')
                  ->orWhere('starts_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>=', now());
            });
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function canBeUsedBy($userId): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        $userUsageCount = $this->usages()
            ->where('user_id', $userId)
            ->count();

        return $userUsageCount < $this->usage_per_customer;
    }

    public function calculateDiscount($orderAmount): float
    {
        switch ($this->type) {
            case 'percentage':
                $discount = ($orderAmount * $this->discount_value) / 100;
                if ($this->max_discount_amount) {
                    $discount = min($discount, $this->max_discount_amount);
                }
                return $discount;

            case 'fixed_amount':
                return min($this->discount_value, $orderAmount);

            case 'free_shipping':
                return 0; // Shipping cost will be handled separately

            default:
                return 0;
        }
    }

    public function getTypeLabelAttribute(): string
    {
        $labels = [
            'percentage' => 'Yüzde İndirim',
            'fixed_amount' => 'Sabit Tutar',
            'buy_x_get_y' => 'X Al Y Öde',
            'free_shipping' => 'Ücretsiz Kargo'
        ];
        return $labels[$this->type] ?? $this->type;
    }
}

