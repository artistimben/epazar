<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryAttribute extends Model
{
    use HasFactory;

    protected $connection = 'catalog_db';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'type',
        'options',
        'unit',
        'is_required',
        'is_variant',
        'is_filterable',
        'is_searchable',
        'sort_order',
        'is_active',
        'marketplace',
        'label'
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'is_variant' => 'boolean',
        'is_filterable' => 'boolean',
        'is_searchable' => 'boolean',
        'is_active' => 'boolean'
    ];

    /**
     * Category relationship
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product attribute values using this category attribute
     */
    public function productAttributeValues(): HasMany
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    /**
     * Get unique values for this attribute
     */
    public function getUniqueValues(): array
    {
        return $this->productAttributeValues()
            ->select('value')
            ->distinct()
            ->pluck('value')
            ->toArray();
    }

    /**
     * Get attribute values with counts
     */
    public function getValuesWithCounts(): array
    {
        return $this->productAttributeValues()
            ->selectRaw('value, COUNT(*) as count')
            ->groupBy('value')
            ->orderBy('value')
            ->get()
            ->toArray();
    }

    /**
     * Scope for filterable attributes
     */
    public function scopeFilterable($query)
    {
        return $query->where('is_filterable', true);
    }

    /**
     * Scope for searchable attributes
     */
    public function scopeSearchable($query)
    {
        return $query->where('is_searchable', true);
    }

    /**
     * Scope for required attributes
     */
    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    /**
     * Get attribute type options
     */
    public static function getTypeOptions(): array
    {
        return [
            'text' => 'Metin',
            'number' => 'Sayı',
            'select' => 'Seçim (Tek)',
            'multiselect' => 'Seçim (Çoklu)',
            'boolean' => 'Evet/Hayır',
            'date' => 'Tarih',
            'color' => 'Renk',
            'size' => 'Beden'
        ];
    }

    /**
     * Validate attribute value based on type
     */
    public function validateValue($value): bool
    {
        switch ($this->type) {
            case 'text':
                return is_string($value);
            case 'number':
                return is_numeric($value);
            case 'select':
                return in_array($value, $this->options ?? []);
            case 'multiselect':
                return is_array($value) && !array_diff($value, $this->options ?? []);
            case 'boolean':
                return is_bool($value) || in_array($value, ['true', 'false', '1', '0']);
            case 'date':
                return strtotime($value) !== false;
            case 'color':
                return preg_match('/^#[0-9A-Fa-f]{6}$/', $value);
            case 'size':
                return is_string($value);
            default:
                return true;
        }
    }
}
