<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use XMLReader;

class VendorXmlImportService
{
    /**
     * Parse XML file and extract RAW data (without field mapping)
     */
    public function parseXmlRaw(string $filePath): array
    {
        $reader = new XMLReader();
        
        if (!$reader->open($filePath, 'UTF-8')) {
            throw new \Exception("XML dosyası açılamıyor: {$filePath}");
        }

        $products = [];
        $productTag = $this->detectProductTag($filePath);
        $availableFields = [];

        Log::info('Detected Product Tag: ' . $productTag);

        // Parse products as raw data
        $productCount = 0;
        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT && $reader->name === $productTag) {
                $productCount++;
                
                // Get the XML string of current node
                $productXmlString = $reader->readOuterXml();
                
                // Fix encoding issues with Turkish characters
                $productXmlString = $this->fixEncoding($productXmlString);
                
                $productXml = simplexml_load_string($productXmlString, 'SimpleXMLElement', LIBXML_NOCDATA);
                
                if ($productXml === false) {
                    Log::warning('Failed to parse product #' . $productCount);
                    continue;
                }
                
                $product = [];
                
                // Extract all fields from XML (including nested)
                foreach ($productXml->children() as $child) {
                    $fieldName = $child->getName();
                    $fieldValue = trim((string)$child);
                    
                    // Check if field has children (nested XML)
                    if ($child->count() > 0) {
                        // Nested node - extract each sub-field with prefix
                        foreach ($child->children() as $subChild) {
                            $subFieldName = $fieldName . '_' . $subChild->getName();
                            $subFieldValue = trim((string)$subChild);
                            $product[$subFieldName] = $subFieldValue;
                            
                            if (!in_array($subFieldName, $availableFields)) {
                                $availableFields[] = $subFieldName;
                            }
                        }
                    } else {
                        // Simple field
                        $product[$fieldName] = $fieldValue;
                        
                        if (!in_array($fieldName, $availableFields)) {
                            $availableFields[] = $fieldName;
                        }
                    }
                }
                
                $products[] = $product;
                
                // Log first product for debugging
                if ($productCount === 1) {
                    Log::info('First Product Fields: ' . implode(', ', array_keys($product)));
                    Log::info('First Product Sample: ' . json_encode(array_slice($product, 0, 3), JSON_UNESCAPED_UNICODE));
                }
            }
        }

        $reader->close();

        Log::info('Total Products Found: ' . count($products));
        Log::info('Available Fields: ' . implode(', ', $availableFields));

        return [
            'products' => $products,
            'available_fields' => $availableFields,
            'total_products' => count($products),
            'sample_products' => array_slice($products, 0, 3), // First 3 products for preview
        ];
    }

    /**
     * Parse XML file with field mappings applied
     */
    public function parseXml(string $filePath, array $fieldMappings = []): array
    {
        if (empty($fieldMappings)) {
            return $this->parseXmlRaw($filePath);
        }

        // Parse XML with mappings to extract categories
        $reader = new XMLReader();
        if (!$reader->open($filePath, 'UTF-8')) {
            throw new \Exception("XML dosyası açılamıyor: {$filePath}");
        }

        $productTag = $this->detectProductTag($filePath);
        $categories = [];
        $sampleProducts = [];
        $totalProducts = 0;

        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT && $reader->name === $productTag) {
                $totalProducts++;
                
                // Parse product
                $productXmlString = $reader->readOuterXml();
                
                // Fix encoding issues
                $productXmlString = $this->fixEncoding($productXmlString);
                
                $productXml = simplexml_load_string($productXmlString, 'SimpleXMLElement', LIBXML_NOCDATA);
                
                if ($productXml === false) {
                    continue;
                }
                
                // Convert to raw array (including nested)
                $rawProduct = [];
                foreach ($productXml->children() as $child) {
                    $fieldName = $child->getName();
                    $fieldValue = trim((string)$child);
                    
                    // Check if field has children (nested XML)
                    if ($child->count() > 0) {
                        // Nested node - extract each sub-field with prefix
                        foreach ($child->children() as $subChild) {
                            $subFieldName = $fieldName . '_' . $subChild->getName();
                            $subFieldValue = trim((string)$subChild);
                            $rawProduct[$subFieldName] = $subFieldValue;
                        }
                    } else {
                        // Simple field
                        $rawProduct[$fieldName] = $fieldValue;
                    }
                }
                
                // Apply field mappings
                $product = $this->applyFieldMappings($rawProduct, $fieldMappings);
                
                // Collect categories
                if (!empty($product['category'])) {
                    $categoryName = trim($product['category']);
                    $categories[$categoryName] = ($categories[$categoryName] ?? 0) + 1;
                }
                
                // Keep first 3 as samples
                if (count($sampleProducts) < 3) {
                    $sampleProducts[] = $product;
                }
            }
        }

        $reader->close();

        Log::info('Categories extracted: ' . count($categories) . ' categories found');
        Log::info('Category list: ' . implode(', ', array_keys($categories)));

        return [
            'products' => $sampleProducts, // Only samples
            'categories' => $categories,
            'total_products' => $totalProducts,
            'total_categories' => count($categories),
        ];
    }

    /**
     * Apply field mappings to raw product data
     */
    private function applyFieldMappings(array $rawProduct, array $fieldMappings): array
    {
        $mappedProduct = [
            'xml_product_id' => '',
            'name' => '',
            'description' => '',
            'price' => 0,
            'cost_price' => 0,
            'currency' => null, // null olarak ayarlıyoruz ki default_currency kullanılabilsin
            'vat_rate' => null,
            'stock' => 0,
            'category' => '',
            'brand' => '',
            'barcode' => '',
            'images' => [],
            'attributes' => [],
            'technical_specs' => [],
        ];

        // Apply mappings
        foreach ($fieldMappings as $xmlField => $systemField) {
            if (isset($rawProduct[$xmlField])) {
                if ($systemField === 'price' || $systemField === 'cost_price') {
                    $mappedProduct[$systemField] = $this->parsePrice($rawProduct[$xmlField]);
                } elseif ($systemField === 'stock') {
                    $mappedProduct[$systemField] = (int)$rawProduct[$xmlField];
                } elseif ($systemField === 'currency') {
                    // Normalize currency code (TRY, USD, EUR)
                    $currencyValue = strtoupper(trim($rawProduct[$xmlField]));
                    // Validate currency code
                    if (in_array($currencyValue, ['TRY', 'USD', 'EUR'])) {
                        $mappedProduct[$systemField] = $currencyValue;
                    }
                    // Geçersiz ise null bırak, böylece default_currency kullanılır
                } elseif ($systemField === 'vat_rate') {
                    // KDV oranını parse et (18, 18.0, %18 gibi formatları destekle)
                    $vatValue = preg_replace('/[^0-9.]/', '', $rawProduct[$xmlField]);
                    $mappedProduct[$systemField] = !empty($vatValue) ? (float)$vatValue : null;
                } elseif ($systemField === 'technical_specs') {
                    // Teknik özellikleri parse et - TeknikOzellikler için özel işlem
                    $mappedProduct['technical_specs'] = $this->parseTechnicalSpecs($rawProduct[$xmlField]);
                } elseif ($systemField === 'images') {
                    // 🔥 FIX: Handle both single values and arrays (from repeating XML elements)
                    $value = $rawProduct[$xmlField];
                    
                    // Ensure images is an array
                    if (!is_array($mappedProduct['images'])) {
                        $mappedProduct['images'] = [];
                    }
                    
                    // If value is already an array (from repeating elements like <UrunResimler>)
                    if (is_array($value)) {
                        foreach ($value as $imageUrl) {
                            $imageUrl = trim($imageUrl);
                            // Only add if it looks like a URL or image path (not numeric IDs)
                            if (!empty($imageUrl) && 
                                (stripos($imageUrl, 'http') === 0 || 
                                 stripos($imageUrl, '.jpg') !== false || 
                                 stripos($imageUrl, '.png') !== false || 
                                 stripos($imageUrl, '.jpeg') !== false ||
                                 stripos($imageUrl, '.gif') !== false) &&
                                !in_array($imageUrl, $mappedProduct['images'])) {
                                $mappedProduct['images'][] = $imageUrl;
                            }
                        }
                    } else {
                        // Single value
                        $value = trim($value);
                        if (!empty($value) && !in_array($value, $mappedProduct['images'])) {
                            $mappedProduct['images'][] = $value;
                        }
                    }
                } elseif ($systemField === 'attributes') {
                    // Special handling: Add to attributes array
                    $mappedProduct['attributes'][$xmlField] = $rawProduct[$xmlField];
                } else {
                    $mappedProduct[$systemField] = $rawProduct[$xmlField];
                }
            }
        }

        // Unmapped fields go to attributes
        foreach ($rawProduct as $xmlField => $value) {
            if (!isset($fieldMappings[$xmlField])) {
                // Ensure attributes is still an array
                if (!is_array($mappedProduct['attributes'])) {
                    $mappedProduct['attributes'] = [];
                }
                $mappedProduct['attributes'][$xmlField] = $value;
            }
        }

        return $mappedProduct;
    }

    /**
     * Parse technical specifications (TeknikOzellikler)
     */
    private function parseTechnicalSpecs($value): array
    {
        $specs = [];
        
        if (empty($value)) {
            return $specs;
        }
        
        // Eğer zaten bir array ise (nested XML'den geliyorsa)
        if (is_array($value)) {
            // Array içinde Adi ve Deger çiftleri var mı kontrol et
            // Örnek: [0 => 'x', 1 => 'Açıklama', 2 => 'Monitör', 3 => 'Çözünürlük', 4 => '1920x1080']
            // İlk eleman sayı veya anlamsızsa atla, sonra çift çift eşleştir
            
            $cleanArray = [];
            $isIndexed = array_keys($value) === range(0, count($value) - 1);
            
            if ($isIndexed) {
                // Indexed array - her çift elemanı key-value olarak al
                // İlk elemanın sayı veya kısa string olup olmadığını kontrol et
                $startIndex = 0;
                
                // İlk elemanı kontrol et - eğer sayı veya çok kısa ise atla
                if (isset($value[0]) && (is_numeric($value[0]) || strlen($value[0]) < 3)) {
                    $startIndex = 1;
                }
                
                // Çift indekslerden başlayarak key-value pairs oluştur
                for ($i = $startIndex; $i < count($value) - 1; $i += 2) {
                    $key = trim($value[$i]);
                    $val = trim($value[$i + 1]);
                    
                    if (!empty($key) && !empty($val)) {
                        $specs[$key] = $val;
                    }
                }
            } else {
                // Associative array - doğrudan kullan
                foreach ($value as $key => $val) {
                    if (!is_numeric($key) && !empty($key) && !empty($val)) {
                        $specs[$key] = $val;
                    }
                }
            }
            
            return $specs;
        }
        
        // String ise parse et
        $value = trim($value);
        
        // HTML formatında mı kontrol et
        if (stripos($value, '<table') !== false || stripos($value, '<tr') !== false) {
            // HTML tablosunu parse et
            return $this->parseHtmlTable($value);
        }
        
        // Key-value pairs halinde mi? (Örn: "Renk: Siyah, Beden: M")
        if (strpos($value, ':') !== false) {
            $lines = preg_split('/[,\n\r]+/', $value);
            foreach ($lines as $line) {
                $line = trim($line);
                if (strpos($line, ':') !== false) {
                    list($key, $val) = explode(':', $line, 2);
                    $specs[trim($key)] = trim($val);
                }
            }
        } else {
            // Düz metin olarak sakla
            $specs['Teknik Özellikler'] = $value;
        }
        
        return $specs;
    }
    
    /**
     * Parse HTML table to extract key-value pairs
     */
    private function parseHtmlTable(string $html): array
    {
        $specs = [];
        
        // HTML'i temizle
        $html = strip_tags($html, '<table><tr><td><th>');
        
        // SimpleXML kullanarak parse et
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        
        $rows = $dom->getElementsByTagName('tr');
        foreach ($rows as $row) {
            $cells = $row->getElementsByTagName('td');
            if ($cells->length >= 2) {
                $key = trim($cells->item(0)->textContent);
                $value = trim($cells->item(1)->textContent);
                if (!empty($key) && !empty($value)) {
                    $specs[$key] = $value;
                }
            }
        }
        
        return $specs;
    }

    /**
     * Detect product tag from XML
     */
    private function detectProductTag(string $filePath): string
    {
        $reader = new XMLReader();
        $reader->open($filePath);

        $possibleTags = [
            'product', 'Product', 'PRODUCT',
            'item', 'Item', 'ITEM',
            'SHOP', 'SHOPITEM', 'Shop', 'ShopItem',
            'Offer', 'offer', 'OFFER',
            'data', 'Data', 'DATA',
            'record', 'Record', 'RECORD',
            'XMLUrunView', 'UrunView', // Güneş API formatı
        ];
        
        $foundTags = [];
        $depth = 0;
        
        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT) {
                $depth++;
                
                // Skip root element (depth 1)
                if ($depth > 1) {
                    $tagName = $reader->name;
                    
                    // Check if it's a known product tag
                    if (in_array($tagName, $possibleTags)) {
                        Log::info('Found product tag: ' . $tagName . ' at depth ' . $depth);
                        $reader->close();
                        return $tagName;
                    }
                    
                    // Collect tags at depth 2 (likely product tags)
                    if ($depth === 2 && !in_array($tagName, $foundTags)) {
                        $foundTags[] = $tagName;
                    }
                }
            } elseif ($reader->nodeType === XMLReader::END_ELEMENT) {
                $depth--;
            }
            
            // Stop after checking first few tags
            if (count($foundTags) >= 5) {
                break;
            }
        }

        $reader->close();
        
        // If we found tags at depth 2, use the first one
        if (!empty($foundTags)) {
            Log::info('Using first repeating tag as product tag: ' . $foundTags[0]);
            Log::info('All found tags at depth 2: ' . implode(', ', $foundTags));
            return $foundTags[0];
        }
        
        Log::warning('No product tag detected, using default: product');
        return 'product'; // default
    }

    /**
     * Parse single product from XML
     */
    private function parseProduct($xml): ?array
    {
        try {
            // Kategori alanını farklı isimlerle ara
            $category = (string)($xml->category ?? 
                                $xml->category_name ?? 
                                $xml->CategoryName ?? 
                                $xml->cat ?? 
                                $xml->categoryPath ?? 
                                $xml->productCategory ?? 
                                $xml->kategori ?? 
                                $xml->CATEGORY ??
                                '');
            
            $product = [
                'xml_product_id' => (string)($xml->id ?? $xml->product_id ?? $xml->sku ?? $xml->productId ?? $xml->ProductID ?? ''),
                'name' => (string)($xml->name ?? $xml->title ?? $xml->product_name ?? $xml->productName ?? $xml->ProductName ?? ''),
                'description' => (string)($xml->description ?? $xml->desc ?? $xml->Description ?? ''),
                'price' => $this->parsePrice((string)($xml->price ?? $xml->selling_price ?? $xml->Price ?? '0')),
                'stock' => (int)($xml->stock ?? $xml->quantity ?? $xml->Stock ?? $xml->Quantity ?? 0),
                'category' => $category,
                'brand' => (string)($xml->brand ?? $xml->manufacturer ?? $xml->Brand ?? $xml->Manufacturer ?? ''),
                'barcode' => (string)($xml->barcode ?? $xml->ean ?? $xml->Barcode ?? $xml->EAN ?? ''),
                'images' => $this->parseImages($xml),
                'attributes' => $this->parseAttributes($xml),
            ];
            
            // Debug: İlk üründe hangi alanlar var?
            static $firstProductLogged = false;
            if (!$firstProductLogged) {
                $availableFields = [];
                foreach ($xml->children() as $child) {
                    $availableFields[] = $child->getName();
                }
                Log::info('XML First Product Fields: ' . implode(', ', $availableFields));
                Log::info('Parsed Category: ' . $category);
                $firstProductLogged = true;
            }
            
            return $product;
        } catch (\Exception $e) {
            Log::warning('Product parse hatası: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Parse price from string
     */
    private function parsePrice(string $price): float
    {
        // Remove currency symbols and spaces
        $price = preg_replace('/[^\d,.]/', '', $price);
        // Replace comma with dot
        $price = str_replace(',', '.', $price);
        return (float)$price;
    }

    /**
     * Parse images from XML
     */
    private function parseImages($xml): array
    {
        $images = [];

        // Try different image field names
        $imageFields = ['image', 'images', 'picture', 'photo', 'img'];

        foreach ($imageFields as $field) {
            if (isset($xml->$field)) {
                if (is_iterable($xml->$field)) {
                    foreach ($xml->$field as $img) {
                        $url = (string)$img;
                        if (!empty($url)) {
                            $images[] = $url;
                        }
                    }
                } else {
                    $url = (string)$xml->$field;
                    if (!empty($url)) {
                        $images[] = $url;
                    }
                }
            }
        }

        return $images;
    }

    /**
     * Parse product attributes
     */
    private function parseAttributes($xml): array
    {
        $attributes = [];

        // Skip standard fields
        $standardFields = ['id', 'product_id', 'sku', 'name', 'title', 'description', 
                          'price', 'stock', 'category', 'brand', 'barcode', 'image', 'images'];

        foreach ($xml->children() as $child) {
            $fieldName = $child->getName();
            if (!in_array($fieldName, $standardFields)) {
                $attributes[$fieldName] = (string)$child;
            }
        }

        return $attributes;
    }

    /**
     * Extract unique categories from XML data
     */
    public function extractCategories(array $xmlData): array
    {
        return $xmlData['categories'] ?? [];
    }

    /**
     * Fuzzy match category name to system categories
     */
    public function fuzzyMatchCategory(string $externalCategory, int $threshold = 80): ?array
    {
        $categories = Category::where('is_active', true)->get();
        
        $bestMatch = null;
        $bestScore = 0;

        foreach ($categories as $category) {
            $score = 0;
            similar_text(
                mb_strtolower($externalCategory),
                mb_strtolower($category->name),
                $score
            );

            if ($score > $bestScore && $score >= $threshold) {
                $bestScore = $score;
                $bestMatch = $category;
            }
        }

        if ($bestMatch) {
            return [
                'category_id' => $bestMatch->id,
                'category_name' => $bestMatch->name,
                'similarity_score' => (int)$bestScore,
            ];
        }

        return null;
    }

    /**
     * Auto-match all categories
     */
    public function autoMatchAllCategories(array $xmlCategories, string $vendorId, int $threshold = 80): array
    {
        $mappings = [];

        foreach ($xmlCategories as $externalCategory => $productCount) {
            $match = $this->fuzzyMatchCategory($externalCategory, $threshold);

            if ($match) {
                // Save to database
                DB::table('xml_category_mappings')->updateOrInsert(
                    [
                        'provider' => 'vendor_' . $vendorId,
                        'external_category_name' => $externalCategory,
                    ],
                    [
                        'local_category_id' => $match['category_id'],
                        'mapping_type' => 'auto',
                        'similarity_score' => $match['similarity_score'],
                        'is_verified' => false,
                        'is_active' => true,
                        'product_count' => $productCount,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $mappings[$externalCategory] = $match;
            } else {
                // Save as unmapped
                DB::table('xml_category_mappings')->updateOrInsert(
                    [
                        'provider' => 'vendor_' . $vendorId,
                        'external_category_name' => $externalCategory,
                    ],
                    [
                        'local_category_id' => null,
                        'mapping_type' => 'unmapped',
                        'similarity_score' => 0,
                        'is_verified' => false,
                        'is_active' => false,
                        'product_count' => $productCount,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $mappings[$externalCategory] = null;
            }
        }

        return $mappings;
    }

    /**
     * Get category mappings for vendor
     */
    public function getCategoryMappings(string $vendorId): array
    {
        $mappings = DB::table('xml_category_mappings')
            ->where('provider', 'vendor_' . $vendorId)
            ->get();

        $result = [
            'mapped' => [],
            'unmapped' => [],
        ];

        foreach ($mappings as $mapping) {
            if ($mapping->local_category_id) {
                $result['mapped'][] = [
                    'id' => $mapping->id,
                    'external_name' => $mapping->external_category_name,
                    'local_id' => $mapping->local_category_id,
                    'similarity_score' => $mapping->similarity_score,
                    'product_count' => $mapping->product_count,
                    'mapping_type' => $mapping->mapping_type,
                ];
            } else {
                $result['unmapped'][] = [
                    'id' => $mapping->id,
                    'external_name' => $mapping->external_category_name,
                    'product_count' => $mapping->product_count,
                ];
            }
        }

        return $result;
    }

    /**
     * Save manual category mapping
     */
    public function saveCategoryMapping(string $externalCategory, int $categoryId, string $vendorId): bool
    {
        DB::table('xml_category_mappings')->updateOrInsert(
            [
                'provider' => 'vendor_' . $vendorId,
                'external_category_name' => $externalCategory,
            ],
            [
                'local_category_id' => $categoryId,
                'mapping_type' => 'manual',
                'is_verified' => true,
                'is_active' => true,
                'similarity_score' => 100,
                'product_count' => 0,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return true;
    }

    /**
     * Import products from XML file
     */
    public function importProducts(
        int $sessionId,
        string $vendorId,
        string $filePath,
        array $fieldMappings,
        array $categoryMappings,
        array $settings
    ): void {
        // ⚡ PERFORMANCE: Increase execution time for large imports
        set_time_limit(3600); // 1 hour max
        ini_set('memory_limit', '512M'); // Increase memory limit
        
        // Validate category mappings - MUST NOT BE EMPTY
        if (empty($categoryMappings)) {
            throw new \Exception("Kategori eşleştirmeleri boş! Lütfen önce kategori eşleştirmelerini yapın.");
        }
        
        Log::info("Import started with performance settings", [
            'time_limit' => '3600 seconds',
            'memory_limit' => '512M',
            'session_id' => $sessionId
        ]);

        $reader = new XMLReader();
        if (!$reader->open($filePath, 'UTF-8')) {
            throw new \Exception("XML dosyası açılamıyor: {$filePath}");
        }

        $productTag = $this->detectProductTag($filePath);
        $processedCount = 0;
        $successCount = 0;
        $failedCount = 0;
        $skippedCount = 0; // Kategori eşleşmesi olmayan ürünler
        $batchSize = $settings['batch_size'] ?? 100;
        $errorDetails = []; // Detaylı hata bilgileri
        $seenProductIds = []; // Tekrarlayan xml_product_id tespiti için

        Log::info("Import started for session {$sessionId}");
        Log::info("Category mappings: " . json_encode($categoryMappings, JSON_UNESCAPED_UNICODE));

        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT && $reader->name === $productTag) {
                try {
                    // Parse product
                    $productXmlString = $reader->readOuterXml();
                    
                    // Fix encoding issues
                    $productXmlString = $this->fixEncoding($productXmlString);
                    
                    $productXml = simplexml_load_string($productXmlString, 'SimpleXMLElement', LIBXML_NOCDATA);
                    
                    if ($productXml === false) {
                        $failedCount++;
                        $errorDetails[] = [
                            'product_index' => $processedCount + 1,
                            'error' => 'XML parse hatası',
                            'timestamp' => now()->toDateTimeString()
                        ];
                        continue;
                    }
                    
                    // Convert to raw array
                    $rawProduct = [];
                    foreach ($productXml->children() as $child) {
                        $fieldName = $child->getName();
                        $fieldValue = trim((string)$child);
                        
                        if ($child->count() > 0) {
                            // 🔥 FIX: Handle repeating child elements (like urunResimleri > multiple UrunResimler)
                            foreach ($child->children() as $subChild) {
                                $subFieldName = $fieldName . '_' . $subChild->getName();
                                $subFieldValue = trim((string)$subChild);
                                
                                // If there's a sub-sub child (like <Resim> inside <UrunResimler>)
                                if ($subChild->count() > 0) {
                                    foreach ($subChild->children() as $subSubChild) {
                                        $subSubFieldName = $fieldName . '_' . $subChild->getName() . '_' . $subSubChild->getName();
                                        $subSubFieldValue = trim((string)$subSubChild);
                                        
                                        // 🔥 CRITICAL FIX: Also store at parent level for mapping compatibility
                                        // Store as both "parent_child" AND "parent_child_subchild"
                                        if (!empty($subSubFieldValue)) {
                                            // Store at deepest level (urunResimleri_UrunResimler_Resim)
                                            if (!isset($rawProduct[$subSubFieldName])) {
                                                $rawProduct[$subSubFieldName] = [];
                                            }
                                            $rawProduct[$subSubFieldName][] = $subSubFieldValue;
                                            
                                            // Also store at parent level (urunResimleri_UrunResimler) for backward compatibility
                                            if (!isset($rawProduct[$subFieldName])) {
                                                $rawProduct[$subFieldName] = [];
                                            }
                                            if (!in_array($subSubFieldValue, $rawProduct[$subFieldName])) {
                                                $rawProduct[$subFieldName][] = $subSubFieldValue;
                                            }
                                        }
                                    }
                                } else {
                                    // Regular nested field
                                    $rawProduct[$subFieldName] = $subFieldValue;
                                }
                            }
                        } else {
                            // Simple field - ALWAYS STORE!
                            $rawProduct[$fieldName] = $fieldValue;
                        }
                    }
                    
                    // Apply field mappings
                    $product = $this->applyFieldMappings($rawProduct, $fieldMappings);
                    
                    $processedCount++;
                    
                    // CRITICAL: Check if xml_product_id is empty - skip early to avoid processing
                    if (empty($product['xml_product_id']) || trim($product['xml_product_id']) === '') {
                        Log::warning("Product #{$processedCount} skipped: Empty xml_product_id", [
                            'product_name' => $product['name'] ?? 'unknown',
                            'raw_product_keys' => array_keys($rawProduct)
                        ]);
                        $skippedCount++;
                        $errorDetails[] = [
                            'product_index' => $processedCount,
                            'product_id' => 'BOŞ',
                            'product_name' => $product['name'] ?? 'unknown',
                            'error' => 'Boş ürün ID\'si',
                            'timestamp' => now()->toDateTimeString()
                        ];
                        continue;
                    }
                    
                    // Normalize xml_product_id
                    $product['xml_product_id'] = trim((string)$product['xml_product_id']);
                    
                    // Check for duplicate xml_product_id within this import (aynı XML içinde aynı ID birden fazla olmamalı)
                    if (isset($seenProductIds[$product['xml_product_id']])) {
                        Log::warning("Product #{$processedCount} skipped: Duplicate xml_product_id '{$product['xml_product_id']}' in same import", [
                            'product_id' => $product['xml_product_id'],
                            'product_name' => $product['name'] ?? 'unknown',
                            'first_seen_at_index' => $seenProductIds[$product['xml_product_id']]
                        ]);
                        $skippedCount++;
                        $errorDetails[] = [
                            'product_index' => $processedCount,
                            'product_id' => $product['xml_product_id'],
                            'product_name' => $product['name'] ?? 'unknown',
                            'error' => 'Tekrarlayan xml_product_id (aynı import içinde)',
                            'timestamp' => now()->toDateTimeString()
                        ];
                        continue;
                    }
                    $seenProductIds[$product['xml_product_id']] = $processedCount;
                    
                    // Normalize category name for comparison
                    if (!empty($product['category'])) {
                        $product['category'] = trim($product['category']);
                    }
                    
                    // Apply category mapping - SKIP if no mapping found
                    if (empty($product['category'])) {
                        Log::warning("Product #{$processedCount} skipped: No category field in XML", [
                            'product_id' => $product['xml_product_id'] ?? 'unknown',
                            'product_name' => $product['name'] ?? 'unknown'
                        ]);
                        $skippedCount++;
                        $errorDetails[] = [
                            'product_index' => $processedCount,
                            'product_id' => $product['xml_product_id'] ?? 'unknown',
                            'product_name' => $product['name'] ?? 'unknown',
                            'error' => 'Kategori alanı boş',
                            'timestamp' => now()->toDateTimeString()
                        ];
                        continue;
                    }
                    
                    if (!isset($categoryMappings[$product['category']])) {
                        // Eşleştirme yoksa - otomatik eşleştirme ayarına göre işlem yap
                        $enableAutoMatch = $settings['enable_auto_category_matching'] ?? false;
                        
                        if ($enableAutoMatch) {
                            // Otomatik eşleştirme açıksa dene
                            Log::warning("Product #{$processedCount}: No mapping for category '{$product['category']}', attempting auto-match", [
                                'product_id' => $product['xml_product_id'] ?? 'unknown',
                                'product_name' => $product['name'] ?? 'unknown',
                                'xml_category' => $product['category']
                            ]);
                            
                            // Otomatik kategori eşleştirmesi dene (düşük eşik ile)
                            $autoMatch = $this->fuzzyMatchCategory($product['category'], 60); // 60% benzerlik yeterli
                            
                            if ($autoMatch && isset($autoMatch['category_id'])) {
                                // Otomatik eşleştirme bulundu - kaydet ve kullan
                                DB::table('xml_category_mappings')->updateOrInsert(
                                    [
                                        'provider' => 'vendor_' . $vendorId,
                                        'external_category_name' => $product['category'],
                                    ],
                                    [
                                        'local_category_id' => $autoMatch['category_id'],
                                        'mapping_type' => 'auto',
                                        'similarity_score' => $autoMatch['similarity_score'],
                                        'is_verified' => false,
                                        'is_active' => true,
                                        'updated_at' => now(),
                                        'created_at' => now(),
                                    ]
                                );
                                
                                // Mapping'i array'e ekle (bellekte de kullanılabilir olsun)
                                $categoryMappings[$product['category']] = $autoMatch['category_id'];
                                
                                Log::info("Auto-matched category: '{$product['category']}' -> Category ID {$autoMatch['category_id']} (Score: {$autoMatch['similarity_score']}%)");
                                
                                $product['category_id'] = $autoMatch['category_id'];
                            } else {
                                // Otomatik eşleştirme de bulunamadı - atla
                                Log::warning("Product #{$processedCount} skipped: No mapping and no auto-match for category '{$product['category']}'", [
                                    'product_id' => $product['xml_product_id'] ?? 'unknown',
                                    'product_name' => $product['name'] ?? 'unknown',
                                    'xml_category' => $product['category'],
                                    'available_mappings' => array_keys($categoryMappings)
                                ]);
                                $skippedCount++;
                                $errorDetails[] = [
                                    'product_index' => $processedCount,
                                    'product_id' => $product['xml_product_id'] ?? 'unknown',
                                    'product_name' => $product['name'] ?? 'unknown',
                                    'error' => "Kategori eşleştirmesi yok: '{$product['category']}'",
                                    'timestamp' => now()->toDateTimeString()
                                ];
                                continue;
                            }
                        } else {
                            // Otomatik eşleştirme kapalı - direkt atla
                            Log::info("Product #{$processedCount} skipped: No category mapping (auto-match disabled)", [
                                'product_id' => $product['xml_product_id'] ?? 'unknown',
                                'product_name' => $product['name'] ?? 'unknown',
                                'xml_category' => $product['category'],
                                'available_mappings' => array_keys($categoryMappings)
                            ]);
                            $skippedCount++;
                            $errorDetails[] = [
                                'product_index' => $processedCount,
                                'product_id' => $product['xml_product_id'] ?? 'unknown',
                                'product_name' => $product['name'] ?? 'unknown',
                                'error' => "Kategori eşleştirmesi yok: '{$product['category']}' (Otomatik eşleştirme kapalı)",
                                'timestamp' => now()->toDateTimeString()
                            ];
                            continue;
                        }
                    } else {
                        // Set mapped category ID (normal durum)
                        $product['category_id'] = $categoryMappings[$product['category']];
                    }
                    
                    Log::info("Product #{$processedCount} category mapped", [
                        'xml_product_id' => $product['xml_product_id'] ?? 'unknown',
                        'xml_category' => $product['category'],
                        'mapped_to_id' => $product['category_id']
                    ]);
                    
                    // Create or update product - returns true if successful, false if skipped
                    $result = $this->createOrUpdateProduct($vendorId, $product, $settings);
                    
                    if ($result === true) {
                        // Ürün başarıyla oluşturuldu veya güncellendi
                        $successCount++;
                    } elseif ($result === 'skipped') {
                        // Ürün zaten var ve update_existing false - atla
                        $skippedCount++;
                        $errorDetails[] = [
                            'product_index' => $processedCount,
                            'product_id' => $product['xml_product_id'] ?? 'unknown',
                            'product_name' => $product['name'] ?? 'unknown',
                            'error' => 'Ürün zaten mevcut (güncelleme kapalı)',
                            'timestamp' => now()->toDateTimeString()
                        ];
                    }
                } catch (\Exception $e) {
                    $errorMessage = $e->getMessage();
                    Log::error("Failed to import product #{$processedCount}: " . $errorMessage, [
                        'product_id' => $product['xml_product_id'] ?? 'unknown',
                        'product_name' => $product['name'] ?? 'unknown',
                        'error_trace' => $e->getTraceAsString()
                    ]);
                    $failedCount++;
                    
                    $errorDetails[] = [
                        'product_index' => $processedCount,
                        'product_id' => $product['xml_product_id'] ?? 'unknown',
                        'product_name' => $product['name'] ?? 'unknown',
                        'error' => $errorMessage,
                        'timestamp' => now()->toDateTimeString()
                    ];
                }
                
                // Update progress every batch
                if ($processedCount % $batchSize === 0) {
                    $this->updateProgress($sessionId, $processedCount, $successCount, $failedCount);
                    Log::info("Progress: {$processedCount} products processed, {$successCount} successful, {$failedCount} failed, {$skippedCount} skipped");
                }
            }
        }

        $reader->close();

        // Final progress update
        $this->updateProgress($sessionId, $processedCount, $successCount, $failedCount);

        // Mark as completed with detailed statistics
        DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->update([
                'status' => 'completed',
                'processed_products' => $processedCount,
                'successful_products' => $successCount,
                'failed_products' => $failedCount,
                'skipped_products' => $skippedCount,
                'error_details' => !empty($errorDetails) ? json_encode($errorDetails) : null,
                'completed_at' => now(),
                'updated_at' => now(),
            ]);

        Log::info("Import completed for session {$sessionId}:", [
            'total_processed' => $processedCount,
            'successful' => $successCount,
            'failed' => $failedCount,
            'skipped' => $skippedCount,
            'success_rate' => $processedCount > 0 ? round(($successCount / $processedCount) * 100, 2) . '%' : '0%',
            'total_errors' => count($errorDetails)
        ]);
    }

    /**
     * Update import progress
     */
    private function updateProgress(int $sessionId, int $processed, int $success, int $failed): void
    {
        DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->update([
                'processed_products' => $processed,
                'successful_products' => $success,
                'failed_products' => $failed,
                'updated_at' => now(),
            ]);
    }

    /**
     * Create or update product
     * Returns: true if created/updated, 'skipped' if already exists and update_existing is false
     */
    private function createOrUpdateProduct(string $vendorId, array $productData, array $settings): bool|string
    {
        // Validate required fields
        if (empty($productData['category_id'])) {
            throw new \Exception("Ürün kategori ID'si boş! Ürün: " . ($productData['name'] ?? 'unknown'));
        }

        // CRITICAL: Validate xml_product_id is not empty
        if (empty($productData['xml_product_id'])) {
            throw new \Exception("xml_product_id boş! Ürün: " . ($productData['name'] ?? 'unknown') . ". Bu ürün atlanıyor.");
        }

        // Validate product name is not empty
        if (empty($productData['name'])) {
            throw new \Exception("Ürün adı boş! Ürün ID: " . ($productData['xml_product_id'] ?? 'unknown'));
        }

        // Check if product exists by source_product_id
        $existingProduct = DB::connection('products_db')
            ->table('products')
            ->where('vendor_id', $vendorId)
            ->where('source_product_id', $productData['xml_product_id'])
            ->first();

        // ⚡ PERFORMANCE FIX: Save image URLs, download LATER in background
        // Downloading images synchronously takes 5-10 seconds per image = hours for 1500 products!
        $mainImage = null;
        $galleryImages = [];
        
        if ($settings['download_images'] && !empty($productData['images'])) {
            $images = is_array($productData['images']) ? $productData['images'] : [$productData['images']];
            
            // Just save the URLs directly, don't download now
            foreach ($images as $index => $imageUrl) {
                if (empty($imageUrl)) continue;
                
                if ($index === 0) {
                    $mainImage = $imageUrl; // First image as main
                } else {
                    $galleryImages[] = $imageUrl; // Rest as gallery
                }
            }
            
            Log::info("Saved image URLs for product (will download later)", [
                'product_id' => $productData['xml_product_id'],
                'main_image' => $mainImage,
                'gallery_count' => count($galleryImages)
            ]);
        }

        // Generate unique slug and SKU
        // CRITICAL: Ensure slug and SKU are never null or empty
        $slug = $this->generateUniqueSlug($productData['name'], $vendorId, $existingProduct ? $existingProduct->id : null);
        $sku = $this->generateUniqueSku($productData['barcode'] ?? $productData['xml_product_id'], $vendorId, $existingProduct ? $existingProduct->id : null);
        
        // Final validation - slug and SKU must not be empty
        if (empty($slug) || trim($slug) === '') {
            $slug = 'product-' . substr($vendorId, 0, 8) . '-' . time() . '-' . rand(1000, 9999);
        }
        if (empty($sku) || trim($sku) === '') {
            $sku = 'SKU-' . substr($vendorId, 0, 8) . '-' . time() . '-' . rand(1000, 9999);
        }
        
        // Ensure vendor_id is properly formatted (should be string UUID)
        $vendorId = (string) $vendorId;

        // Determine currency (XML currency > default_currency > TRY)
        $finalCurrency = $productData['currency'] ?? $settings['default_currency'] ?? 'TRY';
        
        Log::info("Product currency determination", [
            'product_name' => $productData['name'],
            'xml_currency' => $productData['currency'] ?? 'null',
            'default_currency' => $settings['default_currency'] ?? 'not set',
            'final_currency' => $finalCurrency
        ]);

        // Teknik özellikleri attributes ile birleştir
        $allAttributes = $productData['attributes'] ?? [];
        if (!empty($productData['technical_specs'])) {
            // Teknik özellikleri "Ürün Özellikleri" anahtarı altında grupla
            $allAttributes['Ürün Özellikleri'] = $productData['technical_specs'];
        }

        $data = [
            'vendor_id' => $vendorId,
            'source_provider' => 'xml_import',
            'source_product_id' => $productData['xml_product_id'],
            'source_sku' => $productData['barcode'] ?? $productData['xml_product_id'],
            'category_id' => $productData['category_id'], // MUST be set, no default!
            'name' => $productData['name'],
            'slug' => $slug,
            'description' => $productData['description'] ?? '',
            'price' => $productData['price'] ?? 0,
            'cost_price' => $productData['cost_price'] ?? null,
            'currency' => $finalCurrency,
            'stock_quantity' => $productData['stock'] ?? 0,
            'sku' => $sku,
            'barcode' => $productData['barcode'] ?? null,
            'main_image' => $mainImage,
            'gallery' => !empty($galleryImages) ? json_encode($galleryImages) : null,
            'attributes' => !empty($allAttributes) ? json_encode($allAttributes) : null,
            'is_active' => true,
            'is_imported' => true,
            'track_quantity' => true,
            'stock_status' => ($productData['stock'] ?? 0) > 0 ? 'in_stock' : 'out_of_stock',
            'updated_at' => now(),
        ];
        
        // KDV oranını ekle (eğer varsa)
        if (isset($productData['vat_rate']) && $productData['vat_rate'] !== null) {
            $data['vat_rate'] = $productData['vat_rate'];
        }

        if ($existingProduct && $settings['update_existing']) {
            // Update existing product (aynı satıcının aynı source_product_id'ye sahip ürünü)
            $updateData = [];
            
            if ($settings['sync_price']) {
                $updateData['price'] = $data['price'];
                if (isset($data['cost_price'])) {
                    $updateData['cost_price'] = $data['cost_price'];
                }
                // Sync currency with price
                if (isset($data['currency'])) {
                    $updateData['currency'] = $data['currency'];
                }
            }
            
            if ($settings['sync_stock']) {
                $updateData['stock_quantity'] = $data['stock_quantity'];
                $updateData['stock_status'] = $data['stock_status'];
            }
            
            if (!empty($updateData)) {
                $updateData['updated_at'] = now();
                
                Log::info("Updating existing product", [
                    'product_id' => $existingProduct->id,
                    'source_product_id' => $productData['xml_product_id'],
                    'name' => $productData['name']
                ]);
                
                DB::connection('products_db')
                    ->table('products')
                    ->where('id', $existingProduct->id)
                    ->update($updateData);
                
                return true;
            } else {
                // Güncelleme için alan yok ama ürün mevcut - başarılı say
                return true;
            }
        } elseif ($existingProduct && !$settings['update_existing']) {
            // Ürün zaten var ama güncelleme kapalı - atla (pazar yeri mantığı: aynı satıcı aynı ürünü tekrar ekleyemez)
            Log::info("Product already exists, skipping (update_existing is false)", [
                'product_id' => $existingProduct->id,
                'source_product_id' => $productData['xml_product_id'],
                'name' => $productData['name'],
                'vendor_id' => $vendorId
            ]);
            // Ürünü atla, 'skipped' döndür
            return 'skipped';
        } elseif (!$existingProduct) {
            // Create new product
            $data['created_at'] = now();
            
            Log::info("Creating new product", [
                'source_product_id' => $productData['xml_product_id'],
                'name' => $productData['name'],
                'sku' => $sku,
                'slug' => $slug
            ]);
            
            try {
                DB::connection('products_db')
                    ->table('products')
                    ->insert($data);
            } catch (\Illuminate\Database\QueryException $e) {
                // Check for unique constraint violations
                $errorMessage = $e->getMessage();
                if (strpos($errorMessage, 'Duplicate entry') !== false || strpos($errorMessage, 'UNIQUE constraint') !== false) {
                    // Detaylı log
                    Log::error("Unique constraint violation while creating product", [
                        'error' => $errorMessage,
                        'error_code' => $e->getCode(),
                        'vendor_id' => $vendorId,
                        'source_product_id' => $productData['xml_product_id'],
                        'name' => $productData['name'],
                        'sku' => $sku,
                        'slug' => $slug,
                        'vendor_id_type' => gettype($vendorId),
                        'data' => [
                            'vendor_id' => $vendorId,
                            'sku' => $sku,
                            'slug' => $slug,
                            'source_provider' => $data['source_provider'] ?? null,
                            'source_product_id' => $data['source_product_id'] ?? null,
                        ]
                    ]);
                    
                    // Hata mesajını daha açıklayıcı yap
                    $detailMsg = "Benzersizlik hatası: Bu ürün zaten var (SKU veya Slug çakışması). ";
                    $detailMsg .= "Ürün: {$productData['name']}. ";
                    $detailMsg .= "Vendor ID: {$vendorId}. ";
                    $detailMsg .= "Detaylı hata: " . substr($errorMessage, 0, 200);
                    
                    throw new \Exception($detailMsg);
                }
                throw $e;
            }
            
            return true;
        }
        
        // Eğer hiçbir koşul sağlanmadıysa (bu olmamalı ama güvenlik için)
        return false;
    }

    /**
     * Generate unique slug for product
     * Artık vendor_id bazlı kontrol yapıyor - farklı satıcılar aynı slug'ı kullanabilir
     */
    private function generateUniqueSlug(string $name, string $vendorId, ?int $excludeProductId = null): string
    {
        $baseSlug = \Illuminate\Support\Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        // Check if slug exists for THIS vendor only (pazar yeri - farklı satıcılar aynı slug kullanabilir)
        while (true) {
            $query = DB::connection('products_db')
                ->table('products')
                ->where('vendor_id', $vendorId)
                ->where('slug', $slug);
            
            if ($excludeProductId) {
                $query->where('id', '!=', $excludeProductId);
            }
            
            $exists = $query->exists();
            
            if (!$exists) {
                break;
            }
            
            // Append counter to make it unique for this vendor
            $slug = $baseSlug . '-' . $counter;
            $counter++;
            
            // Safety check to prevent infinite loop
            if ($counter > 1000) {
                $slug = $baseSlug . '-' . time() . '-' . rand(1000, 9999);
                break;
            }
        }

        return $slug;
    }

    /**
     * Generate unique SKU for product
     * Artık vendor_id bazlı kontrol yapıyor - farklı satıcılar aynı SKU'yu kullanabilir
     */
    private function generateUniqueSku(string $base, string $vendorId, ?int $excludeProductId = null): string
    {
        // If base is empty, generate one
        if (empty($base)) {
            $base = 'V' . substr($vendorId, 0, 8) . '-' . time();
        }

        $baseSku = substr($base, 0, 90); // Leave room for suffix
        $sku = $baseSku;
        $counter = 1;

        // Check if SKU exists for THIS vendor only (pazar yeri - farklı satıcılar aynı SKU kullanabilir)
        while (true) {
            $query = DB::connection('products_db')
                ->table('products')
                ->where('vendor_id', $vendorId)
                ->where('sku', $sku);
            
            if ($excludeProductId) {
                $query->where('id', '!=', $excludeProductId);
            }
            
            $exists = $query->exists();
            
            if (!$exists) {
                break;
            }
            
            // Append counter to make it unique for this vendor
            $sku = $baseSku . '-' . $counter;
            $counter++;
            
            // Safety check to prevent infinite loop
            if ($counter > 1000) {
                $sku = 'V' . substr($vendorId, 0, 8) . '-' . time() . '-' . rand(1000, 9999);
                break;
            }
        }

        return $sku;
    }

    /**
     * Download product image from URL
     */
    private function downloadProductImage(string $url, string $vendorId, string $productId, int $index): ?string
    {
        try {
            // Create vendor directory
            $vendorDir = public_path("images/products/vendor_{$vendorId}");
            if (!is_dir($vendorDir)) {
                mkdir($vendorDir, 0755, true);
            }

            // Generate unique filename
            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $filename = "product_{$productId}_{$index}_" . time() . ".{$extension}";
            $fullPath = $vendorDir . '/' . $filename;

            // Download image
            $imageContent = @file_get_contents($url);
            
            if ($imageContent === false) {
                return null;
            }

            // Save image
            file_put_contents($fullPath, $imageContent);

            // Return relative path for storage
            return "images/products/vendor_{$vendorId}/{$filename}";
        } catch (\Exception $e) {
            Log::error("Image download failed for {$url}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Fix encoding issues with Turkish characters
     */
    private function fixEncoding(string $xmlString): string
    {
        // Detect if string has encoding issues
        if (!mb_check_encoding($xmlString, 'UTF-8')) {
            // Try to convert from ISO-8859-9 (Turkish) to UTF-8
            $converted = @iconv('ISO-8859-9', 'UTF-8//IGNORE', $xmlString);
            if ($converted !== false) {
                return $converted;
            }
            
            // Try Windows-1254 (Turkish)
            $converted = @iconv('Windows-1254', 'UTF-8//IGNORE', $xmlString);
            if ($converted !== false) {
                return $converted;
            }
        }
        
        return $xmlString;
    }
}

