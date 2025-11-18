<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAttribute extends Model
{
    use HasFactory;

    protected $connection = 'products_db';

    protected $fillable = [
        'product_id',
        'category_attribute_id',
        'value'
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
     * Get formatted value based on attribute type
     */
    public function getFormattedValueAttribute(): string
    {
        $attribute = $this->categoryAttribute;
        
        switch ($attribute->type) {
            case 'boolean':
                return $this->value ? 'Evet' : 'Hayır';
            case 'color':
                return '<span class="color-swatch" style="background-color: ' . $this->value . '"></span> ' . $this->value;
            case 'number':
                return number_format($this->value, 2);
            default:
                return $this->value;
        }
    }

    /**
     * Scope for specific attribute
     */
    public function scopeForAttribute($query, int $categoryAttributeId)
    {
        return $query->where('category_attribute_id', $categoryAttributeId);
    }

    /**
     * Scope for attribute value
     */
    public function scopeWithValue($query, string $value)
    {
        return $query->where('value', $value);
    }

    /**
     * Get products by attribute value
     */
    public static function getProductsByAttribute(int $categoryAttributeId, string $value): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('category_attribute_id', $categoryAttributeId)
            ->where('value', $value)
            ->with('product')
            ->get()
            ->pluck('product');
    }

    /**
     * Get attribute values with product counts
     */
    public static function getValuesWithCounts(int $categoryAttributeId): array
    {
        return self::where('category_attribute_id', $categoryAttributeId)
            ->selectRaw('value, COUNT(*) as count')
            ->groupBy('value')
            ->orderBy('value')
            ->get()
            ->toArray();
    }
}
