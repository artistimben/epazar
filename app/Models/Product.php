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
    
    protected $fillable = [
        'vendor_id', 'category_id', 'name', 'slug', 'description', 'short_description',
        'sku', 'barcode', 'price', 'compare_price', 'cost_price', 'stock_quantity',
        'min_stock_level', 'stock_status', 'track_quantity', 'allow_backorder',
        'weight', 'length', 'width', 'height', 'main_image', 'gallery', 'attributes',
        'variants', 'is_active', 'is_featured', 'is_digital', 'requires_shipping',
        'rating', 'review_count', 'view_count', 'sale_count', 'meta_title',
        'meta_description', 'seo_data', 'published_at'
    ];
    
    protected $casts = [
        'gallery' => 'array',
        'attributes' => 'array',
        'variants' => 'array',
        'seo_data' => 'array',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'rating' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_digital' => 'boolean',
        'requires_shipping' => 'boolean',
        'track_quantity' => 'boolean',
        'allow_backorder' => 'boolean',
        'published_at' => 'datetime',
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
}