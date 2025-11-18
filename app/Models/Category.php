<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Category extends Model
{
    use HasFactory;
    
    protected $connection = 'catalog_db';
    
    protected $fillable = [
        'name', 'slug', 'description', 'image', 'icon', 'parent_id', 'sort_order',
        'is_active', 'is_featured', 'meta_title', 'meta_description', 'seo_data'
    ];
    
    protected $casts = [
        'seo_data' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];
    
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }
    
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Attributes defined for products in this category
     */
    public function attributes(): HasMany
    {
        return $this->hasMany(CategoryAttribute::class);
    }
    
    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }
    
    // Searchable configuration for Scout
    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,
            'parent_id' => $this->parent_id,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
        ];
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
    
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }
    
    public function scopeChildren($query, $parentId)
    {
        return $query->where('parent_id', $parentId);
    }
    
    // Accessors
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/categories/' . $this->image);
        }
        // Icon-based fallback instead of image file
        return null;
    }
    
    public function getIconUrlAttribute()
    {
        if ($this->icon) {
            return asset('storage/categories/icons/' . $this->icon);
        }
        return null;
    }
    
    public function getProductsCountAttribute()
    {
        return $this->products()->active()->count();
    }
    
    public function getChildrenCountAttribute()
    {
        return $this->children()->active()->count();
    }
    
    /**
     * Total number of subcategories (all descendants)
     */
    public function getTotalSubcategoriesCountAttribute(): int
    {
        return $this->getDescendants()->count();
    }

    /**
     * Total number of products in this category and all descendants
     */
    public function getTotalProductsCountAttribute(): int
    {
        $ids = $this->getDescendants()->pluck('id')->push($this->id)->all();
        // Show total products regardless of active status for overview statistics
        return Product::whereIn('category_id', $ids)->count();
    }

    /**
     * Active products in this category and all descendants
     */
    public function getActiveProductsCountAttribute(): int
    {
        $ids = $this->getDescendants()->pluck('id')->push($this->id)->all();
        return Product::whereIn('category_id', $ids)->where('is_active', true)->count();
    }

    // Methods for tree structure
    public function isRoot()
    {
        return is_null($this->parent_id);
    }
    
    public function isChild()
    {
        return !is_null($this->parent_id);
    }
    
    public function hasChildren()
    {
        return $this->children()->active()->exists();
    }
    
    public function getAncestors()
    {
        $ancestors = collect();
        $category = $this->parent;
        
        while ($category) {
            $ancestors->prepend($category);
            $category = $category->parent;
        }
        
        return $ancestors;
    }
    
    public function getDescendants()
    {
        $descendants = collect();
        
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getDescendants());
        }
        
        return $descendants;
    }
    
    public function getBreadcrumb()
    {
        $breadcrumb = $this->getAncestors();
        $breadcrumb->push($this);
        return $breadcrumb;
    }

    /**
     * Accessor: path (alias used by controller)
     */
    public function getPathAttribute(): Collection
    {
        return $this->getBreadcrumb();
    }

    /**
     * Accessor: subcategories structure used by the category view
     * Each child includes product count and a simple list of its children names
     */
    public function getSubcategoriesAttribute(): Collection
    {
        return $this->children()
            ->withCount(['products as products_count' => function ($q) {
                $q->where('is_active', true);
            }])
            ->with(['children' => function ($q) {
                $q->select(['id', 'name', 'slug', 'parent_id']);
            }])
            ->get()
            ->map(function ($child) {
                $child->sub_subcategories = $child->children->pluck('name')->all();
                return $child;
            });
    }
}