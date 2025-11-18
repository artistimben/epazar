<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('products_db')->table('products');

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('sku', 'LIKE', "%{$search}%");
                });
            }

            // Filter by status
            if ($request->has('status') && $request->status) {
                if ($request->status === 'active') {
                    $query->where('is_active', 1);
                } elseif ($request->status === 'inactive') {
                    $query->where('is_active', 0);
                }
            }

            // Filter by category
            if ($request->has('category_id') && $request->category_id) {
                $query->where('category_id', $request->category_id);
            }

            // Tab filtering
            if ($request->has('tab')) {
                if ($request->tab === 'active') {
                    $query->where('is_active', 1);
                } elseif ($request->tab === 'pending') {
                    $query->where('admin_approved', false)
                          ->where('admin_rejected', false);
                } elseif ($request->tab === 'inactive') {
                    $query->where('is_active', 0);
                } elseif ($request->tab === 'rejected') {
                    $query->where('admin_rejected', true);
                }
            }

            // Additional filters
            if ($request->has('barcode') && $request->barcode) {
                $query->where('barcode', 'LIKE', "%{$request->barcode}%");
            }

            if ($request->has('sku') && $request->sku) {
                $query->where('sku', 'LIKE', "%{$request->sku}%");
            }

            $perPage = $request->get('per_page', 20);
            $products = $query->orderBy('created_at', 'desc')
                             ->paginate($perPage)
                             ->withQueryString();
            
            // Kategorileri mysql veritabanından çek (catalog_db'de değil, mysql'de)
            $categories = DB::table('categories')
                ->orderBy('name')
                ->get();

            $stats = [
                'total' => DB::connection('products_db')->table('products')->count(),
                'active' => DB::connection('products_db')->table('products')->where('is_active', 1)->count(),
                'draft' => DB::connection('products_db')->table('products')->where('is_active', 0)->count(),
                'out_of_stock' => DB::connection('products_db')->table('products')->where('stock_quantity', '<=', 0)->count(),
            ];

            // Tab istatistikleri
            $tabStats = [
                'all' => DB::connection('products_db')->table('products')->count(),
                'active' => DB::connection('products_db')->table('products')->where('is_active', 1)->count(),
                'pending' => DB::connection('products_db')->table('products')
                    ->where('admin_approved', false)
                    ->where('admin_rejected', false)
                    ->count(),
                'inactive' => DB::connection('products_db')->table('products')->where('is_active', 0)->count(),
                'rejected' => DB::connection('products_db')->table('products')->where('admin_rejected', true)->count(),
            ];

            return view('admin.products.index', compact('products', 'categories', 'stats', 'tabStats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching products: ' . $e->getMessage());
            $products = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            $categories = collect([]);
            $stats = ['total' => 0, 'active' => 0, 'draft' => 0, 'out_of_stock' => 0];
            return view('admin.products.index', compact('products', 'categories', 'stats'));
        }
    }

    public function create()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        // Kategorileri mysql'den çek
        $categories = DB::table('categories')
            ->orderBy('name')
            ->get();

        $vendors = DB::connection('products_db')
            ->table('vendors')
            ->where('status', 'active')
            ->orderBy('business_name')
            ->get();

        return view('admin.products.create', compact('categories', 'vendors'));
    }

    public function store(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:products_db.products,slug',
                'description' => 'required|string',
                'short_description' => 'nullable|string',
                'category_id' => 'required|integer',
                'vendor_id' => 'required|integer',
                'sku' => 'required|string|max:100|unique:products_db.products,sku',
                'price' => 'required|numeric|min:0',
                'compare_price' => 'nullable|numeric|min:0',
                'cost_price' => 'nullable|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'main_image' => 'nullable|string',
                'gallery' => 'nullable|json',
                'status' => 'required|in:active,draft,inactive',
                'is_featured' => 'boolean',
                'weight' => 'nullable|numeric|min:0',
                'width' => 'nullable|numeric|min:0',
                'height' => 'nullable|numeric|min:0',
                'length' => 'nullable|numeric|min:0',
                'attributes' => 'nullable|array',
            ]);

            // Generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $validated['is_featured'] = $request->has('is_featured');
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            // Store attributes separately
            $attributes = $request->input('attributes', []);
            unset($validated['attributes']);

            $productId = DB::connection('products_db')->table('products')->insertGetId($validated);

            // Save product attributes
            if (!empty($attributes)) {
                foreach ($attributes as $attrId => $attrValue) {
                    if (!empty($attrValue)) {
                        // Get attribute details
                        $categoryAttr = DB::connection('products_db')
                            ->table('category_attributes')
                            ->where('id', $attrId)
                            ->first();

                        if ($categoryAttr) {
                            DB::connection('products_db')->table('product_attributes')->insert([
                                'product_id' => $productId,
                                'category_attribute_id' => $attrId,
                                'attribute_name' => $categoryAttr->attribute_name,
                                'attribute_value' => is_array($attrValue) ? json_encode($attrValue) : $attrValue,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Ürün ve özellikleri başarıyla eklendi');
        } catch (\Exception $e) {
            \Log::error('Error creating product: ' . $e->getMessage());
            return back()
                ->with('error', 'Ürün eklenirken hata oluştu: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $product = DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->first();

            if (!$product) {
                return redirect()
                    ->route('admin.products.index')
                    ->with('error', 'Ürün bulunamadı');
            }

            // Kategoriyi mysql'den çek
            $category = DB::table('categories')
                ->where('id', $product->category_id)
                ->first();

            $vendor = DB::connection('products_db')
                ->table('vendors')
                ->where('id', $product->vendor_id)
                ->first();

            return view('admin.products.show', compact('product', 'category', 'vendor'));
        } catch (\Exception $e) {
            \Log::error('Error fetching product: ' . $e->getMessage());
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Ürün yüklenirken hata oluştu');
        }
    }

    public function edit($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $product = DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->first();

            if (!$product) {
                return redirect()
                    ->route('admin.products.index')
                    ->with('error', 'Ürün bulunamadı');
            }

            // Kategorileri mysql'den çek
            $categories = DB::table('categories')
                ->orderBy('name')
                ->get();

            $vendors = DB::connection('products_db')
                ->table('vendors')
                ->where('status', 'active')
                ->orderBy('business_name')
                ->get();

            return view('admin.products.edit', compact('product', 'categories', 'vendors'));
        } catch (\Exception $e) {
            \Log::error('Error fetching product: ' . $e->getMessage());
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Ürün yüklenirken hata oluştu');
        }
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:products_db.products,slug,' . $id,
                'description' => 'required|string',
                'short_description' => 'nullable|string',
                'category_id' => 'required|integer',
                'vendor_id' => 'required|integer',
                'sku' => 'required|string|max:100|unique:products_db.products,sku,' . $id,
                'price' => 'required|numeric|min:0',
                'compare_price' => 'nullable|numeric|min:0',
                'cost_price' => 'nullable|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'main_image' => 'nullable|string',
                'gallery' => 'nullable|json',
                'status' => 'required|in:active,draft,inactive',
                'is_featured' => 'boolean',
                'weight' => 'nullable|numeric|min:0',
                'width' => 'nullable|numeric|min:0',
                'height' => 'nullable|numeric|min:0',
                'length' => 'nullable|numeric|min:0',
            ]);

            // Generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $validated['is_featured'] = $request->has('is_featured');
            $validated['updated_at'] = now();

            DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->update($validated);

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Ürün başarıyla güncellendi');
        } catch (\Exception $e) {
            \Log::error('Error updating product: ' . $e->getMessage());
            return back()
                ->with('error', 'Ürün güncellenirken hata oluştu: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            DB::connection('products_db')->table('products')->where('id', $id)->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Ürün başarıyla silindi'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting product: ' . $e->getMessage());
            return response()->json([
                'error' => 'Silme hatası: ' . $e->getMessage()
            ], 500);
        }
    }

    public function toggleStatus($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $product = DB::connection('products_db')->table('products')->where('id', $id)->first();

            if (!$product) {
                return response()->json(['error' => 'Ürün bulunamadı'], 404);
            }

            $newStatus = $product->status === 'active' ? 'inactive' : 'active';

            DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->update([
                    'status' => $newStatus,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Ürün durumu güncellendi',
                'status' => $newStatus
            ]);
        } catch (\Exception $e) {
            \Log::error('Error toggling product status: ' . $e->getMessage());
            return response()->json(['error' => 'Hata oluştu'], 500);
        }
    }

    public function bulkAction(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'action' => 'required|in:activate,deactivate,delete,feature,unfeature',
                'product_ids' => 'required|array',
                'product_ids.*' => 'integer',
            ]);

            $productIds = $validated['product_ids'];
            $action = $validated['action'];

            switch ($action) {
                case 'activate':
                    DB::connection('products_db')
                        ->table('products')
                        ->whereIn('id', $productIds)
                        ->update(['status' => 'active', 'updated_at' => now()]);
                    $message = 'Ürünler aktif hale getirildi';
                    break;

                case 'deactivate':
                    DB::connection('products_db')
                        ->table('products')
                        ->whereIn('id', $productIds)
                        ->update(['status' => 'inactive', 'updated_at' => now()]);
                    $message = 'Ürünler pasif hale getirildi';
                    break;

                case 'delete':
                    DB::connection('products_db')
                        ->table('products')
                        ->whereIn('id', $productIds)
                        ->delete();
                    $message = 'Ürünler silindi';
                    break;

                case 'feature':
                    DB::connection('products_db')
                        ->table('products')
                        ->whereIn('id', $productIds)
                        ->update(['is_featured' => true, 'updated_at' => now()]);
                    $message = 'Ürünler öne çıkarıldı';
                    break;

                case 'unfeature':
                    DB::connection('products_db')
                        ->table('products')
                        ->whereIn('id', $productIds)
                        ->update(['is_featured' => false, 'updated_at' => now()]);
                    $message = 'Ürünler öne çıkartmadan kaldırıldı';
                    break;

                default:
                    return response()->json(['error' => 'Geçersiz işlem'], 400);
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in bulk action: ' . $e->getMessage());
            return response()->json(['error' => 'Toplu işlem hatası: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get pending approval products
     */
    public function pendingApproval(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $query = DB::connection('products_db')
                ->table('products')
                ->where('admin_approved', false)
                ->where('admin_rejected', false);

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('sku', 'LIKE', "%{$search}%");
                });
            }

            $products = $query->orderBy('created_at', 'asc')->paginate(20);
            
            // Kategorileri mysql'den çek
            $categories = DB::table('categories')
                ->orderBy('name')
                ->get();

            $stats = [
                'pending' => DB::connection('products_db')
                    ->table('products')
                    ->where('admin_approved', false)
                    ->where('admin_rejected', false)
                    ->count(),
                'approved_today' => DB::connection('products_db')
                    ->table('products')
                    ->where('admin_approved', true)
                    ->whereDate('admin_approved_at', today())
                    ->count(),
                'rejected_today' => DB::connection('products_db')
                    ->table('products')
                    ->where('admin_rejected', true)
                    ->whereDate('admin_rejected_at', today())
                    ->count(),
            ];

            return view('admin.products.pending-approval', compact('products', 'categories', 'stats'));
        } catch (\Exception $e) {
            \Log::error('Error fetching pending products: ' . $e->getMessage());
            $products = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            $categories = collect([]);
            $stats = ['pending' => 0, 'approved_today' => 0, 'rejected_today' => 0];
            return view('admin.products.pending-approval', compact('products', 'categories', 'stats'));
        }
    }

    /**
     * Approve product
     */
    public function approve($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $adminUser = session('admin_user');
            
            DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->update([
                    'admin_approved' => true,
                    'admin_approved_at' => now(),
                    'admin_approved_by' => $adminUser->id ?? null,
                    'admin_rejected' => false,
                    'rejection_reason' => null,
                    'admin_rejected_at' => null,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Ürün başarıyla onaylandı'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error approving product: ' . $e->getMessage());
            return response()->json([
                'error' => 'Ürün onaylanırken hata oluştu'
            ], 500);
        }
    }

    /**
     * Reject product
     */
    public function reject(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'reason' => 'required|string|max:500'
            ]);

            DB::connection('products_db')
                ->table('products')
                ->where('id', $id)
                ->update([
                    'admin_rejected' => true,
                    'rejection_reason' => $validated['reason'],
                    'admin_rejected_at' => now(),
                    'admin_approved' => false,
                    'admin_approved_at' => null,
                    'admin_approved_by' => null,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Ürün reddedildi'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error rejecting product: ' . $e->getMessage());
            return response()->json([
                'error' => 'Ürün reddedilirken hata oluştu'
            ], 500);
        }
    }

    /**
     * Bulk approve products
     */
    public function bulkApprove(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $productIds = $request->input('product_ids', []);
            $adminUser = session('admin_user');
            
            if (empty($productIds)) {
                return response()->json(['error' => 'Ürün seçilmedi'], 400);
            }

            DB::connection('products_db')
                ->table('products')
                ->whereIn('id', $productIds)
                ->update([
                    'admin_approved' => true,
                    'admin_approved_at' => now(),
                    'admin_approved_by' => $adminUser->id ?? null,
                    'admin_rejected' => false,
                    'rejection_reason' => null,
                    'admin_rejected_at' => null,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => count($productIds) . ' ürün başarıyla onaylandı'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error bulk approving products: ' . $e->getMessage());
            return response()->json([
                'error' => 'Toplu onay hatası'
            ], 500);
        }
    }

    /**
     * Approve all pending products
     */
    public function approveAll(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $adminUser = session('admin_user');
            
            // Get count of pending products
            $pendingCount = DB::connection('products_db')
                ->table('products')
                ->where('admin_approved', false)
                ->where('admin_rejected', false)
                ->count();
            
            if ($pendingCount === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Onay bekleyen ürün bulunamadı'
                ]);
            }
            
            // Approve all pending products
            $approvedCount = DB::connection('products_db')
                ->table('products')
                ->where('admin_approved', false)
                ->where('admin_rejected', false)
                ->update([
                    'admin_approved' => true,
                    'admin_approved_at' => now(),
                    'admin_approved_by' => $adminUser->id ?? null,
                    'admin_rejected' => false,
                    'rejection_reason' => null,
                    'admin_rejected_at' => null,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Tüm bekleyen ürünler başarıyla onaylandı',
                'approved_count' => $approvedCount
            ]);
        } catch (\Exception $e) {
            \Log::error('Error approving all products: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Toplu onay hatası: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get category attributes for dynamic form fields
     */
    public function getCategoryAttributes($categoryId)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $attributes = DB::connection('products_db')
                ->table('category_attributes')
                ->where('category_id', $categoryId)
                ->where('is_active', 1)
                ->orderBy('attribute_name')
                ->get();

            return response()->json([
                'success' => true,
                'attributes' => $attributes
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching category attributes: ' . $e->getMessage());
            return response()->json([
                'error' => 'Kategori özellikleri yüklenirken hata oluştu'
            ], 500);
        }
    }

    /**
     * GEÇİCİ: Bütün ürünleri sil - Test amaçlı
     * Kullanımdan sonra kaldırılacak
     */
    public function deleteAll(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['success' => false, 'message' => 'Yetkiniz yok.'], 403);
        }

        try {
            // Tüm ürünleri say
            $totalCount = DB::connection('products_db')->table('products')->count();
            
            if ($totalCount == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silinecek ürün bulunamadı.',
                    'deleted_count' => 0
                ]);
            }

            // Tüm ürünleri sil
            $deletedCount = DB::connection('products_db')->table('products')->delete();

            // İlişkili tabloları da temizle (opsiyonel)
            // DB::connection('products_db')->table('product_variants')->truncate();
            // DB::connection('products_db')->table('product_attributes')->truncate();
            // DB::connection('products_db')->table('product_attribute_values')->truncate();
            // DB::connection('products_db')->table('reviews')->truncate();

            return response()->json([
                'success' => true,
                'message' => 'Tüm ürünler başarıyla silindi.',
                'deleted_count' => $deletedCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Delete all products error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Silme hatası: ' . $e->getMessage(),
                'deleted_count' => 0
            ], 500);
        }
    }
}

