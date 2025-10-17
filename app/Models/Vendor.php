<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Vendor Model
 * 
 * Represents a vendor/seller in the marketplace
 */
class Vendor extends Model
{
    protected $fillable = [
        'user_id',
        'business_name',
        'business_email',
        'business_phone',
        'tax_number',
        'business_address',
        'logo',
        'description',
        'status',
        'verification_status',
        'commission_rate',
        'total_sales',
        'total_products',
        'total_orders',
        'rating',
        'review_count',
        'settings',
        'bank_info'
    ];

    protected $casts = [
        'rating' => 'decimal:3,2',
        'total_orders' => 'integer',
        'total_sales' => 'decimal:15,2',
        'total_products' => 'integer',
        'review_count' => 'integer',
        'commission_rate' => 'decimal:5,2',
        'settings' => 'array',
        'bank_info' => 'array'
    ];

    /**
     * Get the user that owns the vendor
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the products for the vendor
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the API keys for the vendor
     */
    public function apiKeys(): HasMany
    {
        return $this->hasMany(VendorApiKey::class);
    }

    /**
     * Get the integrations for the vendor
     */
    public function integrations(): HasMany
    {
        return $this->hasMany(VendorIntegration::class);
    }

    /**
     * Get the webhooks for the vendor
     */
    public function webhooks(): HasMany
    {
        return $this->hasMany(VendorWebhook::class);
    }
}
