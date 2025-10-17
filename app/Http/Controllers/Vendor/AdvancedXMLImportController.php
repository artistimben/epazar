<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleXMLElement;
use Carbon\Carbon;

/**
 * Advanced XML Import Controller - Gelişmiş XML İçe Aktarma Sistemi
 * 
 * Features:
 * - Kategori eşleştirme
 * - Ürün karşılaştırma
 * - Gelişmiş doğrulama
 * - İlerleme takibi
 * - Hata yönetimi
 */
class AdvancedXMLImportController extends Controller
{
    /**
     * Gelişmiş XML Import Ana Sayfası
     */
    public function index(): View
    {
        return view('vendor.xml-import.advanced');
    }

    /**
     * Import Geçmişi
     */
    public function history()
    {
        $vendorId = Auth::user()->vendor->id;
        
        $imports = DB::table('xml_imports')
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        // Her sayfa için created_at'i Carbon instance'a çevir
        $imports->getCollection()->transform(function ($import) {
            $import->created_at = \Carbon\Carbon::parse($import->created_at);
            return $import;
        });

        return view('vendor.xml-import.history', compact('imports'));
    }

    /**
     * Import Detayları
     */
    public function show($id)
    {
        $vendorId = Auth::user()->vendor->id;
        
        $import = DB::table('xml_imports')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$import) {
            abort(404);
        }

        $errors = [];
        $warnings = [];
        if ($import->error_log) {
            $errorData = json_decode($import->error_log, true);
            $errors = $errorData['errors'] ?? $errorData ?? [];
            $warnings = $errorData['warnings'] ?? [];
        }

        return view('vendor.xml-import.show', compact('import', 'errors', 'warnings'));
    }

    /**
     * XML Şablonu İndir
     */
    public function downloadTemplate($type)
    {
        $templates = [
            'products' => 'xml-templates/products-template.xml',
            'categories' => 'xml-templates/categories-template.xml',
        ];

        if (!isset($templates[$type])) {
            abort(404);
        }

        $templatePath = resource_path($templates[$type]);
        
        if (!file_exists($templatePath)) {
            abort(404);
        }

        return response()->download($templatePath, $type . '-template.xml');
    }

    /**
     * XML Dosyasını Analiz Et
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'xml_file' => 'required|file|mimes:xml|max:51200', // 50MB max
            'import_type' => 'required|in:products,categories,full',
            'xml_source' => 'nullable|string',
            'encoding' => 'nullable|string',
        ]);

        try {
            $file = $request->file('xml_file');
            $xmlContent = file_get_contents($file->getRealPath());
            
            // Encoding detection and conversion
            $encoding = $request->input('encoding', 'auto');
            if ($encoding === 'auto') {
                $encoding = mb_detect_encoding($xmlContent, ['UTF-8', 'ISO-8859-9', 'Windows-1254'], true);
            }
            
            if ($encoding && $encoding !== 'UTF-8') {
                $xmlContent = mb_convert_encoding($xmlContent, 'UTF-8', $encoding);
            }

            // Parse XML with error handling
            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($xmlContent);
            
            if ($xml === false) {
                $errors = libxml_get_errors();
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[] = trim($error->message);
                }
                libxml_clear_errors();
                
                throw new \Exception('XML parse hatası: ' . implode(', ', $errorMessages));
            }
            
            // Analyze based on import type
            $analysis = $this->analyzeXML($xml, $request->import_type, $request->xml_source);
            
            \Log::info('XML Analysis Results:', [
                'import_type' => $request->import_type,
                'total_products' => $analysis['statistics']['total_products'],
                'total_categories' => $analysis['statistics']['total_categories'],
                'products_sample' => array_slice($analysis['products'], 0, 3),
                'categories_sample' => array_slice($analysis['categories'], 0, 3)
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $analysis,
                'message' => 'XML başarıyla analiz edildi'
            ]);

        } catch (\Exception $e) {
            \Log::error('XML Analysis Error: ' . $e->getMessage(), [
                'file' => $request->file('xml_file')->getClientOriginalName(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'XML analizi sırasında hata: ' . $e->getMessage(),
                'details' => [
                    'file' => $request->file('xml_file')->getClientOriginalName(),
                    'error_type' => get_class($e),
                    'line' => $e->getLine()
                ]
            ], 400);
        }
    }

    /**
     * XML Analizi Yap
     */
    private function analyzeXML($xml, $importType, $source)
    {
        try {
            $analysis = [
                'categories' => [],
                'products' => [],
                'statistics' => []
            ];

            // Source-specific parsing
            switch ($source) {
                case 'trendyol':
                    $analysis = $this->parseTrendyolXML($xml, $importType);
                    break;
                case 'hepsiburada':
                    $analysis = $this->parseHepsiburadaXML($xml, $importType);
                    break;
                case 'n11':
                    $analysis = $this->parseN11XML($xml, $importType);
                    break;
                default:
                    $analysis = $this->parseGenericXML($xml, $importType);
            }

            return $analysis;
        } catch (\Exception $e) {
            \Log::error('XML Analysis Error in analyzeXML: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Trendyol XML Parse
     */
    private function parseTrendyolXML($xml, $importType)
    {
        $categories = [];
        $products = [];

        if ($importType === 'categories' || $importType === 'full') {
            if (isset($xml->Categories->Category)) {
                foreach ($xml->Categories->Category as $category) {
                    $categories[] = [
                        'id' => (string)$category->Id,
                        'name' => (string)$category->Name,
                        'parent_id' => (string)$category->ParentId,
                        'parent' => $this->getCategoryParentName($xml, (string)$category->ParentId)
                    ];
                }
            }
        }

        if ($importType === 'products' || $importType === 'full') {
            if (isset($xml->Products->Product)) {
                foreach ($xml->Products->Product as $product) {
                    $products[] = [
                        'id' => (string)$product->Id,
                        'name' => (string)$product->Name,
                        'sku' => (string)$product->Sku,
                        'price' => (float)$product->Price,
                        'compare_price' => (float)$product->ComparePrice,
                        'category_id' => (string)$product->CategoryId,
                        'description' => (string)$product->Description,
                        'images' => $this->parseImages($product->Images),
                        'attributes' => $this->parseAttributes($product->Attributes),
                        'stock' => (int)$product->Stock
                    ];
                }
            }
        }

        return [
            'categories' => $categories,
            'products' => $products,
            'statistics' => [
                'total_categories' => count($categories),
                'total_products' => count($products)
            ]
        ];
    }

    /**
     * Generic XML Parse
     */
    private function parseGenericXML($xml, $importType)
    {
        try {
            $categories = [];
            $products = [];

            // Try to find categories
            if ($importType === 'categories' || $importType === 'full') {
                $categoryNodes = $xml->xpath('//category | //Category | //categories | //Categories');
                if ($categoryNodes) {
                    foreach ($categoryNodes as $category) {
                        $categories[] = [
                            'id' => (string)($category['id'] ?? $category->id ?? uniqid()),
                            'name' => (string)($category['name'] ?? $category->name ?? $category),
                            'parent_id' => (string)($category['parent_id'] ?? $category->parent_id ?? null),
                            'parent' => null
                        ];
                    }
                }
            }

            // Try to find products with multiple XPath patterns
            if ($importType === 'products' || $importType === 'full') {
                $productNodes = [];
                
                // Debug: Log XML structure
                \Log::info('XML Structure Debug:', [
                    'root_name' => $xml->getName(),
                    'root_children' => array_keys((array)$xml),
                    'xml_string_sample' => substr($xml->asXML(), 0, 500)
                ]);
                
                // Try different XPath patterns for products
                $patterns = [
                    '//product',
                    '//Product', 
                    '//products/product',
                    '//Products/Product',
                    '//item',
                    '//Item',
                    '//items/item',
                    '//Items/Item',
                    '//urun',
                    '//Urun',
                    '//urunler/urun',
                    '//Urunler/Urun',
                    '//XMLUrunView',
                    '//ArrayOfXMLUrunView/XMLUrunView',
                    '//*[local-name()="product"]',
                    '//*[local-name()="item"]',
                    '//*[local-name()="urun"]',
                    '//*[local-name()="XMLUrunView"]',
                    '//*[contains(local-name(), "product")]',
                    '//*[contains(local-name(), "item")]',
                    '//*[contains(local-name(), "urun")]',
                    '//*[contains(local-name(), "Urun")]'
                ];
                
                foreach ($patterns as $pattern) {
                    $nodes = $xml->xpath($pattern);
                    \Log::info("Trying pattern: $pattern, found: " . count($nodes));
                    if ($nodes && count($nodes) > 0) {
                        $productNodes = $nodes;
                        \Log::info("Found products using pattern: $pattern, count: " . count($nodes));
                        break;
                    }
                }
                
                if ($productNodes) {
                    foreach ($productNodes as $index => $product) {
                        // Debug: Log product data structure
                        \Log::info("Product {$index} raw data:", [
                            'product_array' => (array)$product,
                            'product_attributes' => $product->attributes(),
                            'product_children' => array_keys((array)$product)
                        ]);
                        
                        $productData = [
                            'id' => (string)($product['id'] ?? $product->id ?? $product['ID'] ?? $product->ID ?? $product->Kod ?? ($index + 1)),
                            'name' => (string)($product['name'] ?? $product->name ?? $product['Name'] ?? $product->Name ?? $product->Ad ?? $product->title ?? $product->title ?? $product['Title'] ?? $product->Title ?? 'İsimsiz Ürün'),
                            'sku' => (string)($product['sku'] ?? $product->sku ?? $product['SKU'] ?? $product->SKU ?? $product->Kod ?? $product['code'] ?? $product->code ?? $product['Code'] ?? $product->Code ?? uniqid()),
                            'price' => (float)($product['price'] ?? $product->price ?? $product['Price'] ?? $product->Price ?? $product->Fiyat_SK ?? $product->Fiyat_Bayi ?? $product->Fiyat_Ozel ?? $product['cost'] ?? $product->cost ?? $product['Cost'] ?? $product->Cost ?? 0),
                            'compare_price' => (float)($product['compare_price'] ?? $product->compare_price ?? $product['ComparePrice'] ?? $product->ComparePrice ?? $product->Fiyat_Bayi ?? $product['old_price'] ?? $product->old_price ?? $product['OldPrice'] ?? $product->OldPrice ?? 0),
                            'category_id' => (string)($product['category_id'] ?? $product->category_id ?? $product['CategoryId'] ?? $product->CategoryId ?? $product->Kategori ?? $product->AnaGrup_Kod ?? $product->AltGrup_Kod ?? $product['category'] ?? $product->category ?? $product['Category'] ?? $product->Category ?? null),
                            'description' => (string)($product['description'] ?? $product->description ?? $product['Description'] ?? $product->Description ?? $product->Aciklama ?? $product['desc'] ?? $product->desc ?? $product['Desc'] ?? $product->Desc ?? ''),
                            'images' => $this->parseImages($product),
                            'attributes' => $this->parseAttributes($product),
                            'stock' => (int)($product['stock'] ?? $product->stock ?? $product['Stock'] ?? $product->Stock ?? $product->Miktar ?? $product['quantity'] ?? $product->quantity ?? $product['Quantity'] ?? $product->Quantity ?? 0)
                        ];
                        
                        \Log::info("Product {$index} parsed data:", $productData);
                        $products[] = $productData;
                    }
                }
            }

            \Log::info("XML Parse Results - Categories: " . count($categories) . ", Products: " . count($products));

            return [
                'categories' => $categories,
                'products' => $products,
                'statistics' => [
                    'total_categories' => count($categories),
                    'total_products' => count($products)
                ]
            ];
        } catch (\Exception $e) {
            \Log::error('Generic XML Parse Error: ' . $e->getMessage());
            throw new \Exception('XML parse hatası: ' . $e->getMessage());
        }
    }

    /**
     * Mevcut Kategorileri Getir
     */
    public function getCategories()
    {
        $categories = DB::table('categories')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id']);

        return response()->json([
            'success' => true,
            'categories' => $categories
        ]);
    }

    /**
     * Çakışan Ürünleri Kontrol Et
     */
    public function checkDuplicates(Request $request)
    {
        $request->validate([
            'skus' => 'required|array',
            'skus.*' => 'string'
        ]);

        $vendorId = Auth::user()->vendor->id;
        $skus = $request->skus;

        $existingProducts = DB::table('products')
            ->where('vendor_id', $vendorId)
            ->whereIn('sku', $skus)
            ->get(['id', 'sku', 'name', 'price', 'main_image']);

        $duplicates = [];
        foreach ($existingProducts as $product) {
            $duplicates[] = [
                'sku' => $product->sku,
                'existing_product' => $product,
                'xml_product' => null // Will be filled by frontend
            ];
        }

        return response()->json([
            'success' => true,
            'duplicates' => $duplicates
        ]);
    }

    /**
     * Gelişmiş Import Başlat
     */
    public function advancedUpload(Request $request)
    {
        $request->validate([
            'xml_file' => 'required|file|mimes:xml|max:51200',
            'import_type' => 'required|in:products,categories,full',
            'settings' => 'required|string'
        ]);

        $vendorId = Auth::user()->vendor->id;
        $settings = json_decode($request->settings, true);

        try {
            // Create import record
            $importId = DB::table('xml_imports')->insertGetId([
                'vendor_id' => $vendorId,
                'filename' => $request->file('xml_file')->getClientOriginalName(),
                'original_filename' => $request->file('xml_file')->getClientOriginalName(),
                'file_path' => $request->file('xml_file')->store('xml-imports', 'local'),
                'import_type' => $request->import_type,
                'status' => 'processing',
                'total_items' => 0,
                'processed_items' => 0,
                'successful_items' => 0,
                'failed_items' => 0,
                'settings' => json_encode($settings),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Start background processing
            $this->processAdvancedImport($importId, $settings);

            return response()->json([
                'success' => true,
                'import_id' => $importId,
                'message' => 'Import başlatıldı'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import başlatılırken hata: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Import İlerlemesini Takip Et
     */
    public function progress($importId)
    {
        $import = DB::table('xml_imports')
            ->where('id', $importId)
            ->where('vendor_id', Auth::user()->vendor->id)
            ->first();

        if (!$import) {
            return response()->json([
                'success' => false,
                'message' => 'Import bulunamadı'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'progress' => [
                'status' => $import->status,
                'total_items' => $import->total_items,
                'processed_items' => $import->processed_items,
                'successful_items' => $import->successful_items,
                'failed_items' => $import->failed_items,
                'percentage' => $import->total_items > 0 ? round(($import->processed_items / $import->total_items) * 100) : 0
            ],
            'log_entry' => $this->getLatestLogEntry($importId)
        ]);
    }

    /**
     * Gelişmiş Import İşlemi
     */
    private function processAdvancedImport($importId, $settings)
    {
        try {
            $import = DB::table('xml_imports')->where('id', $importId)->first();
            if (!$import) {
                throw new \Exception('Import kaydı bulunamadı');
            }

            // Load XML file
            $xmlPath = storage_path('app/' . $import->file_path);
            if (!file_exists($xmlPath)) {
                throw new \Exception('XML dosyası bulunamadı');
            }

            $xmlContent = file_get_contents($xmlPath);
            $xml = simplexml_load_string($xmlContent);
            
            if ($xml === false) {
                throw new \Exception('XML parse hatası');
            }

            // Parse products and categories
            $analysis = $this->analyzeXML($xml, $import->import_type, 'generic');
            
            \Log::info('Process Advanced Import - Analysis Results:', [
                'import_id' => $importId,
                'total_products' => $analysis['statistics']['total_products'],
                'total_categories' => $analysis['statistics']['total_categories'],
                'products_count' => count($analysis['products']),
                'categories_count' => count($analysis['categories'])
            ]);
            
            $totalItems = $analysis['statistics']['total_products'] + $analysis['statistics']['total_categories'];
            
            DB::table('xml_imports')
                ->where('id', $importId)
                ->update([
                    'status' => 'processing',
                    'total_items' => $totalItems,
                    'updated_at' => now()
                ]);

            // Process products
            if (count($analysis['products']) > 0) {
                \Log::info('Processing products...', ['count' => count($analysis['products'])]);
                $this->processProducts($importId, $analysis['products'], $settings);
            } else {
                \Log::warning('No products to process');
            }
            
            // Process categories
            if (count($analysis['categories']) > 0) {
                \Log::info('Processing categories...', ['count' => count($analysis['categories'])]);
                $this->processCategories($importId, $analysis['categories'], $settings);
            } else {
                \Log::warning('No categories to process');
            }

            // Mark as completed
            DB::table('xml_imports')
                ->where('id', $importId)
                ->update([
                    'status' => 'completed',
                    'updated_at' => now()
                ]);

        } catch (\Exception $e) {
            \Log::error('Process Advanced Import Error: ' . $e->getMessage());
            
            DB::table('xml_imports')
                ->where('id', $importId)
                ->update([
                    'status' => 'failed',
                    'error_log' => $e->getMessage(),
                    'updated_at' => now()
                ]);
        }
    }

    /**
     * Ürünleri İşle
     */
    private function processProducts($importId, $products, $settings)
    {
        $vendorId = DB::table('xml_imports')->where('id', $importId)->value('vendor_id');
        $processedItems = 0;
        $successfulItems = 0;
        $failedItems = 0;

        \Log::info('Starting product processing:', [
            'import_id' => $importId,
            'vendor_id' => $vendorId,
            'products_count' => count($products),
            'settings' => $settings
        ]);

        foreach ($products as $index => $productData) {
            \Log::info("Processing product {$index}:", $productData);
            try {
                $processedItems++;
                
                // Get category mapping
                $categoryId = $this->getMappedCategoryId($productData['category_id'], $settings['category_mappings'] ?? []);
                
                // Check for duplicates
                $duplicateAction = $settings['duplicate_actions'][$productData['sku']] ?? 'skip';
                
                if ($duplicateAction === 'skip') {
                    $existingProduct = DB::table('products')
                        ->where('vendor_id', $vendorId)
                        ->where('sku', $productData['sku'])
                        ->first();
                    
                    if ($existingProduct) {
                        $failedItems++;
                        continue;
                    }
                }

                // Create product
                $productId = DB::table('products')->insertGetId([
                    'vendor_id' => $vendorId,
                    'name' => $productData['name'],
                    'slug' => \Str::slug($productData['name'] . '-' . $productData['sku']),
                    'sku' => $productData['sku'],
                    'price' => $productData['price'],
                    'compare_price' => $productData['compare_price'],
                    'category_id' => $categoryId,
                    'description' => $productData['description'],
                    'main_image' => $productData['images'][0] ?? null,
                    'gallery' => json_encode($productData['images']),
                    'attributes' => json_encode($productData['attributes']),
                    'stock_quantity' => $productData['stock'],
                    'stock_status' => $productData['stock'] > 0 ? 'in_stock' : 'out_of_stock',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $successfulItems++;

            } catch (\Exception $e) {
                $failedItems++;
                \Log::error('Product Import Error:', [
                    'product_data' => $productData,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            // Update progress
            DB::table('xml_imports')
                ->where('id', $importId)
                ->update([
                    'processed_items' => $processedItems,
                    'successful_items' => $successfulItems,
                    'failed_items' => $failedItems,
                    'updated_at' => now()
                ]);
        }
    }

    /**
     * Kategorileri İşle
     */
    private function processCategories($importId, $categories, $settings)
    {
        $processedItems = 0;
        $successfulItems = 0;
        $failedItems = 0;

        foreach ($categories as $categoryData) {
            try {
                $processedItems++;
                
                // Check if category already exists
                $existingCategory = DB::table('categories')
                    ->where('name', $categoryData['name'])
                    ->first();
                
                if ($existingCategory) {
                    $successfulItems++;
                    continue;
                }

                // Create category
                DB::table('categories')->insert([
                    'name' => $categoryData['name'],
                    'slug' => \Str::slug($categoryData['name']),
                    'parent_id' => null, // Will be handled by parent mapping
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                $successfulItems++;

            } catch (\Exception $e) {
                $failedItems++;
                \Log::error('Category Import Error: ' . $e->getMessage());
            }

            // Update progress
            DB::table('xml_imports')
                ->where('id', $importId)
                ->update([
                    'processed_items' => $processedItems,
                    'successful_items' => $successfulItems,
                    'failed_items' => $failedItems,
                    'updated_at' => now()
                ]);
        }
    }

    /**
     * Kategori Eşleştirmesini Al
     */
    private function getMappedCategoryId($xmlCategoryId, $categoryMappings)
    {
        \Log::info('Getting mapped category ID:', [
            'xml_category_id' => $xmlCategoryId,
            'category_mappings' => $categoryMappings
        ]);

        if (isset($categoryMappings[$xmlCategoryId])) {
            $mapping = $categoryMappings[$xmlCategoryId];
            if ($mapping === 'create') {
                // Create new category
                $categoryId = DB::table('categories')->insertGetId([
                    'name' => 'XML Kategori: ' . $xmlCategoryId,
                    'slug' => \Str::slug('xml-kategori-' . $xmlCategoryId),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                \Log::info('Created new category:', ['id' => $categoryId, 'name' => 'XML Kategori: ' . $xmlCategoryId]);
                return $categoryId;
            } else {
                // Use existing category
                \Log::info('Using mapped category:', ['id' => $mapping]);
                return $mapping;
            }
        }
        
        // Try to find category by name similarity
        $similarCategory = $this->findSimilarCategory($xmlCategoryId);
        if ($similarCategory) {
            \Log::info('Found similar category:', ['id' => $similarCategory->id, 'name' => $similarCategory->name]);
            return $similarCategory->id;
        }
        
        // Default category (first available category)
        $defaultCategory = DB::table('categories')->where('is_active', true)->first();
        if ($defaultCategory) {
            \Log::info('Using default category:', ['id' => $defaultCategory->id, 'name' => $defaultCategory->name]);
            return $defaultCategory->id;
        }
        
        // Create a fallback category
        $fallbackId = DB::table('categories')->insertGetId([
            'name' => 'Genel Kategori',
            'slug' => 'genel-kategori',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        \Log::info('Created fallback category:', ['id' => $fallbackId]);
        return $fallbackId;
    }

    /**
     * Benzer Kategori Bul
     */
    private function findSimilarCategory($xmlCategoryId)
    {
        if (empty($xmlCategoryId)) {
            return null;
        }
        
        \Log::info("Finding similar category for: $xmlCategoryId");
        
        // Try exact match first
        $exactMatch = DB::table('categories')
            ->where('name', $xmlCategoryId)
            ->where('is_active', true)
            ->first();
        
        if ($exactMatch) {
            \Log::info("Found exact match: {$exactMatch->id} - {$exactMatch->name}");
            return $exactMatch;
        }
        
        // Try partial match (XML category contains existing category)
        $partialMatch = DB::table('categories')
            ->where('is_active', true)
            ->get()
            ->first(function($category) use ($xmlCategoryId) {
                return strpos($xmlCategoryId, $category->name) !== false;
            });
        
        if ($partialMatch) {
            \Log::info("Found partial match: {$partialMatch->id} - {$partialMatch->name}");
            return $partialMatch;
        }
        
        // Try reverse partial match (existing category contains XML category)
        $reverseMatch = DB::table('categories')
            ->where('name', 'LIKE', '%' . $xmlCategoryId . '%')
            ->where('is_active', true)
            ->first();
        
        if ($reverseMatch) {
            \Log::info("Found reverse match: {$reverseMatch->id} - {$reverseMatch->name}");
            return $reverseMatch;
        }
        
        // Try fuzzy matching with similar words
        $fuzzyMatch = $this->findFuzzyCategoryMatch($xmlCategoryId);
        if ($fuzzyMatch) {
            \Log::info("Found fuzzy match: {$fuzzyMatch->id} - {$fuzzyMatch->name}");
            return $fuzzyMatch;
        }
        
        \Log::info("No similar category found for: $xmlCategoryId");
        return null;
    }
    
    /**
     * Bulanık Kategori Eşleştirmesi
     */
    private function findFuzzyCategoryMatch($xmlCategoryId)
    {
        $categories = DB::table('categories')
            ->where('is_active', true)
            ->get();
        
        $bestMatch = null;
        $bestScore = 0;
        
        foreach ($categories as $category) {
            $score = $this->calculateSimilarity($xmlCategoryId, $category->name);
            if ($score > $bestScore && $score > 0.6) { // 60% similarity threshold
                $bestScore = $score;
                $bestMatch = $category;
            }
        }
        
        return $bestMatch;
    }
    
    /**
     * Benzerlik Skoru Hesapla
     */
    private function calculateSimilarity($str1, $str2)
    {
        $str1 = strtolower(trim($str1));
        $str2 = strtolower(trim($str2));
        
        // Exact match
        if ($str1 === $str2) {
            return 1.0;
        }
        
        // Levenshtein distance
        $distance = levenshtein($str1, $str2);
        $maxLength = max(strlen($str1), strlen($str2));
        
        if ($maxLength === 0) {
            return 0;
        }
        
        return 1 - ($distance / $maxLength);
    }

    /**
     * Helper Methods
     */
    private function parseImages($product)
    {
        $images = [];
        
        // Check for AnaResim (main image)
        if (isset($product->AnaResim) && !empty((string)$product->AnaResim)) {
            $images[] = (string)$product->AnaResim;
        }
        
        // Check for urunResimleri (product images)
        if (isset($product->urunResimleri)) {
            if (is_array($product->urunResimleri)) {
                foreach ($product->urunResimleri as $image) {
                    if (!empty((string)$image)) {
                        $images[] = (string)$image;
                    }
                }
            } else {
                $images[] = (string)$product->urunResimleri;
            }
        }
        
        // Check for standard image fields
        if (isset($product->Images->Image)) {
            foreach ($product->Images->Image as $image) {
                $images[] = (string)$image;
            }
        } elseif (isset($product->image)) {
            $images[] = (string)$product->image;
        }
        
        return array_unique($images); // Remove duplicates
    }

    private function parseAttributes($product)
    {
        $attributes = [];
        
        // Parse TeknikOzellikler (Technical Specifications)
        if (isset($product->TeknikOzellikler)) {
            $techSpecs = $product->TeknikOzellikler;
            if (is_array($techSpecs)) {
                foreach ($techSpecs as $spec) {
                    if (isset($spec->Name) && isset($spec->Value)) {
                        $attributes[(string)$spec->Name] = (string)$spec->Value;
                    }
                }
            }
        }
        
        // Parse standard attributes
        if (isset($product->Attributes->Attribute)) {
            foreach ($product->Attributes->Attribute as $attr) {
                $attributes[(string)$attr->Name] = (string)$attr->Value;
            }
        }
        
        // Add basic product info as attributes
        $basicAttributes = [
            'Marka' => (string)($product->Marka ?? ''),
            'Barkod' => (string)($product->Barkod ?? ''),
            'Doviz' => (string)($product->Doviz ?? ''),
            'Desi' => (string)($product->Desi ?? ''),
            'AnaGrup_Ad' => (string)($product->AnaGrup_Ad ?? ''),
            'AltGrup_Ad' => (string)($product->AltGrup_Ad ?? ''),
            'AnaGrup_Kod' => (string)($product->AnaGrup_Kod ?? ''),
            'AltGrup_Kod' => (string)($product->AltGrup_Kod ?? ''),
        ];
        
        foreach ($basicAttributes as $key => $value) {
            if (!empty($value)) {
                $attributes[$key] = $value;
            }
        }
        
        return $attributes;
    }

    private function getCategoryParentName($xml, $parentId)
    {
        if (!$parentId) return null;
        
        $parent = $xml->xpath("//Category[Id='$parentId']");
        return $parent ? (string)$parent[0]->Name : null;
    }

    private function getLatestLogEntry($importId)
    {
        // This would return the latest log entry for the import
        return [
            'time' => now()->format('H:i:s'),
            'type' => 'info',
            'message' => 'İşlem devam ediyor...'
        ];
    }

    /**
     * Hepsiburada XML Parse
     */
    private function parseHepsiburadaXML($xml, $importType)
    {
        // Hepsiburada specific parsing logic
        return $this->parseGenericXML($xml, $importType);
    }

    /**
     * N11 XML Parse
     */
    private function parseN11XML($xml, $importType)
    {
        // N11 specific parsing logic
        return $this->parseGenericXML($xml, $importType);
    }
}
