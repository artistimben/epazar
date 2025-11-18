<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Vendor Model
 * 
 * Represents a vendor/seller in the marketplace
 */
class Vendor extends Model
{
    protected $connection = 'products_db';
    
    public $incrementing = false;
    protected $keyType = 'string';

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
        'rating' => 'float',
        'total_orders' => 'integer',
        'total_sales' => 'float',
        'total_products' => 'integer',
        'review_count' => 'integer',
        'commission_rate' => 'float',
        'settings' => 'array',
        'bank_info' => 'array'
    ];

    /**
     * Get the vendor's display name (alias for business_name)
     */
    public function getNameAttribute()
    {
        return $this->business_name;
    }

    /**
     * Get vendor slug from business_name
     */
    public function getSlugAttribute()
    {
        if (empty($this->business_name)) {
            return Str::slug($this->id);
        }
        return Str::slug($this->business_name);
    }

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
