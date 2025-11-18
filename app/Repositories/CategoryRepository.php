<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\XmlCategoryMapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoryRepository
{
    /**
     * Find category by ID
     */
    public function find(int $id): ?Category
    {
        return Category::find($id);
    }

    /**
     * Get all active categories with full path
     */
    public function getAllWithFullPath()
    {
        return DB::connection('catalog_db')
            ->table('categories')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function($category) {
                $category->full_path = $this->buildFullPath($category->id);
                return $category;
            });
    }

    /**
     * Build full category path
     */
    public function buildFullPath(int $categoryId): string
    {
        $parents = [];
        $currentId = $categoryId;

        while ($currentId) {
            $category = DB::connection('catalog_db')
                ->table('categories')
                ->find($currentId);
            
            if ($category) {
                array_unshift($parents, $category->name);
                $currentId = $category->parent_id;
            } else {
                break;
            }
        }

        return implode(' > ', $parents);
    }

    /**
     * Find category mapping
     */
    public function findMapping(
        string $provider,
        ?string $externalId,
        string $externalName
    ): ?XmlCategoryMapping {
        return XmlCategoryMapping::where('provider', $provider)
            ->where(function($query) use ($externalId, $externalName) {
                if ($externalId) {
                    $query->where('external_category_id', $externalId);
                }
                $query->orWhere('external_category_name', $externalName);
            })
            ->where('is_active', true)
            ->first();
    }

    /**
     * Auto-map category using fuzzy matching
     */
    public function autoMapCategory(
        string $provider,
        ?string $externalId,
        string $externalName,
        ?string $externalPath = null,
        int $threshold = 70
    ): ?XmlCategoryMapping {
        // Check existing mapping
        $existing = $this->findMapping($provider, $externalId, $externalName);
        if ($existing && $existing->local_category_id) {
            return $existing;
        }

        // Get all categories for matching
        $categories = $this->getAllWithFullPath();
        
        $bestMatch = null;
        $bestScore = 0;

        $searchText = $this->normalizeText($externalPath ?: $externalName);

        foreach ($categories as $category) {
            $categoryText = $this->normalizeText($category->full_path);
            
            // Calculate similarity using multiple algorithms
            $levenScore = $this->calculateLevenshteinSimilarity($searchText, $categoryText);
            $simTextScore = $this->calculateSimilarTextScore($searchText, $categoryText);
            $wordScore = $this->calculateWordMatchScore($searchText, $categoryText);
            
            // Weighted average
            $finalScore = ($levenScore * 0.3) + ($simTextScore * 0.3) + ($wordScore * 0.4);

            if ($finalScore > $bestScore && $finalScore >= $threshold) {
                $bestScore = $finalScore;
                $bestMatch = $category;
            }
        }

        // Create or update mapping
        if ($bestMatch) {
            $mapping = XmlCategoryMapping::updateOrCreate(
                [
                    'provider' => $provider,
                    'external_category_id' => $externalId,
                    'external_category_name' => $externalName,
                ],
                [
                    'external_category_path' => $externalPath,
                    'local_category_id' => $bestMatch->id,
                    'mapping_type' => 'auto',
                    'similarity_score' => round($bestScore),
                    'is_active' => true,
                ]
            );

            Log::info("Auto-mapped category", [
                'provider' => $provider,
                'external' => $externalName,
                'local' => $bestMatch->name,
                'score' => round($bestScore),
            ]);

            return $mapping;
        }

        // No good match found, create unmapped entry
        return XmlCategoryMapping::updateOrCreate(
            [
                'provider' => $provider,
                'external_category_id' => $externalId,
                'external_category_name' => $externalName,
            ],
            [
                'external_category_path' => $externalPath,
                'local_category_id' => null,
                'mapping_type' => 'unmapped',
                'similarity_score' => 0,
                'is_active' => true,
            ]
        );
    }

    /**
     * Normalize text for comparison
     */
    private function normalizeText(string $text): string
    {
        // Turkish character mapping
        $map = [
            'ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's',
            'ğ' => 'g', 'Ğ' => 'g', 'ü' => 'u', 'Ü' => 'u',
            'ö' => 'o', 'Ö' => 'o', 'ç' => 'c', 'Ç' => 'c',
            '&' => '', '-' => ' ', '_' => ' ', '/' => ' ',
            '|' => ' ', '>' => ' ',
        ];

        $text = str_replace(array_keys($map), array_values($map), $text);
        $text = mb_strtolower($text);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }

    /**
     * Calculate Levenshtein similarity
     */
    private function calculateLevenshteinSimilarity(string $str1, string $str2): float
    {
        $maxLen = max(mb_strlen($str1), mb_strlen($str2));
        if ($maxLen == 0) return 100;

        $distance = levenshtein($str1, $str2);
        return max(0, (1 - $distance / $maxLen) * 100);
    }

    /**
     * Calculate similar_text score
     */
    private function calculateSimilarTextScore(string $str1, string $str2): float
    {
        similar_text($str1, $str2, $percent);
        return $percent;
    }

    /**
     * Calculate word match score
     */
    private function calculateWordMatchScore(string $str1, string $str2): float
    {
        $words1 = array_filter(explode(' ', $str1), fn($w) => mb_strlen($w) > 2);
        $words2 = array_filter(explode(' ', $str2), fn($w) => mb_strlen($w) > 2);

        if (empty($words1) || empty($words2)) {
            return 0;
        }

        $matches = 0;
        foreach ($words1 as $word1) {
            foreach ($words2 as $word2) {
                if ($word1 === $word2 || strpos($word2, $word1) !== false || strpos($word1, $word2) !== false) {
                    $matches++;
                    break;
                }
            }
        }

        return ($matches / max(count($words1), count($words2))) * 100;
    }

    /**
     * Get unmapped categories for provider
     */
    public function getUnmappedCategories(string $provider)
    {
        return XmlCategoryMapping::where('provider', $provider)
            ->whereNull('local_category_id')
            ->where('is_active', true)
            ->orderBy('product_count', 'desc')
            ->get();
    }

    /**
     * Manual category mapping
     */
    public function manualMap(int $mappingId, int $localCategoryId): bool
    {
        $mapping = XmlCategoryMapping::find($mappingId);
        if (!$mapping) {
            return false;
        }

        $mapping->update([
            'local_category_id' => $localCategoryId,
            'mapping_type' => 'manual',
            'is_verified' => true,
        ]);

        return true;
    }

    /**
     * Get default category ID from config
     */
    public function getDefaultCategoryId(): ?int
    {
        return config('xmlimport.default_category_id');
    }
}

