<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Product extends Model
{
    use HasFactory;
    
    protected $connection = 'products_db';
    
    protected $fillable = [
        'vendor_id', 'category_id', 'name', 'slug', 'description', 'short_description',
        'sku', 'barcode', 'price', 'compare_price', 'cost_price', 'vat_rate', 'currency', 'stock_quantity',
        'min_stock_level', 'stock_status', 'track_quantity', 'allow_backorder',
        'weight', 'length', 'width', 'height', 'main_image', 'gallery', 'attributes',
        'variants', 'is_active', 'is_featured', 'is_digital', 'requires_shipping',
        'rating', 'review_count', 'view_count', 'sale_count', 'meta_title',
        'meta_description', 'seo_data', 'published_at', 'admin_approved', 'admin_approved_at',
        'admin_approved_by', 'admin_rejected', 'rejection_reason', 'admin_rejected_at'
    ];
    
    protected $casts = [
        'gallery' => 'array',
        'attributes' => 'array',
        'variants' => 'array',
        'seo_data' => 'array',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'rating' => 'float',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_digital' => 'boolean',
        'requires_shipping' => 'boolean',
        'track_quantity' => 'boolean',
        'allow_backorder' => 'boolean',
        'admin_approved' => 'boolean',
        'admin_rejected' => 'boolean',
        'published_at' => 'datetime',
        'admin_approved_at' => 'datetime',
        'admin_rejected_at' => 'datetime',
    ];
    
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product variants
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Product attribute values
     */
    public function attributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    /**
     * Get category attributes for this product
     */
    public function getCategoryAttributes()
    {
        return $this->category->attributes()->where('is_active', true)->orderBy('sort_order')->get();
    }
    
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function orders(): HasManyThrough
    {
        return $this->hasManyThrough(Order::class, OrderItem::class);
    }
    
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Product attributes key-value records
     */
    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }
    
    // Searchable configuration for Scout
    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'sku' => $this->sku,
            'category_name' => $this->category->name ?? '',
            'vendor_name' => $this->vendor->business_name ?? '',
            'price' => $this->price,
            'rating' => $this->rating,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
        ];
    }
    
    // Scopes for performance
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
    
    public function scopeInStock($query)
    {
        return $query->where('stock_status', 'in_stock');
    }
    
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
    
    public function scopeByVendor($query, $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }
    
    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }
    
    // Admin approval scopes
    public function scopeApproved($query)
    {
        return $query->where('admin_approved', true)->where('admin_rejected', false);
    }
    
    public function scopePendingApproval($query)
    {
        return $query->where('admin_approved', false)->where('admin_rejected', false);
    }
    
    public function scopeRejected($query)
    {
        return $query->where('admin_rejected', true);
    }
    
    // Admin approval helper methods
    public function isPendingApproval()
    {
        return !$this->admin_approved && !$this->admin_rejected;
    }
    
    public function isApproved()
    {
        return $this->admin_approved && !$this->admin_rejected;
    }
    
    public function isRejected()
    {
        return $this->admin_rejected;
    }
    
    public function getApprovalStatusAttribute()
    {
        if ($this->admin_rejected) {
            return 'rejected';
        }
        if ($this->admin_approved) {
            return 'approved';
        }
        return 'pending';
    }
    
    // Accessors
    public function getDiscountPercentageAttribute()
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return round((($this->compare_price - $this->price) / $this->compare_price) * 100);
        }
        return 0;
    }
    
    public function getMainImageUrlAttribute()
    {
        if ($this->main_image) {
            return asset('storage/products/' . $this->main_image);
        }
        return asset('images/no-image.png');
    }
    
    public function getGalleryUrlsAttribute()
    {
        if ($this->gallery) {
            return collect($this->gallery)->map(function ($image) {
                return asset('storage/products/' . $image);
            });
        }
        return collect();
    }
    
    // Methods for stock management
    public function isInStock()
    {
        return $this->stock_status === 'in_stock' && $this->stock_quantity > 0;
    }
    
    public function canBackorder()
    {
        return $this->allow_backorder && $this->stock_status === 'on_backorder';
    }
    
    public function updateStock($quantity)
    {
        if ($this->track_quantity) {
            $this->stock_quantity = max(0, $this->stock_quantity + $quantity);
            
            if ($this->stock_quantity <= 0) {
                $this->stock_status = 'out_of_stock';
            } elseif ($this->stock_quantity <= $this->min_stock_level) {
                $this->stock_status = 'on_backorder';
            } else {
                $this->stock_status = 'in_stock';
            }
            
            $this->save();
        }
    }
    
    /**
     * Get price in TRY (Accessor - kullanım: $product->try_price)
     */
    public function getTryPriceAttribute()
    {
        if ($this->currency === 'TRY') {
            return $this->price;
        }
        
        $exchangeService = app(\App\Services\TcmbExchangeRateService::class);
        return $exchangeService->convert($this->price, $this->currency, 'TRY');
    }

    /**
     * Get compare price in TRY (Accessor - kullanım: $product->compare_price_try)
     */
    public function getComparePriceTryAttribute()
    {
        if (!$this->compare_price) {
            return null;
        }

        if ($this->currency === 'TRY') {
            return $this->compare_price;
        }
        
        $exchangeService = app(\App\Services\TcmbExchangeRateService::class);
        return $exchangeService->convert($this->compare_price, $this->currency, 'TRY');
    }
    
    /**
     * Get price in TRY (Method - backward compatibility)
     */
    public function getPriceInTry()
    {
        return $this->try_price;
    }
    
    /**
     * Get price in specified currency
     */
    public function getPriceInCurrency($targetCurrency = 'TRY')
    {
        $exchangeService = app(\App\Services\TcmbExchangeRateService::class);
        return $exchangeService->convert($this->price, $this->currency, $targetCurrency);
    }
    
    /**
     * Get formatted price with currency symbol
     */
    public function getFormattedPriceAttribute()
    {
        $currency = \App\Models\CurrencyExchangeRate::where('currency_code', $this->currency)->first();
        
        if ($currency) {
            return $currency->symbol . ' ' . number_format($this->price, 2, ',', '.');
        }
        
        return number_format($this->price, 2, ',', '.') . ' ' . $this->currency;
    }
}