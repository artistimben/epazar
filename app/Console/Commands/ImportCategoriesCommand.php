<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ImportCategoriesCommand extends Command
{
    protected $signature = 'categories:import {--file=storage/app/trendyol_categories.json}';
    protected $description = 'Import categories from Trendyol JSON file with full hierarchy';

    private $processedCategories = [];
    private $stats = [
        'total' => 0,
        'imported' => 0,
        'skipped' => 0,
        'errors' => 0,
    ];

    public function handle()
    {
        $filePath = base_path($this->option('file'));
        
        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return 1;
        }

        $this->info("Starting category import from: {$filePath}");
        $this->info("Reading JSON file...");

        try {
            // Read the file in chunks to handle large files
            $jsonContent = $this->readFileInChunks($filePath);
            $data = json_decode($jsonContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->error("JSON parse error: " . json_last_error_msg());
                return 1;
            }

            if (!isset($data['categories']) || !is_array($data['categories'])) {
                $this->error("Invalid JSON structure. Expected 'categories' array.");
                return 1;
            }

            $categories = $data['categories'];
            $this->stats['total'] = count($categories);

            $this->info("Found {$this->stats['total']} categories to import");
            $this->newLine();

            // Disable foreign key checks temporarily for bulk insert
            DB::connection('products_db')->statement('SET FOREIGN_KEY_CHECKS=0;');

            // Clear existing categories
            $this->warn("Truncating existing categories...");
            DB::connection('products_db')->table('categories')->truncate();

            // Import categories in batches, sorted by level to ensure parents exist first
            $this->importCategoriesByLevel($categories);

            // Re-enable foreign key checks
            DB::connection('products_db')->statement('SET FOREIGN_KEY_CHECKS=1;');

            $this->displayStats();

            return 0;

        } catch (\Exception $e) {
            $this->error("Import failed: " . $e->getMessage());
            $this->error($e->getTraceAsString());
            DB::connection('products_db')->statement('SET FOREIGN_KEY_CHECKS=1;');
            return 1;
        }
    }

    private function readFileInChunks($filePath, $chunkSize = 8192)
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \Exception("Cannot open file: {$filePath}");
        }

        $content = '';
        while (!feof($handle)) {
            $content .= fread($handle, $chunkSize);
        }
        fclose($handle);

        return $content;
    }

    private function importCategoriesByLevel($categories)
    {
        // Group categories by level
        $categoriesByLevel = [];
        foreach ($categories as $category) {
            $level = $category['level'] ?? 1;
            if (!isset($categoriesByLevel[$level])) {
                $categoriesByLevel[$level] = [];
            }
            $categoriesByLevel[$level][] = $category;
        }

        // Sort levels
        ksort($categoriesByLevel);

        // Import level by level
        $bar = $this->output->createProgressBar($this->stats['total']);
        $bar->start();

        foreach ($categoriesByLevel as $level => $levelCategories) {
            $count = count($levelCategories);
            $this->info("\nImporting level {$level} categories ({$count} items)...");
            
            foreach ($levelCategories as $categoryData) {
                $this->importCategory($categoryData);
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine(2);
    }

    private function importCategory($data)
    {
        try {
            $trendyolId = $data['id'];

            // Check if already processed
            if (isset($this->processedCategories[$trendyolId])) {
                $this->stats['skipped']++;
                return;
            }

            // Generate slug from name
            $slug = $this->generateUniqueSlug($data['name']);

            // Prepare category data
            $categoryData = [
                'id' => $trendyolId, // Preserve Trendyol ID
                'name' => $data['name'],
                'slug' => $slug,
                'parent_id' => $data['parent_id'] ?? null,
                'sort_order' => $data['level'] ?? 0,
                'is_active' => true,
                'description' => null,
                'meta_title' => $data['name'],
                'meta_description' => $data['path'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert category
            DB::connection('products_db')->table('categories')->insert($categoryData);

            $this->processedCategories[$trendyolId] = true;
            $this->stats['imported']++;

        } catch (\Exception $e) {
            $this->stats['errors']++;
            $this->warn("\nError importing category '{$data['name']}': " . $e->getMessage());
        }
    }

    private function generateUniqueSlug($name, $attempt = 0)
    {
        // Turkish character replacement
        $turkishChars = ['ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç'];
        $replacements = ['i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c'];
        $name = str_replace($turkishChars, $replacements, $name);

        $slug = Str::slug($name);

        if ($attempt > 0) {
            $slug .= '-' . $attempt;
        }

        // Check if slug exists in processed categories
        $exists = DB::connection('products_db')->table('categories')->where('slug', $slug)->exists();

        if ($exists) {
            return $this->generateUniqueSlug($name, $attempt + 1);
        }

        return $slug;
    }

    private function displayStats()
    {
        $this->newLine();
        $this->info("========================================");
        $this->info("Import Summary:");
        $this->info("========================================");
        $this->info("Total categories: {$this->stats['total']}");
        $this->info("Successfully imported: {$this->stats['imported']}");
        $this->info("Skipped: {$this->stats['skipped']}");
        $this->info("Errors: {$this->stats['errors']}");
        $this->info("========================================");
        
        if ($this->stats['imported'] > 0) {
            $this->newLine();
            $this->info("Verifying category structure...");
            
            $rootCount = DB::connection('products_db')->table('categories')->whereNull('parent_id')->count();
            $totalCount = DB::connection('products_db')->table('categories')->count();
            
            $this->info("Root categories: {$rootCount}");
            $this->info("Total categories in database: {$totalCount}");
            
            if ($totalCount == $this->stats['imported']) {
                $this->info("✓ All categories imported successfully!");
            } else {
                $this->warn("⚠ Category count mismatch. Expected: {$this->stats['imported']}, Found: {$totalCount}");
            }
        }
    }
}

