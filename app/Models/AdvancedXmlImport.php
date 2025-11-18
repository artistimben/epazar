<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdvancedXmlImport extends Model
{
    use HasFactory;

    protected $connection = 'integrations_db';

    protected $fillable = [
        'vendor_id',
        'name',
        'xml_url',
        'download_images',
        'import_parts',
        'product_tag',
        'primary_key',
        'multiple_feed',
        'global_language',
        'out_of_stock_status',
        'tax_class',
        'length_class',
        'weight_class',
        'default_manufacturer_id',
        'default_feature_group',
        'field_mappings',
        'import_settings',
        'status',
        'total_products',
        'processed_products',
        'successful_products',
        'failed_products',
        'xml_size_mb',
        'last_import_time',
        'last_import_start',
        'last_import_end',
        'total_workers',
        'error_log',
    ];

    protected $casts = [
        'download_images' => 'boolean',
        'multiple_feed' => 'boolean',
        'field_mappings' => 'array',
        'import_settings' => 'array',
        'last_import_time' => 'datetime',
        'last_import_start' => 'datetime',
        'last_import_end' => 'datetime',
        'xml_size_mb' => 'decimal:2',
    ];

    /**
     * Satıcı ilişkisi
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Import logları
     */
    public function logs(): HasMany
    {
        return $this->hasMany(XmlImportLog::class, 'import_id');
    }

    /**
     * Son import logu
     */
    public function lastLog()
    {
        return $this->hasOne(XmlImportLog::class, 'import_id')->latest();
    }

    /**
     * XML dosyasını indir ve boyutunu hesapla
     */
    public function downloadXml(): array
    {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 30,
                    'user_agent' => 'Mozilla/5.0 (compatible; XML Import Bot)',
                ]
            ]);

            $content = file_get_contents($this->xml_url, false, $context);
            
            if ($content === false) {
                throw new \Exception('XML dosyası indirilemedi');
            }

            // Dosya boyutunu hesapla
            $sizeInBytes = strlen($content);
            $sizeInMB = round($sizeInBytes / (1024 * 1024), 2);

            return [
                'success' => true,
                'content' => $content,
                'size_mb' => $sizeInMB,
                'message' => 'XML başarıyla indirildi'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'content' => null,
                'size_mb' => 0,
                'message' => 'XML indirme hatası: ' . $e->getMessage()
            ];
        }
    }

    /**
     * XML içeriğini indir ve analiz et
     */
    public function downloadAndAnalyzeXml(): array
    {
        $downloadResult = $this->downloadXml();
        
        if (!$downloadResult['success']) {
            return $downloadResult;
        }

        try {
            $xml = simplexml_load_string($downloadResult['content']);
            
            if ($xml === false) {
                throw new \Exception('XML formatı geçersiz');
            }

            // Ürün sayısını hesapla
            $productCount = 0;
            $tagName = $this->product_tag ?? 'SHOP';
            
            if (isset($xml->{$tagName})) {
                $productCount = count($xml->{$tagName});
            }

            // İlk ürünü örnek olarak al
            $sampleProduct = null;
            if ($productCount > 0 && isset($xml->{$tagName}[0])) {
                $sampleProduct = [];
                foreach ($xml->{$tagName}[0]->children() as $field) {
                    $sampleProduct[(string)$field->getName()] = (string)$field;
                }
            }

            // Veritabanında güncelle
            $this->update([
                'xml_size_mb' => $downloadResult['size_mb'],
                'total_products' => $productCount,
            ]);

            return [
                'success' => true,
                'product_count' => $productCount,
                'xml_size_mb' => $downloadResult['size_mb'],
                'available_fields' => $this->getAvailableFields($xml),
                'sample_product' => $sampleProduct,
                'message' => "XML analiz edildi: {$productCount} ürün bulundu"
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'product_count' => 0,
                'xml_size_mb' => 0,
                'available_fields' => [],
                'message' => 'XML analiz hatası: ' . $e->getMessage()
            ];
        }
    }

    /**
     * XML içeriğini analiz et
     */
    public function analyzeXml(): array
    {
        return $this->downloadAndAnalyzeXml();
    }

    /**
     * Yüklenen XML içeriğini analiz et
     */
    public function analyzeXmlContent(string $xmlContent): array
    {
        try {
            // Dosya boyutunu hesapla
            $sizeInBytes = strlen($xmlContent);
            $sizeInMB = round($sizeInBytes / (1024 * 1024), 2);

            // XML'i parse et
            $xml = simplexml_load_string($xmlContent);
            
            if ($xml === false) {
                throw new \Exception('XML formatı geçersiz');
            }

            // Ürün sayısını hesapla
            $productCount = 0;
            $tagName = $this->product_tag ?? 'SHOP';
            
            if (isset($xml->{$tagName})) {
                $productCount = count($xml->{$tagName});
            }

            // İlk ürünü örnek olarak al
            $sampleProduct = null;
            if ($productCount > 0 && isset($xml->{$tagName}[0])) {
                $sampleProduct = [];
                foreach ($xml->{$tagName}[0]->children() as $field) {
                    $sampleProduct[(string)$field->getName()] = (string)$field;
                }
            }

            // Veritabanında güncelle
            $this->update([
                'xml_size_mb' => $sizeInMB,
                'total_products' => $productCount,
            ]);

            return [
                'success' => true,
                'product_count' => $productCount,
                'xml_size_mb' => $sizeInMB,
                'available_fields' => $this->getAvailableFields($xml),
                'sample_product' => $sampleProduct,
                'message' => "XML analiz edildi: {$productCount} ürün bulundu"
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'product_count' => 0,
                'xml_size_mb' => 0,
                'available_fields' => [],
                'message' => 'XML analiz hatası: ' . $e->getMessage()
            ];
        }
    }

    /**
     * XML'deki mevcut alanları tespit et
     */
    private function getAvailableFields($xml): array
    {
        $fields = [];
        $tagName = $this->product_tag ?? 'SHOPITEM';
        
        if (isset($xml->{$tagName}[0])) {
            $firstItem = $xml->{$tagName}[0];
            foreach ($firstItem->children() as $field) {
                $fields[] = (string)$field->getName();
            }
        }
        
        return $fields;
    }

    /**
     * Import istatistiklerini güncelle
     */
    public function updateStatistics(array $stats): void
    {
        $this->update([
            'total_products' => $stats['total_products'] ?? 0,
            'processed_products' => $stats['processed_products'] ?? 0,
            'successful_products' => $stats['successful_products'] ?? 0,
            'failed_products' => $stats['failed_products'] ?? 0,
            'last_import_time' => now(),
            'last_import_start' => $stats['started_at'] ?? null,
            'last_import_end' => $stats['completed_at'] ?? null,
        ]);
    }

    /**
     * CRON URL'sini oluştur
     */
    public function getCronUrl(): string
    {
        return url("/admin/advanced-xml-import/cron/{$this->id}");
    }
}
