<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageService;

class ProcessProductImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes
    public $tries = 3;
    public $backoff = [60, 120, 300]; // Retry after 1, 2, 5 minutes

    protected string $originalPath;
    protected string $path;
    protected string $filename;
    protected string $productId;
    protected string $vendorId;
    protected string $categorySlug;

    /**
     * Create a new job instance.
     */
    public function __construct(
        string $originalPath,
        string $path,
        string $filename,
        string $productId,
        string $vendorId,
        string $categorySlug
    ) {
        $this->originalPath = $originalPath;
        $this->path = $path;
        $this->filename = $filename;
        $this->productId = $productId;
        $this->vendorId = $vendorId;
        $this->categorySlug = $categorySlug;
        
        // Set queue name
        $this->onQueue('image-processing');
    }

    /**
     * Execute the job.
     */
    public function handle(ImageService $imageService): void
    {
        try {
            Log::info('Starting image processing job', [
                'original_path' => $this->originalPath,
                'product_id' => $this->productId,
                'vendor_id' => $this->vendorId,
                'category_slug' => $this->categorySlug
            ]);

            // Check if original image exists
            if (!Storage::disk('local')->exists($this->originalPath)) {
                throw new \Exception('Original image not found: ' . $this->originalPath);
            }

            // Generate image variants
            $result = $imageService->generateImageVariants(
                $this->originalPath,
                $this->path,
                $this->filename
            );

            if (!$result['success']) {
                throw new \Exception('Failed to generate image variants: ' . $result['error']);
            }

            // Store image metadata in database
            $this->storeImageMetadata($result['variants']);

            Log::info('Image processing job completed successfully', [
                'product_id' => $this->productId,
                'variants' => $result['variants']
            ]);

        } catch (\Exception $e) {
            Log::error('Image processing job failed', [
                'original_path' => $this->originalPath,
                'product_id' => $this->productId,
                'error' => $e->getMessage(),
                'attempt' => $this->attempts()
            ]);

            // If this is the final attempt, clean up the original file
            if ($this->attempts() >= $this->tries) {
                $this->cleanupFailedProcessing();
            }

            throw $e;
        }
    }

    /**
     * Store image metadata in database
     */
    private function storeImageMetadata(array $variants): void
    {
        try {
            // This would typically store in the products database
            // For now, we'll just log the metadata
            $metadata = [
                'product_id' => $this->productId,
                'vendor_id' => $this->vendorId,
                'category_slug' => $this->categorySlug,
                'original_path' => $this->originalPath,
                'variants' => $variants,
                'processed_at' => now()
            ];

            Log::info('Image metadata stored', $metadata);

            // In a real implementation, you would store this in the database:
            // DB::connection('products_db')
            //     ->table('product_images')
            //     ->insert($metadata);

        } catch (\Exception $e) {
            Log::error('Failed to store image metadata', [
                'product_id' => $this->productId,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Clean up failed processing
     */
    private function cleanupFailedProcessing(): void
    {
        try {
            // Remove the original file if processing failed completely
            if (Storage::disk('local')->exists($this->originalPath)) {
                Storage::disk('local')->delete($this->originalPath);
            }

            Log::info('Cleaned up failed image processing', [
                'original_path' => $this->originalPath,
                'product_id' => $this->productId
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to cleanup after processing failure', [
                'original_path' => $this->originalPath,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Image processing job failed permanently', [
            'original_path' => $this->originalPath,
            'product_id' => $this->productId,
            'vendor_id' => $this->vendorId,
            'category_slug' => $this->categorySlug,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        // Clean up any partial processing
        $this->cleanupFailedProcessing();

        // Notify admin or vendor about the failure
        $this->notifyFailure($exception);
    }

    /**
     * Notify about processing failure
     */
    private function notifyFailure(\Throwable $exception): void
    {
        // This would typically send an email or notification
        // For now, we'll just log it
        Log::critical('Image processing failure notification', [
            'product_id' => $this->productId,
            'vendor_id' => $this->vendorId,
            'error' => $exception->getMessage(),
            'action_required' => 'Manual image processing may be needed'
        ]);
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return [
            'image-processing',
            'product:' . $this->productId,
            'vendor:' . $this->vendorId,
            'category:' . $this->categorySlug
        ];
    }

    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public function backoff(): array
    {
        return $this->backoff;
    }

    /**
     * Get the timeout for the job.
     */
    public function timeout(): int
    {
        return $this->timeout;
    }
}
