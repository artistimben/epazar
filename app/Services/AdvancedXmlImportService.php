<?php

namespace App\Services;

use App\Models\AdvancedXmlImport;
use App\Models\XmlImportLog;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;

class AdvancedXmlImportService
{
    protected $batchSize = 50;

    /**
     * Import'u başlat
     */
    public function startImport(AdvancedXmlImport $import, array $options = []): XmlImportLog
    {
        // Yeni log oluştur
        $log = XmlImportLog::create([
            'import_id' => $import->id,
            'status' => 'running',
            'started_at' => now(),
        ]);

        // Import'u arka planda çalıştır
        dispatch(function () use ($import, $log, $options) {
            $this->processImport($import, $log, $options);
        });

        return $log;
    }

    /**
     * Import testi
     */
    public function testImport(AdvancedXmlImport $import, array $options = []): array
    {
        try {
            // XML'i indir
            $downloadResult = $import->downloadXml();
            
            if (!$downloadResult['success']) {
                throw new \Exception($downloadResult['message']);
            }

            // XML'i parse et
            $xml = simplexml_load_string($downloadResult['content']);
            
            if ($xml === false) {
                throw new \Exception('XML formatı geçersiz');
            }

            // İlk 5 ürünü test et
            $testResults = [];
            $tagName = $import->product_tag ?? 'SHOPITEM';
            $testCount = min(5, count($xml->{$tagName} ?? []));

            for ($i = 0; $i < $testCount; $i++) {
                $item = $xml->{$tagName}[$i];
                $parsedData = $this->parseProductData($item, $import);
                
                $testResults[] = [
                    'index' => $i,
                    'raw_data' => $this->getRawProductData($item),
                    'parsed_data' => $parsedData,
                    'validation' => $this->validateProductData($parsedData),
                ];
            }

            return [
                'success' => true,
                'test_count' => $testCount,
                'results' => $testResults,
                'xml_info' => [
                    'total_products' => count($xml->{$tagName} ?? []),
                    'xml_size_mb' => $downloadResult['size_mb'],
                    'available_fields' => $this->getAvailableFields($xml, $tagName),
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Import'u işle
     */
    protected function processImport(AdvancedXmlImport $import, XmlImportLog $log, array $options = []): void
    {
        try {
            Log::info("XML Import başlatıldı", ['import_id' => $import->id, 'log_id' => $log->id]);

            // XML'i indir
            $downloadResult = $import->downloadXml();
            
            if (!$downloadResult['success']) {
                throw new \Exception($downloadResult['message']);
            }

            // XML'i parse et
            $xml = simplexml_load_string($downloadResult['content']);
            
            if ($xml === false) {
                throw new \Exception('XML formatı geçersiz');
            }

            $tagName = $import->product_tag ?? 'SHOPITEM';
            $products = $xml->{$tagName} ?? [];
            $totalProducts = count($products);

            // Log'u güncelle
            $log->update([
                'total_items' => $totalProducts,
            ]);

            $processed = 0;
            $successful = 0;
            $failed = 0;

            // Ürünleri batch'ler halinde işle
            for ($i = 0; $i < $totalProducts; $i += $this->batchSize) {
                $batch = array_slice($products, $i, $this->batchSize);
                
                DB::transaction(function () use ($batch, $import, &$processed, &$successful, &$failed) {
                    foreach ($batch as $item) {
                        $processed++;
                        
                        try {
                            $productData = $this->parseProductData($item, $import);
                            
                            if ($this->validateProductData($productData)) {
                                $this->createOrUpdateProduct($productData, $import);
                                $successful++;
                            } else {
                                $failed++;
                                Log::warning("Ürün validasyon hatası", ['data' => $productData]);
                            }
                            
                        } catch (\Exception $e) {
                            $failed++;
                            Log::error("Ürün işleme hatası", [
                                'error' => $e->getMessage(),
                                'item' => $this->getRawProductData($item)
                            ]);
                        }
                    }
                });

                // İlerlemeyi güncelle
                $log->updateProgress($processed, $successful, $failed);
                
                // Import istatistiklerini güncelle
                $import->updateStatistics([
                    'total_products' => $totalProducts,
                    'processed_products' => $processed,
                    'successful_products' => $successful,
                    'failed_products' => $failed,
                    'started_at' => $log->started_at,
                ]);

                // Batch arası kısa bekleme
                usleep(100000); // 0.1 saniye
            }

            // Log'u tamamla
            $log->markAsCompleted([
                'total_products' => $totalProducts,
                'processed_products' => $processed,
                'successful_products' => $successful,
                'failed_products' => $failed,
                'success_rate' => $processed > 0 ? round(($successful / $processed) * 100, 2) : 0,
                'duration_seconds' => $log->duration,
            ]);

            Log::info("XML Import tamamlandı", [
                'import_id' => $import->id,
                'log_id' => $log->id,
                'processed' => $processed,
                'successful' => $successful,
                'failed' => $failed,
            ]);

        } catch (\Exception $e) {
            $log->markAsFailed($e->getMessage());
            Log::error("XML Import hatası", [
                'import_id' => $import->id,
                'log_id' => $log->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Ürün verilerini parse et
     */
    protected function parseProductData(SimpleXMLElement $item, AdvancedXmlImport $import): array
    {
        $fieldMappings = $import->field_mappings ?? [];
        $data = [];

        foreach ($item->children() as $field) {
            $fieldName = (string)$field->getName();
            $fieldValue = (string)$field;
            
            // Alan eşleştirmesine göre değeri atayın
            if (isset($fieldMappings[$fieldName]) && $fieldMappings[$fieldName] !== '- atla -') {
                $mappedField = $fieldMappings[$fieldName];
                $data[$mappedField] = $fieldValue;
            }
        }

        // Varsayılan değerleri ekle
        $data = array_merge([
            'download_images' => $import->download_images,
            'global_language' => $import->global_language,
            'out_of_stock_status' => $import->out_of_stock_status,
            'tax_class' => $import->tax_class,
            'length_class' => $import->length_class,
            'weight_class' => $import->weight_class,
            'default_manufacturer_id' => $import->default_manufacturer_id,
            'default_feature_group' => $import->default_feature_group,
        ], $data);

        return $data;
    }

    /**
     * Ürün verilerini doğrula
     */
    protected function validateProductData(array $data): bool
    {
        // Gerekli alanları kontrol et
        $requiredFields = ['name', 'price'];
        
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }

        // Fiyat sayısal mı kontrol et
        if (!is_numeric($data['price'])) {
            return false;
        }

        return true;
    }

    /**
     * Ürünü oluştur veya güncelle
     */
    protected function createOrUpdateProduct(array $data, AdvancedXmlImport $import): Product
    {
        // SKU veya ID'ye göre mevcut ürünü bul
        $existingProduct = null;
        
        if (!empty($data['sku'])) {
            $existingProduct = Product::where('sku', $data['sku'])->first();
        }
        
        if (!$existingProduct && !empty($data['product_id'])) {
            $existingProduct = Product::where('external_id', $data['product_id'])->first();
        }

        $productData = [
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
            'meta_description' => $data['meta_description'] ?? '',
            'meta_keywords' => $data['meta_keywords'] ?? '',
            'price' => (float)$data['price'],
            'stock' => (int)($data['quantity'] ?? 0),
            'sku' => $data['sku'] ?? '',
            'external_id' => $data['product_id'] ?? '',
            'model' => $data['model'] ?? '',
            'upc' => $data['upc'] ?? '',
            'ean' => $data['ean'] ?? '',
            'jan' => $data['jan'] ?? '',
            'isbn' => $data['isbn'] ?? '',
            'mpn' => $data['mpn'] ?? '',
            'status' => $data['stock'] > 0 ? 'active' : 'inactive',
            'vendor_id' => 1, // Varsayılan vendor
        ];

        if ($existingProduct) {
            $existingProduct->update($productData);
            return $existingProduct;
        } else {
            return Product::create($productData);
        }
    }

    /**
     * Ham ürün verilerini al
     */
    protected function getRawProductData(SimpleXMLElement $item): array
    {
        $data = [];
        foreach ($item->children() as $field) {
            $data[(string)$field->getName()] = (string)$field;
        }
        return $data;
    }

    /**
     * Mevcut alanları al
     */
    protected function getAvailableFields(SimpleXMLElement $xml, string $tagName): array
    {
        $fields = [];
        
        if (isset($xml->{$tagName}[0])) {
            $firstItem = $xml->{$tagName}[0];
            foreach ($firstItem->children() as $field) {
                $fields[] = (string)$field->getName();
            }
        }
        
        return $fields;
    }
}
