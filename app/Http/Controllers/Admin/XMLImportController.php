<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use SimpleXMLElement;

class XMLImportController extends Controller
{
    public function index()
    {
        $imports = DB::table('xml_imports')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.xml-import.index', compact('imports'));
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'xml_file' => 'required|file|mimes:xml|max:51200', // 50MB max
        ]);

        try {
            $file = $request->file('xml_file');
            $content = file_get_contents($file->getPathname());
            
            // Enable internal errors for XML parsing
            libxml_use_internal_errors(true);
            
            $xml = simplexml_load_string($content);
            
            if ($xml === false) {
                $errors = libxml_get_errors();
                $errorMessage = 'XML dosyası geçersiz: ';
                foreach ($errors as $error) {
                    $errorMessage .= $error->message . ' ';
                }
                
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ]);
            }

            // Analyze XML structure
            $analysis = $this->analyzeXMLStructure($xml);
            
            return response()->json([
                'success' => true,
                'data' => $analysis
            ]);

        } catch (\Exception $e) {
            Log::error('XML Analysis Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'XML analizi sırasında hata oluştu: ' . $e->getMessage()
            ]);
        }
    }

    private function analyzeXMLStructure($xml)
    {
        $analysis = [
            'statistics' => [
                'total_products' => 0,
                'total_categories' => 0,
                'file_size' => 0,
            ],
            'products' => [],
            'categories' => [],
            'structure' => []
        ];

        // Count products
        $products = $xml->xpath('//product | //item | //urun | //*[contains(local-name(), "product")] | //*[contains(local-name(), "item")] | //*[contains(local-name(), "urun")]');
        $analysis['statistics']['total_products'] = count($products);

        // Count categories
        $categories = $xml->xpath('//category | //kategori | //*[contains(local-name(), "category")] | //*[contains(local-name(), "kategori")]');
        $analysis['statistics']['total_categories'] = count($categories);

        // Sample products (first 5)
        foreach (array_slice($products, 0, 5) as $index => $product) {
            $analysis['products'][] = [
                'id' => (string)($product['id'] ?? $product->id ?? $index + 1),
                'name' => (string)($product['name'] ?? $product->name ?? $product->Ad ?? 'İsimsiz Ürün'),
                'price' => (float)($product['price'] ?? $product->price ?? $product->Fiyat_SK ?? 0),
                'category' => (string)($product['category'] ?? $product->category ?? $product->Kategori ?? 'Kategori Yok'),
            ];
        }

        // Sample categories (first 5)
        foreach (array_slice($categories, 0, 5) as $index => $category) {
            $analysis['categories'][] = [
                'id' => (string)($category['id'] ?? $category->id ?? $index + 1),
                'name' => (string)($category['name'] ?? $category->name ?? $category->Ad ?? 'İsimsiz Kategori'),
            ];
        }

        return $analysis;
    }

    public function upload(Request $request)
    {
        $request->validate([
            'xml_file' => 'required|file|mimes:xml|max:51200',
            'import_type' => 'required|in:products,categories,all',
        ]);

        try {
            $file = $request->file('xml_file');
            $content = file_get_contents($file->getPathname());
            
            // Enable internal errors for XML parsing
            libxml_use_internal_errors(true);
            
            $xml = simplexml_load_string($content);
            
            if ($xml === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'XML dosyası geçersiz'
                ]);
            }

            // Create import record
            $importId = DB::table('xml_imports')->insertGetId([
                'vendor_id' => null, // Admin import
                'filename' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'import_type' => $request->import_type,
                'status' => 'processing',
                'total_items' => 0,
                'processed_items' => 0,
                'successful_items' => 0,
                'failed_items' => 0,
                'error_log' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Process import
            $this->processImport($xml, $importId, $request->import_type);

            return response()->json([
                'success' => true,
                'message' => 'XML içe aktarma başlatıldı',
                'import_id' => $importId
            ]);

        } catch (\Exception $e) {
            Log::error('XML Upload Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'XML yükleme sırasında hata oluştu: ' . $e->getMessage()
            ]);
        }
    }

    private function processImport($xml, $importId, $importType)
    {
        $totalItems = 0;
        $processedItems = 0;
        $successfulItems = 0;
        $failedItems = 0;
        $errors = [];

        try {
            if ($importType === 'products' || $importType === 'all') {
                $products = $xml->xpath('//product | //item | //urun | //*[contains(local-name(), "product")] | //*[contains(local-name(), "item")] | //*[contains(local-name(), "urun")]');
                $totalItems += count($products);

                foreach ($products as $product) {
                    try {
                        $this->importProduct($product);
                        $successfulItems++;
                    } catch (\Exception $e) {
                        $failedItems++;
                        $errors[] = 'Ürün hatası: ' . $e->getMessage();
                    }
                    $processedItems++;
                }
            }

            if ($importType === 'categories' || $importType === 'all') {
                $categories = $xml->xpath('//category | //kategori | //*[contains(local-name(), "category")] | //*[contains(local-name(), "kategori")]');
                $totalItems += count($categories);

                foreach ($categories as $category) {
                    try {
                        $this->importCategory($category);
                        $successfulItems++;
                    } catch (\Exception $e) {
                        $failedItems++;
                        $errors[] = 'Kategori hatası: ' . $e->getMessage();
                    }
                    $processedItems++;
                }
            }

            // Update import record
            DB::table('xml_imports')->where('id', $importId)->update([
                'status' => 'completed',
                'total_items' => $totalItems,
                'processed_items' => $processedItems,
                'successful_items' => $successfulItems,
                'failed_items' => $failedItems,
                'error_log' => json_encode($errors),
                'updated_at' => now()
            ]);

        } catch (\Exception $e) {
            DB::table('xml_imports')->where('id', $importId)->update([
                'status' => 'failed',
                'error_log' => json_encode(['Genel hata: ' . $e->getMessage()]),
                'updated_at' => now()
            ]);
        }
    }

    private function importProduct($product)
    {
        $productData = [
            'name' => (string)($product['name'] ?? $product->name ?? $product->Ad ?? 'İsimsiz Ürün'),
            'sku' => (string)($product['sku'] ?? $product->sku ?? $product->Kod ?? uniqid()),
            'price' => (float)($product['price'] ?? $product->price ?? $product->Fiyat_SK ?? 0),
            'description' => (string)($product['description'] ?? $product->description ?? $product->Aciklama ?? ''),
            'category_id' => 1, // Default category
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ];

        DB::table('products')->insert($productData);
    }

    private function importCategory($category)
    {
        $categoryData = [
            'name' => (string)($category['name'] ?? $category->name ?? $category->Ad ?? 'İsimsiz Kategori'),
            'slug' => \Str::slug((string)($category['name'] ?? $category->name ?? $category->Ad ?? 'isimsiz-kategori')),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ];

        DB::table('categories')->insert($categoryData);
    }

    public function history()
    {
        $imports = DB::table('xml_imports')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.xml-import.history', compact('imports'));
    }

    public function show($id)
    {
        $import = DB::table('xml_imports')->find($id);
        
        if (!$import) {
            abort(404);
        }

        return view('admin.xml-import.show', compact('import'));
    }
}
