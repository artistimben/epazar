<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Carbon\Carbon;

class ImageService
{
    protected ImageManager $imageManager;
    protected string $basePath = 'storage/app/vendors';

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Upload product image with intelligent organization
     */
    public function uploadProductImage($file, string $vendorId, string $categorySlug, string $productId): array
    {
        try {
            // Validate file
            $this->validateImageFile($file);

            // Generate organized path structure
            $path = $this->generateOrganizedPath($vendorId, $categorySlug, $productId);
            
            // Generate hash-based filename
            $filename = $this->generateHashFilename($file);
            
            // Store original image
            $originalPath = $this->storeOriginalImage($file, $path, $filename);
            
            // Queue processing for creating variants
            $this->queueImageProcessing($originalPath, $path, $filename);
            
            return [
                'success' => true,
                'original_path' => $originalPath,
                'filename' => $filename,
                'path' => $path,
                'message' => 'Image uploaded successfully. Processing variants in background.'
            ];
            
        } catch (\Exception $e) {
            Log::error('Image upload failed', [
                'vendor_id' => $vendorId,
                'category_slug' => $categorySlug,
                'product_id' => $productId,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate organized path structure
     */
    private function generateOrganizedPath(string $vendorId, string $categorySlug, string $productId): string
    {
        $year = Carbon::now()->format('Y');
        $month = Carbon::now()->format('m');
        
        return "{$vendorId}/categories/{$categorySlug}/{$year}/{$month}/{$productId}";
    }

    /**
     * Generate hash-based filename
     */
    private function generateHashFilename($file): string
    {
        $timestamp = Carbon::now()->format('YmdHis');
        $hash = hash('sha256', $file->getContent() . $timestamp);
        $extension = $file->getClientOriginalExtension();
        
        return "{$timestamp}_{$hash}.{$extension}";
    }

    /**
     * Store original image
     */
    private function storeOriginalImage($file, string $path, string $filename): string
    {
        $fullPath = "{$path}/original/{$filename}";
        
        Storage::disk('local')->put($fullPath, file_get_contents($file));
        
        return $fullPath;
    }

    /**
     * Queue image processing for variants
     */
    private function queueImageProcessing(string $originalPath, string $path, string $filename): void
    {
        // Dispatch job to process image variants asynchronously
        \App\Jobs\ProcessProductImage::dispatch(
            $originalPath,
            $path,
            $filename,
            $this->extractProductIdFromPath($path),
            $this->extractVendorIdFromPath($path),
            $this->extractCategorySlugFromPath($path)
        );
    }

    /**
     * Extract product ID from path
     */
    private function extractProductIdFromPath(string $path): string
    {
        $parts = explode('/', $path);
        return end($parts);
    }

    /**
     * Extract vendor ID from path
     */
    private function extractVendorIdFromPath(string $path): string
    {
        $parts = explode('/', $path);
        return $parts[0];
    }

    /**
     * Extract category slug from path
     */
    private function extractCategorySlugFromPath(string $path): string
    {
        $parts = explode('/', $path);
        return $parts[2]; // vendor/categories/{category_slug}/...
    }

    /**
     * Generate image variants (thumbnail, medium, large)
     */
    public function generateImageVariants(string $originalPath, string $path, string $filename): array
    {
        try {
            $originalFullPath = Storage::disk('local')->path($originalPath);
            
            if (!file_exists($originalFullPath)) {
                throw new \Exception('Original image not found');
            }

            $image = $this->imageManager->read($originalFullPath);
            $variants = [];

            // Generate thumbnail (150x150)
            $thumbnail = clone $image;
            $thumbnail->scaleDown(150, 150);
            $thumbnailPath = "{$path}/thumbnails/{$filename}";
            $this->saveOptimizedImage($thumbnail, $thumbnailPath, 80);
            $variants['thumbnail'] = $thumbnailPath;

            // Generate medium (500x500)
            $medium = clone $image;
            $medium->scaleDown(500, 500);
            $mediumPath = "{$path}/medium/{$filename}";
            $this->saveOptimizedImage($medium, $mediumPath, 85);
            $variants['medium'] = $mediumPath;

            // Generate large (1200x1200)
            $large = clone $image;
            $large->scaleDown(1200, 1200);
            $largePath = "{$path}/large/{$filename}";
            $this->saveOptimizedImage($large, $largePath, 90);
            $variants['large'] = $largePath;

            Log::info('Image variants generated successfully', [
                'original_path' => $originalPath,
                'variants' => $variants
            ]);

            return [
                'success' => true,
                'variants' => $variants
            ];

        } catch (\Exception $e) {
            Log::error('Image variant generation failed', [
                'original_path' => $originalPath,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Save optimized image
     */
    private function saveOptimizedImage($image, string $path, int $quality): void
    {
        $fullPath = Storage::disk('local')->path($path);
        $directory = dirname($fullPath);
        
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Convert to WebP format for better compression
        $image->toWebp($quality)->save($fullPath);
    }

    /**
     * Delete product images
     */
    public function deleteProductImages(string $productId, string $vendorId, string $categorySlug): bool
    {
        try {
            $year = Carbon::now()->format('Y');
            $month = Carbon::now()->format('m');
            $path = "{$vendorId}/categories/{$categorySlug}/{$year}/{$month}/{$productId}";
            
            // Delete all variants
            $variants = ['original', 'thumbnails', 'medium', 'large'];
            
            foreach ($variants as $variant) {
                $variantPath = "{$path}/{$variant}";
                
                if (Storage::disk('local')->exists($variantPath)) {
                    Storage::disk('local')->deleteDirectory($variantPath);
                }
            }
            
            // Clean up empty directories
            $this->cleanupEmptyDirectories($path);
            
            Log::info('Product images deleted successfully', [
                'product_id' => $productId,
                'path' => $path
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Product images deletion failed', [
                'product_id' => $productId,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    /**
     * Clean up empty directories
     */
    private function cleanupEmptyDirectories(string $path): void
    {
        $pathParts = explode('/', $path);
        
        for ($i = count($pathParts); $i > 0; $i--) {
            $currentPath = implode('/', array_slice($pathParts, 0, $i));
            
            if (Storage::disk('local')->exists($currentPath)) {
                $files = Storage::disk('local')->files($currentPath);
                $directories = Storage::disk('local')->directories($currentPath);
                
                if (empty($files) && empty($directories)) {
                    Storage::disk('local')->deleteDirectory($currentPath);
                } else {
                    break; // Stop if directory is not empty
                }
            }
        }
    }

    /**
     * Get image URL for display
     */
    public function getImageUrl(string $path, string $variant = 'medium'): string
    {
        if (empty($path)) {
            return $this->getDefaultImageUrl();
        }

        // Convert path to URL format
        $urlPath = str_replace('storage/app/', 'storage/', $path);
        
        // Replace original with variant if needed
        if ($variant !== 'original') {
            $urlPath = str_replace('/original/', "/{$variant}/", $urlPath);
        }

        return url($urlPath);
    }

    /**
     * Get default placeholder image URL
     */
    public function getDefaultImageUrl(): string
    {
        return url('images/placeholder-product.jpg');
    }

    /**
     * Validate image file
     */
    private function validateImageFile($file): void
    {
        if (!$file) {
            throw new \Exception('No file provided');
        }

        if (!$file->isValid()) {
            throw new \Exception('Invalid file upload');
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed.');
        }

        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if ($file->getSize() > $maxSize) {
            throw new \Exception('File size too large. Maximum size is 5MB.');
        }
    }

    /**
     * Resize image to specific dimensions
     */
    public function resizeImage(string $imagePath, int $width, int $height, bool $maintainAspectRatio = true): string
    {
        try {
            $fullPath = Storage::disk('local')->path($imagePath);
            
            if (!file_exists($fullPath)) {
                throw new \Exception('Image not found');
            }

            $image = $this->imageManager->read($fullPath);
            
            if ($maintainAspectRatio) {
                $image->scaleDown($width, $height);
            } else {
                $image->resize($width, $height);
            }

            $resizedPath = str_replace('.', "_resized_{$width}x{$height}.", $imagePath);
            $this->saveOptimizedImage($image, $resizedPath, 85);
            
            return $resizedPath;
            
        } catch (\Exception $e) {
            Log::error('Image resize failed', [
                'image_path' => $imagePath,
                'width' => $width,
                'height' => $height,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    /**
     * Get image statistics
     */
    public function getImageStats(string $path): array
    {
        try {
            $fullPath = Storage::disk('local')->path($path);
            
            if (!file_exists($fullPath)) {
                return ['error' => 'Image not found'];
            }

            $image = $this->imageManager->read($fullPath);
            $size = filesize($fullPath);
            
            return [
                'width' => $image->width(),
                'height' => $image->height(),
                'size_bytes' => $size,
                'size_mb' => round($size / (1024 * 1024), 2),
                'format' => $image->origin()->mediaType(),
                'path' => $path
            ];
            
        } catch (\Exception $e) {
            Log::error('Image stats failed', [
                'path' => $path,
                'error' => $e->getMessage()
            ]);
            
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Optimize image for web
     */
    public function optimizeForWeb(string $imagePath, int $quality = 85): string
    {
        try {
            $fullPath = Storage::disk('local')->path($imagePath);
            
            if (!file_exists($fullPath)) {
                throw new \Exception('Image not found');
            }

            $image = $this->imageManager->read($fullPath);
            
            // Convert to WebP if not already
            $optimizedPath = str_replace(['.jpg', '.jpeg', '.png', '.gif'], '.webp', $imagePath);
            $optimizedFullPath = Storage::disk('local')->path($optimizedPath);
            
            $image->toWebp($quality)->save($optimizedFullPath);
            
            Log::info('Image optimized for web', [
                'original_path' => $imagePath,
                'optimized_path' => $optimizedPath,
                'quality' => $quality
            ]);
            
            return $optimizedPath;
            
        } catch (\Exception $e) {
            Log::error('Image optimization failed', [
                'image_path' => $imagePath,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
}
