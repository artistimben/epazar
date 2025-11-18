<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAttributeValue extends Model
{
    use HasFactory;

    protected $connection = 'products_db';

    protected $fillable = [
        'product_id',
        'category_attribute_id',
        'value',
        'display_value',
        'is_variant'
    ];

    protected $casts = [
        'is_variant' => 'boolean'
    ];

    /**
     * Product relationship
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Category attribute relationship
     */
    public function categoryAttribute(): BelongsTo
    {
        return $this->belongsTo(CategoryAttribute::class);
    }

    /**
     * Scope for variant attributes
     */
    public function scopeVariants($query)
    {
        return $query->where('is_variant', true);
    }

    /**
     * Get display value or fallback to value
     */
    public function getDisplayValueAttribute($value)
    {
        return $value ?: $this->value;
    }
}
