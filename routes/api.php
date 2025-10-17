<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VendorApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Vendor API Routes
|--------------------------------------------------------------------------
|
| API endpoints for external systems to send products to vendors
|
*/

// Vendor Product API Routes
Route::prefix('vendor')->group(function () {
    // Product endpoints
    Route::post('/products', [VendorApiController::class, 'storeProducts']);
    Route::get('/products/{sku}', [VendorApiController::class, 'getProduct']);
    
    // XML feed endpoint
    Route::post('/xml-feed', [VendorApiController::class, 'storeXmlFeed']);
    
    // Category endpoints
    Route::post('/categories', [VendorApiController::class, 'storeCategories']);
    
    // API key generation (requires authentication)
    Route::middleware('auth')->post('/generate-key', [VendorApiController::class, 'generateApiKey']);
    Route::middleware('auth')->post('/deactivate-key', [VendorApiController::class, 'deactivateApiKey']);
});

/*
|--------------------------------------------------------------------------
| API Documentation
|--------------------------------------------------------------------------
*/

Route::get('/docs', function () {
    return response()->json([
        'title' => 'Vendor API Documentation',
        'version' => '1.0.0',
        'description' => 'API for external systems to send products to vendors',
        'base_url' => url('/api'),
        'endpoints' => [
            [
                'method' => 'POST',
                'url' => '/api/vendor/products',
                'description' => 'Send multiple products to vendor',
                'headers' => [
                    'Content-Type: application/json',
                    'X-API-Key: your_api_key'
                ],
                'body' => [
                    'products' => [
                        [
                            'name' => 'Product Name',
                            'price' => 99.99,
                            'stock_quantity' => 100,
                            'description' => 'Product description',
                            'sku' => 'UNIQUE-SKU',
                            'category' => 'Category Name',
                            'images' => ['https://example.com/image1.jpg'],
                            'attributes' => [
                                'color' => 'Red',
                                'size' => 'Large'
                            ]
                        ]
                    ],
                    'auto_activate' => false,
                    'update_existing' => true
                ]
            ],
            [
                'method' => 'POST',
                'url' => '/api/vendor/xml-feed',
                'description' => 'Send XML feed data to vendor',
                'headers' => [
                    'Content-Type: application/json',
                    'X-API-Key: your_api_key'
                ],
                'body' => [
                    'xml_data' => '<products><product><name>Product</name><price>99.99</price></product></products>',
                    'auto_activate' => false,
                    'update_existing' => true
                ]
            ],
            [
                'method' => 'POST',
                'url' => '/api/vendor/categories',
                'description' => 'Send categories to vendor',
                'headers' => [
                    'Content-Type: application/json',
                    'X-API-Key: your_api_key'
                ],
                'body' => [
                    'categories' => [
                        [
                            'name' => 'Category Name',
                            'description' => 'Category description',
                            'parent_id' => null
                        ]
                    ]
                ]
            ],
            [
                'method' => 'GET',
                'url' => '/api/vendor/products/{sku}',
                'description' => 'Get product information by SKU',
                'headers' => [
                    'X-API-Key: your_api_key'
                ]
            ]
        ],
        'authentication' => [
            'type' => 'API Key',
            'header' => 'X-API-Key',
            'description' => 'Include your API key in the X-API-Key header or as api_key parameter'
        ],
        'response_format' => [
            'success' => true,
            'message' => 'Operation completed successfully',
            'results' => [
                'total_processed' => 10,
                'successful' => 8,
                'failed' => 2,
                'errors' => []
            ]
        ]
    ]);
});