<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Services\CacheService;
use Illuminate\Support\Collection;

class CatalogRepository
{
    protected string $connection = 'catalog_db';
    protected string $readConnection = 'catalog_db_read';

    /**
     * Find category by ID with caching
     */
    public function findById(string $id): ?object
    {
        return CacheService::remember(
            "category:{$id}",
            function () use ($id) {
                return DB::connection($this->readConnection)
                    ->table('categories')
                    ->where('id', $id)
                    ->where('is_active', true)
                    ->first();
            },
            CacheService::TTL_VERY_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Find category by slug with caching
     */
    public function findBySlug(string $slug): ?object
    {
        return CacheService::remember(
            "category:slug:{$slug}",
            function () use ($slug) {
                return DB::connection($this->readConnection)
                    ->table('categories')
                    ->where('slug', $slug)
                    ->where('is_active', true)
                    ->first();
            },
            CacheService::TTL_VERY_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Create new category
     */
    public function create(array $data): object
    {
        $categoryId = DB::connection($this->connection)
            ->table('categories')
            ->insertGetId($data);

        // Invalidate cache
        CacheService::flushCatalog();

        return $this->findById($categoryId);
    }

    /**
     * Update category
     */
    public function update(string $id, array $data): bool
    {
        $result = DB::connection($this->connection)
            ->table('categories')
            ->where('id', $id)
            ->update(array_merge($data, ['updated_at' => now()]));

        // Invalidate cache
        CacheService::flushCatalog();

        return $result > 0;
    }

    /**
     * Delete category (soft delete)
     */
    public function delete(string $id): bool
    {
        $result = DB::connection($this->connection)
            ->table('categories')
            ->where('id', $id)
            ->update(['deleted_at' => now(), 'updated_at' => now()]);

        // Invalidate cache
        CacheService::flushCatalog();

        return $result > 0;
    }

    /**
     * Get category tree with caching
     */
    public function getCategoryTree(): Collection
    {
        return CacheService::remember(
            'category:tree',
            function () {
                $categories = DB::connection($this->readConnection)
                    ->table('categories')
                    ->where('is_active', true)
                    ->whereNull('deleted_at')
                    ->orderBy('parent_id')
                    ->orderBy('sort_order')
                    ->get();

                return $this->buildTree($categories);
            },
            CacheService::TTL_VERY_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Build hierarchical tree from flat collection
     */
    private function buildTree(Collection $categories, $parentId = null): Collection
    {
        return $categories
            ->where('parent_id', $parentId)
            ->map(function ($category) use ($categories) {
                $category->children = $this->buildTree($categories, $category->id);
                return $category;
            })
            ->values();
    }

    /**
     * Get main categories (root level)
     */
    public function getMainCategories(): Collection
    {
        return CacheService::remember(
            'category:main',
            function () {
                return DB::connection($this->readConnection)
                    ->table('categories')
                    ->where('parent_id', null)
                    ->where('is_active', true)
                    ->whereNull('deleted_at')
                    ->orderBy('sort_order')
                    ->get();
            },
            CacheService::TTL_VERY_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Get subcategories
     */
    public function getSubcategories(string $parentId): Collection
    {
        return CacheService::remember(
            "category:subcategories:{$parentId}",
            function () use ($parentId) {
                return DB::connection($this->readConnection)
                    ->table('categories')
                    ->where('parent_id', $parentId)
                    ->where('is_active', true)
                    ->whereNull('deleted_at')
                    ->orderBy('sort_order')
                    ->get();
            },
            CacheService::TTL_VERY_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Get category breadcrumbs
     */
    public function getBreadcrumbs(string $categoryId): Collection
    {
        return CacheService::remember(
            "category:breadcrumbs:{$categoryId}",
            function () use ($categoryId) {
                $breadcrumbs = collect();
                $current = $this->findById($categoryId);

                while ($current) {
                    $breadcrumbs->prepend($current);
                    $current = $current->parent_id ? $this->findById($current->parent_id) : null;
                }

                return $breadcrumbs;
            },
            CacheService::TTL_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Get category attributes
     */
    public function getCategoryAttributes(string $categoryId): Collection
    {
        return CacheService::remember(
            "category:attributes:{$categoryId}",
            function () use ($categoryId) {
                return DB::connection($this->readConnection)
                    ->table('category_attributes')
                    ->where('category_id', $categoryId)
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();
            },
            CacheService::TTL_VERY_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Create category attribute
     */
    public function createCategoryAttribute(array $data): object
    {
        $attributeId = DB::connection($this->connection)
            ->table('category_attributes')
            ->insertGetId($data);

        // Invalidate cache
        CacheService::flushCatalog();

        return DB::connection($this->readConnection)
            ->table('category_attributes')
            ->where('id', $attributeId)
            ->first();
    }

    /**
     * Get active promotions
     */
    public function getActivePromotions(): Collection
    {
        return CacheService::remember(
            'promotions:active',
            function () {
                return DB::connection($this->readConnection)
                    ->table('promotions')
                    ->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->orderBy('priority', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Get promotion by code
     */
    public function getPromotionByCode(string $code): ?object
    {
        return CacheService::remember(
            "promotion:code:{$code}",
            function () use ($code) {
                return DB::connection($this->readConnection)
                    ->table('promotions')
                    ->where('code', $code)
                    ->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->first();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Create promotion
     */
    public function createPromotion(array $data): object
    {
        $promotionId = DB::connection($this->connection)
            ->table('promotions')
            ->insertGetId($data);

        // Invalidate cache
        CacheService::flush([CacheService::TAG_CATALOG]);

        return DB::connection($this->readConnection)
            ->table('promotions')
            ->where('id', $promotionId)
            ->first();
    }

    /**
     * Track promotion usage
     */
    public function trackPromotionUsage(string $promotionId, string $userId, float $discountAmount): bool
    {
        $result = DB::connection($this->connection)
            ->table('promotion_usage')
            ->insert([
                'promotion_id' => $promotionId,
                'user_id' => $userId,
                'discount_amount' => $discountAmount,
                'used_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

        return $result;
    }

    /**
     * Get promotion usage statistics
     */
    public function getPromotionUsageStats(string $promotionId): array
    {
        return CacheService::remember(
            "promotion:usage:{$promotionId}",
            function () use ($promotionId) {
                return [
                    'total_uses' => DB::connection($this->readConnection)
                        ->table('promotion_usage')
                        ->where('promotion_id', $promotionId)
                        ->count(),
                    'total_discount' => DB::connection($this->readConnection)
                        ->table('promotion_usage')
                        ->where('promotion_id', $promotionId)
                        ->sum('discount_amount'),
                    'unique_users' => DB::connection($this->readConnection)
                        ->table('promotion_usage')
                        ->where('promotion_id', $promotionId)
                        ->distinct('user_id')
                        ->count('user_id'),
                ];
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Search categories
     */
    public function searchCategories(string $query): Collection
    {
        return CacheService::remember(
            "category:search:{$query}",
            function () use ($query) {
                return DB::connection($this->readConnection)
                    ->table('categories')
                    ->where('is_active', true)
                    ->whereNull('deleted_at')
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'like', '%' . $query . '%')
                          ->orWhere('description', 'like', '%' . $query . '%');
                    })
                    ->orderBy('name')
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Get category filters for product search
     */
    public function getCategoryFilters(string $categoryId): array
    {
        return CacheService::remember(
            "category:filters:{$categoryId}",
            function () use ($categoryId) {
                // Get category attributes that can be used as filters
                $attributes = $this->getCategoryAttributes($categoryId)
                    ->where('is_filterable', true);

                $filters = [];
                foreach ($attributes as $attribute) {
                    $filters[] = [
                        'id' => $attribute->id,
                        'name' => $attribute->name,
                        'type' => $attribute->type,
                        'options' => $attribute->options ? json_decode($attribute->options, true) : null
                    ];
                }

                return $filters;
            },
            CacheService::TTL_VERY_LONG,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Get category statistics
     */
    public function getCategoryStats(string $categoryId): array
    {
        return CacheService::remember(
            "category:stats:{$categoryId}",
            function () use ($categoryId) {
                // This would typically query the products database
                // For now, return basic stats
                return [
                    'total_products' => 0, // Would query products_db
                    'total_subcategories' => $this->getSubcategories($categoryId)->count(),
                    'has_promotions' => DB::connection($this->readConnection)
                        ->table('promotions')
                        ->where('category_id', $categoryId)
                        ->where('is_active', true)
                        ->where('start_date', '<=', now())
                        ->where('end_date', '>=', now())
                        ->exists(),
                ];
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Get popular categories
     */
    public function getPopularCategories(int $limit = 10): Collection
    {
        return CacheService::remember(
            "category:popular:{$limit}",
            function () use ($limit) {
                return DB::connection($this->readConnection)
                    ->table('categories')
                    ->where('is_active', true)
                    ->whereNull('deleted_at')
                    ->orderBy('view_count', 'desc')
                    ->limit($limit)
                    ->get();
            },
            CacheService::TTL_MEDIUM,
            [CacheService::TAG_CATALOG]
        );
    }

    /**
     * Update category view count
     */
    public function incrementViewCount(string $categoryId): bool
    {
        $result = DB::connection($this->connection)
            ->table('categories')
            ->where('id', $categoryId)
            ->increment('view_count');

        // Invalidate cache
        CacheService::forget("category:popular:10", [CacheService::TAG_CATALOG]);

        return $result > 0;
    }
}
