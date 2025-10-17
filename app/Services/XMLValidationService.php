<?php

namespace App\Services;

use SimpleXMLElement;
use Illuminate\Support\Facades\Validator;

/**
 * XML Validation Service
 * 
 * XML dosyalarının yapısını ve içeriğini doğrular
 */
class XMLValidationService
{
    private $errors = [];
    private $warnings = [];

    /**
     * XML dosyasını doğrula
     */
    public function validateXML($xmlContent, $importType = 'products')
    {
        $this->errors = [];
        $this->warnings = [];

        try {
            // XML syntax kontrolü
            $xml = new SimpleXMLElement($xmlContent);
            
            // Import türüne göre doğrulama
            switch ($importType) {
                case 'products':
                    $this->validateProductsXML($xml);
                    break;
                case 'categories':
                    $this->validateCategoriesXML($xml);
                    break;
                case 'full':
                    $this->validateProductsXML($xml);
                    $this->validateCategoriesXML($xml);
                    break;
            }

            return [
                'valid' => empty($this->errors),
                'errors' => $this->errors,
                'warnings' => $this->warnings,
                'xml' => $xml
            ];

        } catch (\Exception $e) {
            $this->errors[] = 'XML syntax hatası: ' . $e->getMessage();
            
            return [
                'valid' => false,
                'errors' => $this->errors,
                'warnings' => $this->warnings,
                'xml' => null
            ];
        }
    }

    /**
     * Ürünler XML'ini doğrula
     */
    private function validateProductsXML($xml)
    {
        if (!isset($xml->products)) {
            $this->errors[] = 'XML dosyasında <products> elementi bulunamadı';
            return;
        }

        if (!isset($xml->products->product) || count($xml->products->product) == 0) {
            $this->errors[] = 'XML dosyasında hiç ürün bulunamadı';
            return;
        }

        foreach ($xml->products->product as $index => $product) {
            $this->validateProduct($product, $index + 1);
        }
    }

    /**
     * Kategoriler XML'ini doğrula
     */
    private function validateCategoriesXML($xml)
    {
        if (!isset($xml->categories)) {
            $this->errors[] = 'XML dosyasında <categories> elementi bulunamadı';
            return;
        }

        if (!isset($xml->categories->category) || count($xml->categories->category) == 0) {
            $this->errors[] = 'XML dosyasında hiç kategori bulunamadı';
            return;
        }

        foreach ($xml->categories->category as $index => $category) {
            $this->validateCategory($category, $index + 1);
        }
    }

    /**
     * Tek bir ürünü doğrula
     */
    private function validateProduct($product, $index)
    {
        $productErrors = [];
        $productWarnings = [];

        // Zorunlu alanlar
        $requiredFields = ['name', 'price', 'stock_quantity'];
        foreach ($requiredFields as $field) {
            if (!isset($product->$field) || trim((string)$product->$field) === '') {
                $productErrors[] = "Ürün #{$index}: {$field} alanı zorunludur";
            }
        }

        // Ürün adı kontrolü
        if (isset($product->name)) {
            $name = trim((string)$product->name);
            if (strlen($name) > 255) {
                $productErrors[] = "Ürün #{$index}: Ürün adı 255 karakterden uzun olamaz";
            }
            if (strlen($name) < 3) {
                $productWarnings[] = "Ürün #{$index}: Ürün adı çok kısa (minimum 3 karakter önerilir)";
            }
        }

        // Fiyat kontrolü
        if (isset($product->price)) {
            $price = (float)$product->price;
            if ($price < 0) {
                $productErrors[] = "Ürün #{$index}: Fiyat negatif olamaz";
            }
            if ($price == 0) {
                $productWarnings[] = "Ürün #{$index}: Fiyat 0 olarak ayarlanmış";
            }
            if ($price > 999999.99) {
                $productWarnings[] = "Ürün #{$index}: Fiyat çok yüksek";
            }
        }

        // Stok kontrolü
        if (isset($product->stock_quantity)) {
            $stock = (int)$product->stock_quantity;
            if ($stock < 0) {
                $productErrors[] = "Ürün #{$index}: Stok miktarı negatif olamaz";
            }
        }

        // SKU kontrolü
        if (isset($product->sku)) {
            $sku = trim((string)$product->sku);
            if (strlen($sku) > 100) {
                $productErrors[] = "Ürün #{$index}: SKU 100 karakterden uzun olamaz";
            }
        }

        // Açıklama kontrolü
        if (isset($product->description)) {
            $description = trim((string)$product->description);
            if (strlen($description) > 5000) {
                $productWarnings[] = "Ürün #{$index}: Açıklama çok uzun (5000 karakterden fazla)";
            }
        }

        // Kısa açıklama kontrolü
        if (isset($product->short_description)) {
            $shortDescription = trim((string)$product->short_description);
            if (strlen($shortDescription) > 500) {
                $productWarnings[] = "Ürün #{$index}: Kısa açıklama 500 karakterden uzun";
            }
        }

        // Resim kontrolü
        if (isset($product->images)) {
            $imageCount = count($product->images->image);
            if ($imageCount == 0) {
                $productWarnings[] = "Ürün #{$index}: Hiç resim bulunamadı";
            }
            if ($imageCount > 10) {
                $productWarnings[] = "Ürün #{$index}: Çok fazla resim ({$imageCount}), ilk 10 tanesi kullanılacak";
            }

            foreach ($product->images->image as $imgIndex => $image) {
                $imageUrl = trim((string)$image);
                if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                    $productErrors[] = "Ürün #{$index}: Geçersiz resim URL'i (Resim #" . ($imgIndex + 1) . ")";
                }
            }
        }

        // Kategori kontrolü
        if (isset($product->category)) {
            $categoryName = trim((string)$product->category);
            if (strlen($categoryName) > 100) {
                $productErrors[] = "Ürün #{$index}: Kategori adı çok uzun";
            }
        }

        // Özellikler kontrolü
        if (isset($product->attributes)) {
            foreach ($product->attributes->attribute as $attrIndex => $attr) {
                if (!isset($attr->name) || !isset($attr->value)) {
                    $productErrors[] = "Ürün #{$index}: Özellik #" . ($attrIndex + 1) . " için name ve value gerekli";
                }
            }
        }

        $this->errors = array_merge($this->errors, $productErrors);
        $this->warnings = array_merge($this->warnings, $productWarnings);
    }

    /**
     * Tek bir kategoriyi doğrula
     */
    private function validateCategory($category, $index)
    {
        $categoryErrors = [];
        $categoryWarnings = [];

        // Zorunlu alanlar
        if (!isset($category->name) || trim((string)$category->name) === '') {
            $categoryErrors[] = "Kategori #{$index}: name alanı zorunludur";
        }

        // Kategori adı kontrolü
        if (isset($category->name)) {
            $name = trim((string)$category->name);
            if (strlen($name) > 100) {
                $categoryErrors[] = "Kategori #{$index}: Kategori adı 100 karakterden uzun olamaz";
            }
            if (strlen($name) < 2) {
                $categoryWarnings[] = "Kategori #{$index}: Kategori adı çok kısa (minimum 2 karakter önerilir)";
            }
        }

        // Parent ID kontrolü
        if (isset($category->parent_id)) {
            $parentId = trim((string)$category->parent_id);
            if ($parentId !== '' && (!is_numeric($parentId) || $parentId < 1)) {
                $categoryErrors[] = "Kategori #{$index}: parent_id geçerli bir sayı olmalı veya boş olmalı";
            }
        }

        // Açıklama kontrolü
        if (isset($category->description)) {
            $description = trim((string)$category->description);
            if (strlen($description) > 1000) {
                $categoryWarnings[] = "Kategori #{$index}: Açıklama çok uzun (1000 karakterden fazla)";
            }
        }

        // is_active kontrolü
        if (isset($category->is_active)) {
            $isActive = strtolower(trim((string)$category->is_active));
            if (!in_array($isActive, ['true', 'false', '1', '0', 'yes', 'no'])) {
                $categoryWarnings[] = "Kategori #{$index}: is_active değeri 'true' veya 'false' olmalı";
            }
        }

        $this->errors = array_merge($this->errors, $categoryErrors);
        $this->warnings = array_merge($this->warnings, $categoryWarnings);
    }

    /**
     * XML şemasını doğrula (XSD benzeri)
     */
    public function validateSchema($xmlContent, $schemaType = 'products')
    {
        $schemas = [
            'products' => [
                'root' => 'products',
                'required_elements' => ['product'],
                'product_required' => ['name', 'price', 'stock_quantity'],
                'product_optional' => [
                    'description', 'short_description', 'sku', 'barcode', 
                    'compare_price', 'cost_price', 'weight', 'is_active', 
                    'category', 'images', 'attributes'
                ]
            ],
            'categories' => [
                'root' => 'categories',
                'required_elements' => ['category'],
                'category_required' => ['name'],
                'category_optional' => ['description', 'parent_id', 'is_active']
            ]
        ];

        if (!isset($schemas[$schemaType])) {
            return ['valid' => false, 'errors' => ['Geçersiz şema türü']];
        }

        try {
            $xml = new SimpleXMLElement($xmlContent);
            $schema = $schemas[$schemaType];
            $errors = [];

            // Root element kontrolü
            if ($xml->getName() !== $schema['root']) {
                $errors[] = "Root element '{$schema['root']}' olmalı, '{$xml->getName()}' bulundu";
            }

            // Gerekli elementler kontrolü
            foreach ($schema['required_elements'] as $element) {
                if (!isset($xml->$element)) {
                    $errors[] = "Gerekli element '{$element}' bulunamadı";
                }
            }

            return [
                'valid' => empty($errors),
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            return [
                'valid' => false,
                'errors' => ['XML şema hatası: ' . $e->getMessage()]
            ];
        }
    }

    /**
     * Hata sayısını döndür
     */
    public function getErrorCount()
    {
        return count($this->errors);
    }

    /**
     * Uyarı sayısını döndür
     */
    public function getWarningCount()
    {
        return count($this->warnings);
    }

    /**
     * Tüm hataları döndür
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Tüm uyarıları döndür
     */
    public function getWarnings()
    {
        return $this->warnings;
    }
}
