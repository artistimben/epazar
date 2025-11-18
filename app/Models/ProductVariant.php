<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $connection = 'products_db';

    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'price',
        'compare_price',
        'stock_quantity',
        'stock_status',
        'main_image',
        'gallery',
        'attributes',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'attributes' => 'array',
        'gallery' => 'array',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    /**
     * Product relationship
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get main image
     */
    public function getMainImageAttribute($value): ?string
    {
        return $value;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentageAttribute(): float
    {
        if (!$this->compare_price || $this->compare_price <= $this->price) {
            return 0;
        }
        
        return round((($this->compare_price - $this->price) / $this->compare_price) * 100, 2);
    }

    /**
     * Check if variant is in stock
     */
    public function getInStockAttribute(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_status === 'in_stock';
    }

    /**
     * Get variant attribute value by key
     */
    public function getVariantAttribute(string $key): ?string
    {
        $attrs = $this->getAttribute('attributes') ?? [];
        return $attrs[$key] ?? null;
    }

    /**
     * Set variant attribute value
     */
    public function setVariantAttribute(string $key, string $value): void
    {
        $attrs = $this->getAttribute('attributes') ?? [];
        $attrs[$key] = $value;
        $this->setAttribute('attributes', $attrs);
    }

    /**
     * Get formatted attributes for display
     */
    public function getFormattedAttributesAttribute(): array
    {
        $formatted = [];
        
        foreach ($this->attributes as $key => $value) {
            $formatted[] = [
                'name' => ucfirst(str_replace('_', ' ', $key)),
                'value' => $value
            ];
        }
        
        return $formatted;
    }

    /**
     * Scope for active variants
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for in stock variants
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0)->where('stock_status', 'in_stock');
    }

    /**
     * Get variants by attribute value
     */
    public function scopeByAttribute($query, string $key, string $value)
    {
        return $query->whereJsonContains('attributes->' . $key, $value);
    }

    /**
     * Get price range for product variants
     */
    public static function getPriceRange(int $productId): array
    {
        $variants = self::where('product_id', $productId)
            ->active()
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
            ->first();
        
        return [
            'min' => $variants->min_price ?? 0,
            'max' => $variants->max_price ?? 0
        ];
    }

    /**
     * Get available attribute values for product
     */
    public static function getAvailableAttributes(int $productId): array
    {
        $variants = self::where('product_id', $productId)
            ->active()
            ->get();
        
        $attributes = [];
        
        foreach ($variants as $variant) {
            foreach ($variant->attributes as $key => $value) {
                if (!isset($attributes[$key])) {
                    $attributes[$key] = [];
                }
                
                if (!in_array($value, $attributes[$key])) {
                    $attributes[$key][] = $value;
                }
            }
        }
        
        return $attributes;
    }
}
