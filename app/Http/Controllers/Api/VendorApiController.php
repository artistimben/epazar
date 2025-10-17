<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Vendor API Controller
 * 
 * Diğer sitelerin ürünlerini otomatik olarak gönderebileceği API endpoint'leri
 */
class VendorApiController extends Controller
{
    /**
     * API Key ile vendor doğrulama
     */
    private function authenticateVendor($apiKey)
    {
        if (!$apiKey) {
            return null;
        }

        // API key'i vendor ile eşleştir
        $vendor = DB::table('vendors')
            ->join('users', 'vendors.user_id', '=', 'users.id')
            ->where('users.api_key', $apiKey)
            ->where('vendors.status', 'active')
            ->select('vendors.*', 'users.api_key')
            ->first();

        return $vendor;
    }

    /**
     * Ürün gönderme endpoint'i
     * POST /api/vendor/products
     */
    public function storeProducts(Request $request)
    {
        // API key doğrulama
        $apiKey = $request->header('X-API-Key') ?? $request->input('api_key');
        $vendor = $this->authenticateVendor($apiKey);

        if (!$vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz API anahtarı'
            ], 401);
        }

        // Request validation
        $validator = Validator::make($request->all(), [
            'products' => 'required|array',
            'products.*.name' => 'required|string|max:255',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.stock_quantity' => 'required|integer|min:0',
            'products.*.description' => 'nullable|string',
            'products.*.sku' => 'nullable|string|max:100',
            'products.*.category' => 'nullable|string|max:100',
            'products.*.images' => 'nullable|array',
            'products.*.images.*' => 'url',
            'products.*.attributes' => 'nullable|array',
            'auto_activate' => 'boolean',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation hatası',
                'errors' => $validator->errors()
            ], 422);
        }

        $autoActivate = $request->input('auto_activate', false);
        $updateExisting = $request->input('update_existing', true);
        $products = $request->input('products');
        
        $results = [
            'total_processed' => count($products),
            'successful' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($products as $index => $productData) {
            try {
                $this->importProduct($vendor, $productData, $autoActivate, $updateExisting);
                $results['successful']++;
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = [
                    'index' => $index,
                    'message' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Ürünler işlendi',
            'results' => $results
        ]);
    }

    /**
     * XML feed endpoint'i
     * POST /api/vendor/xml-feed
     */
    public function storeXmlFeed(Request $request)
    {
        // API key doğrulama
        $apiKey = $request->header('X-API-Key') ?? $request->input('api_key');
        $vendor = $this->authenticateVendor($apiKey);

        if (!$vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz API anahtarı'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'xml_data' => 'required|string',
            'auto_activate' => 'boolean',
            'update_existing' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation hatası',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $xml = new \SimpleXMLElement($request->input('xml_data'));
            $autoActivate = $request->input('auto_activate', false);
            $updateExisting = $request->input('update_existing', true);

            $results = [
                'total_found' => 0,
                'successful' => 0,
                'failed' => 0,
                'errors' => []
            ];

            if (isset($xml->products)) {
                $results['total_found'] = count($xml->products->product);
                
                foreach ($xml->products->product as $index => $productXML) {
                    try {
                        $productData = [
                            'name' => (string) $productXML->name,
                            'description' => (string) $productXML->description,
                            'price' => (float) $productXML->price,
                            'stock_quantity' => (int) $productXML->stock_quantity,
                            'sku' => (string) $productXML->sku,
                            'category' => (string) $productXML->category,
                        ];

                        $this->importProduct($vendor, $productData, $autoActivate, $updateExisting);
                        $results['successful']++;
                    } catch (\Exception $e) {
                        $results['failed']++;
                        $results['errors'][] = [
                            'index' => $index,
                            'message' => $e->getMessage()
                        ];
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'XML feed işlendi',
                'results' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'XML parse hatası: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Kategori gönderme endpoint'i
     * POST /api/vendor/categories
     */
    public function storeCategories(Request $request)
    {
        // API key doğrulama
        $apiKey = $request->header('X-API-Key') ?? $request->input('api_key');
        $vendor = $this->authenticateVendor($apiKey);

        if (!$vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz API anahtarı'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'categories' => 'required|array',
            'categories.*.name' => 'required|string|max:100',
            'categories.*.description' => 'nullable|string',
            'categories.*.parent_id' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation hatası',
                'errors' => $validator->errors()
            ], 422);
        }

        $categories = $request->input('categories');
        $results = [
            'total_processed' => count($categories),
            'successful' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($categories as $index => $categoryData) {
            try {
                $this->importCategory($categoryData);
                $results['successful']++;
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = [
                    'index' => $index,
                    'message' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Kategoriler işlendi',
            'results' => $results
        ]);
    }

    /**
     * Ürün durumu sorgulama endpoint'i
     * GET /api/vendor/products/{sku}
     */
    public function getProduct(Request $request, $sku)
    {
        // API key doğrulama
        $apiKey = $request->header('X-API-Key') ?? $request->input('api_key');
        $vendor = $this->authenticateVendor($apiKey);

        if (!$vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz API anahtarı'
            ], 401);
        }

        $product = DB::table('products')
            ->where('vendor_id', $vendor->id)
            ->where('sku', $sku)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Ürün bulunamadı'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => $product->price,
                'stock_quantity' => $product->stock_quantity,
                'is_active' => $product->is_active,
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ]
        ]);
    }

    /**
     * API anahtarı oluşturma endpoint'i
     * POST /api/vendor/generate-key
     */
    public function generateApiKey(Request $request)
    {
        // Bu endpoint sadece admin veya vendor tarafından kullanılabilir
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Giriş yapmanız gerekiyor'
            ], 401);
        }

        $user = Auth::user();
        
        if (!$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor hesabı bulunamadı'
            ], 403);
        }

        // Yeni API key oluştur
        $apiKey = 'vnd_' . Str::random(40);
        
        DB::table('users')
            ->where('id', $user->id)
            ->update(['api_key' => $apiKey]);

        return response()->json([
            'success' => true,
            'message' => 'API anahtarı oluşturuldu',
            'api_key' => $apiKey
        ]);
    }

    /**
     * API anahtarı deaktif etme endpoint'i
     * POST /api/vendor/deactivate-key
     */
    public function deactivateApiKey(Request $request)
    {
        // Bu endpoint sadece admin veya vendor tarafından kullanılabilir
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Giriş yapmanız gerekiyor'
            ], 401);
        }

        $user = Auth::user();
        
        if (!$user->vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor hesabı bulunamadı'
            ], 403);
        }

        // API key'i deaktif et
        DB::table('users')
            ->where('id', $user->id)
            ->update(['api_key' => null]);

        return response()->json([
            'success' => true,
            'message' => 'API anahtarı deaktif edildi'
        ]);
    }

    /**
     * Ürün import et
     */
    private function importProduct($vendor, $productData, $autoActivate = false, $updateExisting = true)
    {
        // Mevcut ürün kontrolü
        $existingProduct = null;
        if ($updateExisting && isset($productData['sku']) && $productData['sku']) {
            $existingProduct = DB::table('products')
                ->where('sku', $productData['sku'])
                ->where('vendor_id', $vendor->id)
                ->first();
        }

        // Kategori işleme
        $categoryId = null;
        if (isset($productData['category']) && $productData['category']) {
            $category = DB::table('categories')
                ->where('name', $productData['category'])
                ->first();
            
            if (!$category) {
                // Yeni kategori oluştur
                $categoryId = DB::table('categories')->insertGetId([
                    'name' => $productData['category'],
                    'slug' => Str::slug($productData['category']),
                    'description' => '',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $categoryId = $category->id;
            }
        }

        // Slug oluştur
        $slug = Str::slug($productData['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (DB::table('products')->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $productDataToInsert = [
            'vendor_id' => $vendor->id,
            'category_id' => $categoryId,
            'name' => $productData['name'],
            'slug' => $slug,
            'description' => $productData['description'] ?? '',
            'price' => $productData['price'],
            'stock_quantity' => $productData['stock_quantity'],
            'sku' => $productData['sku'] ?? 'API-' . time() . '-' . rand(1000, 9999),
            'is_active' => $autoActivate,
            'updated_at' => now(),
        ];

        if ($existingProduct) {
            // Mevcut ürünü güncelle
            DB::table('products')
                ->where('id', $existingProduct->id)
                ->update($productDataToInsert);
        } else {
            // Yeni ürün oluştur
            $productDataToInsert['created_at'] = now();
            DB::table('products')->insert($productDataToInsert);
        }
    }

    /**
     * Kategori import et
     */
    private function importCategory($categoryData)
    {
        $slug = Str::slug($categoryData['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (DB::table('categories')->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        DB::table('categories')->insert([
            'name' => $categoryData['name'],
            'slug' => $slug,
            'description' => $categoryData['description'] ?? '',
            'parent_id' => $categoryData['parent_id'] ?? null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
