<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductRepository
{
    /**
     * Find product by source
     */
    public function findBySource(string $provider, string $sourceProductId): ?Product
    {
        return Product::where('source_provider', $provider)
            ->where('source_product_id', $sourceProductId)
            ->first();
    }

    /**
     * Find product by SKU
     */
    public function findBySku(string $sku): ?Product
    {
        return Product::where('sku', $sku)->first();
    }

    /**
     * Create product from XML data
     */
    public function createFromXml(array $data, int $importLogId): Product
    {
        DB::connection('products_db')->beginTransaction();

        try {
            $product = Product::create([
                'vendor_id' => $data['vendor_id'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'name' => $data['name'],
                'slug' => $data['slug'] ?? \Str::slug($data['name']),
                'sku' => $data['sku'] ?? null,
                'barcode' => $data['barcode'] ?? null,
                'description' => $data['description'] ?? null,
                'short_description' => $data['short_description'] ?? null,
                'price' => $data['price'] ?? 0,
                'compare_price' => $data['compare_price'] ?? null,
                'cost_price' => $data['cost_price'] ?? null,
                'stock' => $data['stock'] ?? 0,
                'weight' => $data['weight'] ?? null,
                'dimensions' => $data['dimensions'] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'is_featured' => $data['is_featured'] ?? false,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'attributes' => $data['attributes'] ?? null,
                'xml_attributes' => $data['xml_attributes'] ?? null,
                'source_provider' => $data['source_provider'],
                'source_product_id' => $data['source_product_id'],
                'source_sku' => $data['source_sku'] ?? null,
                'source_url' => $data['source_url'] ?? null,
                'is_imported' => true,
                'import_log_id' => $importLogId,
                'last_synced_at' => now(),
            ]);

            // Handle images
            if (!empty($data['images'])) {
                $this->syncImages($product, $data['images']);
            }

            // Handle variants
            if (!empty($data['variants'])) {
                $this->syncVariants($product, $data['variants']);
            }

            DB::connection('products_db')->commit();

            Log::info("Product created from XML", [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
            ]);

            return $product;

        } catch (\Exception $e) {
            DB::connection('products_db')->rollBack();
            Log::error("Failed to create product from XML", [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * Update product from XML data
     */
    public function updateFromXml(Product $product, array $data, int $importLogId): Product
    {
        DB::connection('products_db')->beginTransaction();

        try {
            $updateData = [
                'name' => $data['name'],
                'description' => $data['description'] ?? $product->description,
                'short_description' => $data['short_description'] ?? $product->short_description,
                'price' => $data['price'] ?? $product->price,
                'compare_price' => $data['compare_price'] ?? $product->compare_price,
                'stock' => $data['stock'] ?? $product->stock,
                'category_id' => $data['category_id'] ?? $product->category_id,
                'is_active' => $data['is_active'] ?? $product->is_active,
                'xml_attributes' => $data['xml_attributes'] ?? $product->xml_attributes,
                'source_url' => $data['source_url'] ?? $product->source_url,
                'last_synced_at' => now(),
                'import_log_id' => $importLogId,
            ];

            $product->update($updateData);

            // Update images if provided
            if (isset($data['images']) && !empty($data['images'])) {
                $this->syncImages($product, $data['images']);
            }

            // Update variants if provided
            if (isset($data['variants']) && !empty($data['variants'])) {
                $this->syncVariants($product, $data['variants']);
            }

            DB::connection('products_db')->commit();

            Log::info("Product updated from XML", [
                'product_id' => $product->id,
                'name' => $product->name,
            ]);

            return $product->fresh();

        } catch (\Exception $e) {
            DB::connection('products_db')->rollBack();
            Log::error("Failed to update product from XML", [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Sync product images
     */
    private function syncImages(Product $product, array $imageUrls): void
    {
        $maxImages = config('xmlimport.max_images_per_product', 10);
        $downloadImages = config('xmlimport.download_images', true);
        
        $imageUrls = array_slice($imageUrls, 0, $maxImages);
        
        if ($downloadImages) {
            $downloadedImages = [];
            
            foreach ($imageUrls as $url) {
                try {
                    $imagePath = $this->downloadImage($url, $product->id);
                    if ($imagePath) {
                        $downloadedImages[] = $imagePath;
                    }
                } catch (\Exception $e) {
                    Log::warning("Failed to download image", [
                        'product_id' => $product->id,
                        'url' => $url,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
            
            if (!empty($downloadedImages)) {
                $product->update([
                    'main_image' => $downloadedImages[0],
                    'gallery' => json_encode($downloadedImages),
                ]);
            }
        } else {
            // Just store URLs without downloading
            $product->update([
                'main_image' => $imageUrls[0] ?? null,
                'gallery' => json_encode($imageUrls),
            ]);
        }
    }

    /**
     * Download and save image
     */
    private function downloadImage(string $url, int $productId): ?string
    {
        try {
            $contents = file_get_contents($url);
            if (!$contents) {
                return null;
            }

            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $filename = 'products/' . $productId . '/' . uniqid() . '.' . $extension;
            
            Storage::disk('public')->put($filename, $contents);
            
            return 'storage/' . $filename;

        } catch (\Exception $e) {
            Log::error("Image download failed", [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Sync product variants
     */
    private function syncVariants(Product $product, array $variants): void
    {
        // This is a simplified version
        // In production, you'd want to properly handle variant creation/update
        foreach ($variants as $variantData) {
            DB::connection('products_db')->table('product_variants')->updateOrInsert(
                [
                    'product_id' => $product->id,
                    'sku' => $variantData['sku'] ?? null,
                ],
                [
                    'name' => $variantData['name'] ?? null,
                    'price' => $variantData['price'] ?? $product->price,
                    'stock' => $variantData['stock'] ?? 0,
                    'attributes' => json_encode($variantData['attributes'] ?? []),
                    'updated_at' => now(),
                ]
            );
        }
    }

    /**
     * Deactivate products not in import
     */
    public function deactivateMissingProducts(
        string $provider,
        int $importLogId,
        array $processedSourceIds
    ): int {
        $query = Product::where('source_provider', $provider)
            ->where('is_active', true);

        if (!empty($processedSourceIds)) {
            $query->whereNotIn('source_product_id', $processedSourceIds);
        }

        $count = $query->count();

        $query->update([
            'is_active' => false,
            'last_synced_at' => now(),
            'import_log_id' => $importLogId,
        ]);

        Log::info("Deactivated missing products", [
            'provider' => $provider,
            'count' => $count,
        ]);

        return $count;
    }

    /**
     * Get products by import log
     */
    public function getByImportLog(int $importLogId)
    {
        return Product::where('import_log_id', $importLogId)
            ->orderBy('created_at', 'desc')
            ->paginate(50);
    }

    /**
     * Delete product
     */
    public function delete(Product $product): bool
    {
        DB::connection('products_db')->beginTransaction();

        try {
            // Delete related data
            DB::connection('products_db')->table('product_variants')
                ->where('product_id', $product->id)
                ->delete();

            $product->delete();

            DB::connection('products_db')->commit();

            return true;

        } catch (\Exception $e) {
            DB::connection('products_db')->rollBack();
            Log::error("Failed to delete product", [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
