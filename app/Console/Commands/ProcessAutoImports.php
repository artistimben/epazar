<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use SimpleXMLElement;

class ProcessAutoImports extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto-import:process {--force : Force process all imports regardless of schedule}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process scheduled auto imports';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting auto import processing...');

        $query = DB::table('auto_imports')
            ->where('is_active', true)
            ->where('status', 'active');

        if (!$this->option('force')) {
            $query->where('next_run_at', '<=', now());
        }

        $autoImports = $query->get();

        if ($autoImports->isEmpty()) {
            $this->info('No auto imports to process.');
            return;
        }

        $this->info("Found {$autoImports->count()} auto imports to process.");

        foreach ($autoImports as $autoImport) {
            $this->processAutoImport($autoImport);
        }

        $this->info('Auto import processing completed.');
    }

    /**
     * Process a single auto import
     */
    private function processAutoImport($autoImport)
    {
        $this->info("Processing auto import: {$autoImport->name}");

        try {
            // Create import log
            $logId = DB::table('auto_import_logs')->insertGetId([
                'auto_import_id' => $autoImport->id,
                'status' => 'running',
                'started_at' => now(),
                'total_found' => 0,
                'total_imported' => 0,
                'total_updated' => 0,
                'total_errors' => 0,
                'error_log' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Fetch data
            $data = $this->fetchData($autoImport);
            
            // Process data
            $result = $this->processData($autoImport, $data);

            // Update log
            DB::table('auto_import_logs')
                ->where('id', $logId)
                ->update([
                    'status' => 'completed',
                    'finished_at' => now(),
                    'total_found' => $result['total_found'],
                    'total_imported' => $result['total_imported'],
                    'total_updated' => $result['total_updated'],
                    'total_errors' => $result['total_errors'],
                    'error_log' => json_encode([
                        'errors' => $result['errors'],
                        'warnings' => $result['warnings'] ?? []
                    ]),
                    'updated_at' => now(),
                ]);

            // Update auto import
            DB::table('auto_imports')
                ->where('id', $autoImport->id)
                ->update([
                    'last_run_at' => now(),
                    'next_run_at' => $this->calculateNextRun($autoImport->import_frequency),
                    'total_imported' => DB::raw('total_imported + ' . $result['total_imported']),
                    'updated_at' => now(),
                ]);

            $this->info("Completed: {$result['total_imported']} products imported, {$result['total_errors']} errors");

        } catch (\Exception $e) {
            $this->error("Error processing auto import {$autoImport->name}: " . $e->getMessage());

            // Update log with error
            if (isset($logId)) {
                DB::table('auto_import_logs')
                    ->where('id', $logId)
                    ->update([
                        'status' => 'failed',
                        'finished_at' => now(),
                        'error_log' => json_encode(['errors' => ['Genel hata: ' . $e->getMessage()]]),
                        'updated_at' => now(),
                    ]);
            }

            // Update auto import status
            DB::table('auto_imports')
                ->where('id', $autoImport->id)
                ->update([
                    'status' => 'error',
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Fetch data from source
     */
    private function fetchData($autoImport)
    {
        $headers = [];
        
        if ($autoImport->headers) {
            $headers = json_decode($autoImport->headers, true);
        }

        if ($autoImport->api_key) {
            $headers['Authorization'] = 'Bearer ' . $autoImport->api_key;
        }

        $response = Http::withHeaders($headers)
            ->timeout(60)
            ->get($autoImport->source_url);

        if (!$response->successful()) {
            throw new \Exception('Failed to fetch data: HTTP ' . $response->status());
        }

        return $response->body();
    }

    /**
     * Process fetched data
     */
    private function processData($autoImport, $data)
    {
        $result = [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 0,
            'errors' => [],
            'warnings' => []
        ];

        try {
            switch ($autoImport->source_type) {
                case 'xml_feed':
                    $result = $this->processXMLFeed($autoImport, $data);
                    break;
                case 'api':
                    $result = $this->processAPI($autoImport, $data);
                    break;
                case 'url':
                    $result = $this->processURL($autoImport, $data);
                    break;
            }
        } catch (\Exception $e) {
            $result['errors'][] = 'Data processing error: ' . $e->getMessage();
            $result['total_errors']++;
        }

        return $result;
    }

    /**
     * Process XML feed data
     */
    private function processXMLFeed($autoImport, $xmlData)
    {
        $result = [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 0,
            'errors' => [],
            'warnings' => []
        ];

        try {
            $xml = new SimpleXMLElement($xmlData);
            
            if (isset($xml->products)) {
                $result['total_found'] = count($xml->products->product);
                
                foreach ($xml->products->product as $productXML) {
                    try {
                        if ($this->importProductFromXML($autoImport, $productXML)) {
                            $result['total_imported']++;
                        }
                    } catch (\Exception $e) {
                        $result['errors'][] = 'Product import error: ' . $e->getMessage();
                        $result['total_errors']++;
                    }
                }
            }
        } catch (\Exception $e) {
            $result['errors'][] = 'XML parse error: ' . $e->getMessage();
            $result['total_errors']++;
        }

        return $result;
    }

    /**
     * Process API data
     */
    private function processAPI($autoImport, $apiData)
    {
        $result = [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 0,
            'errors' => [],
            'warnings' => []
        ];

        try {
            $data = json_decode($apiData, true);
            
            if (isset($data['products'])) {
                $result['total_found'] = count($data['products']);
                
                foreach ($data['products'] as $productData) {
                    try {
                        if ($this->importProductFromAPI($autoImport, $productData)) {
                            $result['total_imported']++;
                        }
                    } catch (\Exception $e) {
                        $result['errors'][] = 'Product import error: ' . $e->getMessage();
                        $result['total_errors']++;
                    }
                }
            }
        } catch (\Exception $e) {
            $result['errors'][] = 'API parse error: ' . $e->getMessage();
            $result['total_errors']++;
        }

        return $result;
    }

    /**
     * Process URL data (placeholder)
     */
    private function processURL($autoImport, $htmlData)
    {
        return [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 1,
            'errors' => ['URL scraping not implemented yet'],
            'warnings' => []
        ];
    }

    /**
     * Import product from XML
     */
    private function importProductFromXML($autoImport, $productXML)
    {
        // Parse product data
        $productData = [
            'name' => (string) $productXML->name,
            'description' => (string) $productXML->description,
            'price' => (float) $productXML->price,
            'stock_quantity' => (int) $productXML->stock_quantity,
            'category' => (string) $productXML->category,
            'sku' => (string) $productXML->sku,
        ];

        return $this->importProduct($autoImport, $productData);
    }

    /**
     * Import product from API
     */
    private function importProductFromAPI($autoImport, $productData)
    {
        // Apply field mapping if exists
        if ($autoImport->field_mapping) {
            $fieldMapping = json_decode($autoImport->field_mapping, true);
            $mappedData = [];
            
            foreach ($fieldMapping as $sourceField => $targetField) {
                if (isset($productData[$sourceField])) {
                    $mappedData[$targetField] = $productData[$sourceField];
                }
            }
            
            $productData = $mappedData;
        }

        return $this->importProduct($autoImport, $productData);
    }

    /**
     * Import product to database
     */
    private function importProduct($autoImport, $productData)
    {
        try {
            // Check if product exists (by SKU)
            $existingProduct = null;
            if ($autoImport->update_existing && isset($productData['sku']) && $productData['sku']) {
                $existingProduct = DB::table('products')
                    ->where('sku', $productData['sku'])
                    ->where('vendor_id', $autoImport->vendor_id)
                    ->first();
            }

            // Category mapping
            $categoryId = null;
            if (isset($productData['category'])) {
                $categoryName = $productData['category'];
                
                // Apply category mapping if exists
                if ($autoImport->category_mapping) {
                    $categoryMapping = json_decode($autoImport->category_mapping, true);
                    if (isset($categoryMapping[$categoryName])) {
                        $categoryName = $categoryMapping[$categoryName];
                    }
                }

                $category = DB::table('categories')
                    ->where('name', $categoryName)
                    ->first();
                
                if (!$category) {
                    // Create new category
                    $categoryId = DB::table('categories')->insertGetId([
                        'name' => $categoryName,
                        'slug' => \Illuminate\Support\Str::slug($categoryName),
                        'description' => '',
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $categoryId = $category->id;
                }
            }

            // Prepare product data
            $productDataToInsert = [
                'vendor_id' => $autoImport->vendor_id,
                'category_id' => $categoryId,
                'name' => $productData['name'] ?? 'İsimsiz Ürün',
                'slug' => \Illuminate\Support\Str::slug($productData['name'] ?? 'isimsiz-urun'),
                'description' => $productData['description'] ?? '',
                'price' => $productData['price'] ?? 0,
                'stock_quantity' => $productData['stock_quantity'] ?? 0,
                'sku' => $productData['sku'] ?? 'AUTO-' . time(),
                'is_active' => $autoImport->auto_activate,
                'updated_at' => now(),
            ];

            if ($existingProduct) {
                // Update existing product
                DB::table('products')
                    ->where('id', $existingProduct->id)
                    ->update($productDataToInsert);
                return true;
            } else {
                // Create new product
                $productDataToInsert['created_at'] = now();
                DB::table('products')->insert($productDataToInsert);
                return true;
            }

        } catch (\Exception $e) {
            throw new \Exception('Product import failed: ' . $e->getMessage());
        }
    }

    /**
     * Calculate next run time
     */
    private function calculateNextRun($frequency)
    {
        $now = Carbon::now();
        
        switch ($frequency) {
            case 'hourly':
                return $now->addHour();
            case 'daily':
                return $now->addDay();
            case 'weekly':
                return $now->addWeek();
            case 'monthly':
                return $now->addMonth();
            default:
                return $now->addDay();
        }
    }
}
