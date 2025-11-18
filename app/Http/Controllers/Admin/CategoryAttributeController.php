<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryAttributeController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            // PERFORMANS İYİLEŞTİRMESİ: Tüm kategorileri tek sorguda çek
            $allCategories = DB::connection('catalog_db')->table('categories')
                ->orderBy('name')
                ->get()
                ->keyBy('id');
            
            // PHP'de ağaç yapısı oluştur
            $categories = collect([]);
            foreach ($allCategories as $category) {
                $category->children = collect([]);
            }
            
            // Her kategoriye çocuklarını ekle
            foreach ($allCategories as $category) {
                if ($category->parent_id && isset($allCategories[$category->parent_id])) {
                    $allCategories[$category->parent_id]->children->push($category);
                } elseif (!$category->parent_id) {
                    $categories->push($category);
                }
            }

            return view('admin.category-attributes.index', compact('categories'));
        } catch (\Exception $e) {
            \Log::error('Error fetching categories: ' . $e->getMessage());
            $categories = collect([]);
            return view('admin.category-attributes.index', compact('categories'));
        }
    }
    
    public function getAttributesByCategory(Request $request, $categoryId)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            // Kategoriyi kontrol et
            $category = DB::connection('catalog_db')->table('categories')
                ->where('id', $categoryId)
                ->first();
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'error' => 'Kategori bulunamadı (ID: ' . $categoryId . ')'
                ], 404);
            }
            
            $attributes = DB::connection('catalog_db')
                ->table('category_attributes')
                ->where('category_id', $categoryId)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->map(function($attr) {
                    // Options JSON ise decode et
                    if ($attr->options && is_string($attr->options)) {
                        $attr->options = json_decode($attr->options, true);
                    }
                    return $attr;
                });
            
            return response()->json([
                'success' => true,
                'category' => $category,
                'attributes' => $attributes,
                'count' => $attributes->count()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching category attributes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Özellikler yüklenirken hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getAttribute(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $attribute = DB::connection('catalog_db')
                ->table('category_attributes')
                ->where('id', $id)
                ->first();

            if (!$attribute) {
                return response()->json([
                    'success' => false,
                    'error' => 'Özellik bulunamadı'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'attribute' => $attribute
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching attribute: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Özellik yüklenirken hata oluştu'
            ], 500);
        }
    }

    public function create()
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        $categories = DB::connection('catalog_db')->table('categories')
            ->orderBy('name')
            ->get();

        return view('admin.category-attributes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'category_id' => 'required|integer',
                'name' => 'required|string|max:255',
                'label' => 'nullable|string|max:255',
                'type' => 'required|in:text,select,multiselect,number,boolean,date,color,size',
                'is_required' => 'nullable|boolean',
                'options' => 'nullable',
                'unit' => 'nullable|string|max:50',
                'sort_order' => 'nullable|integer',
            ]);

            // Handle options - if it's a string, try to parse it as JSON
            if (isset($validated['options']) && is_string($validated['options'])) {
                $validated['options'] = json_decode($validated['options'], true) ?: $validated['options'];
            }
            
            // Convert options array to JSON
            if (isset($validated['options']) && is_array($validated['options'])) {
                $validated['options'] = json_encode($validated['options']);
            }

            $validated['is_required'] = $request->has('is_required') || ($request->input('is_required') == '1');
            $validated['is_active'] = true;
            $validated['marketplace'] = 'all';
            $validated['label'] = $validated['label'] ?? $validated['name'];
            $validated['sort_order'] = $validated['sort_order'] ?? 0;
            $validated['created_at'] = now();
            $validated['updated_at'] = now();

            DB::connection('catalog_db')->table('category_attributes')->insert($validated);

            return redirect()->route('admin.category-attributes.index')->with('success', 'Kategori özelliği başarıyla eklendi');
        } catch (\Exception $e) {
            \Log::error('Error creating category attribute: ' . $e->getMessage());
            return back()->with('error', 'Özellik eklenirken hata oluştu: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $attribute = DB::connection('catalog_db')
                ->table('category_attributes')
                ->where('id', $id)
                ->first();

            if (!$attribute) {
                return redirect()->route('admin.category-attributes.index')->with('error', 'Özellik bulunamadı');
            }

            $category = DB::connection('catalog_db')->table('categories')
                ->where('id', $attribute->category_id)
                ->first();

            return view('admin.category-attributes.show', compact('attribute', 'category'));
        } catch (\Exception $e) {
            \Log::error('Error fetching category attribute: ' . $e->getMessage());
            return redirect()->route('admin.category-attributes.index')->with('error', 'Özellik yüklenirken hata oluştu');
        }
    }

    public function edit($id)
    {
        if (!session()->has('admin_user')) {
            return redirect()->route('admin.login');
        }

        try {
            $attribute = DB::connection('catalog_db')
                ->table('category_attributes')
                ->where('id', $id)
                ->first();

            if (!$attribute) {
                return redirect()->route('admin.category-attributes.index')->with('error', 'Özellik bulunamadı');
            }

            $categories = DB::connection('catalog_db')->table('categories')
                ->orderBy('name')
                ->get();

            return view('admin.category-attributes.edit', compact('attribute', 'categories'));
        } catch (\Exception $e) {
            \Log::error('Error fetching category attribute: ' . $e->getMessage());
            return redirect()->route('admin.category-attributes.index')->with('error', 'Özellik yüklenirken hata oluştu');
        }
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $validated = $request->validate([
                'category_id' => 'required|integer',
                'name' => 'required|string|max:255',
                'label' => 'nullable|string|max:255',
                'type' => 'required|in:text,select,multiselect,number,boolean,date,color,size',
                'is_required' => 'nullable|boolean',
                'options' => 'nullable',
                'unit' => 'nullable|string|max:50',
                'sort_order' => 'nullable|integer',
            ]);

            // Handle options - if it's a string, try to parse it as JSON
            if (isset($validated['options']) && is_string($validated['options'])) {
                $validated['options'] = json_decode($validated['options'], true) ?: $validated['options'];
            }
            
            // Convert options array to JSON
            if (isset($validated['options']) && is_array($validated['options'])) {
                $validated['options'] = json_encode($validated['options']);
            }

            $validated['is_required'] = $request->has('is_required') || ($request->input('is_required') == '1');
            $validated['marketplace'] = 'all';
            $validated['label'] = $validated['label'] ?? $validated['name'];
            $validated['updated_at'] = now();

            DB::connection('catalog_db')
                ->table('category_attributes')
                ->where('id', $id)
                ->update($validated);

            // Return JSON for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Özellik başarıyla güncellendi'
                ]);
            }

            return redirect()->route('admin.category-attributes.index')->with('success', 'Kategori özelliği başarıyla güncellendi');
        } catch (\Exception $e) {
            \Log::error('Error updating category attribute: ' . $e->getMessage());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Güncelleme hatası: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Özellik güncellenirken hata oluştu: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            DB::connection('catalog_db')->table('category_attributes')->where('id', $id)->delete();
            return response()->json(['success' => true, 'message' => 'Özellik başarıyla silindi']);
        } catch (\Exception $e) {
            \Log::error('Error deleting category attribute: ' . $e->getMessage());
            return response()->json(['error' => 'Silme hatası: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * Auto-generate attributes for a category based on its name
     */
    public function autoGenerateAttributes(Request $request, $categoryId)
    {
        if (!session()->has('admin_user')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $category = DB::connection('catalog_db')->table('categories')->find($categoryId);
            
            if (!$category) {
                return response()->json(['error' => 'Kategori bulunamadı'], 404);
            }

            // Check if attributes already exist
            $existingCount = DB::connection('catalog_db')
                ->table('category_attributes')
                ->where('category_id', $categoryId)
                ->count();

            if ($existingCount > 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Bu kategori için zaten özellikler mevcut. Yeni özellikler eklemek ister misiniz?',
                    'existing_count' => $existingCount
                ]);
            }

            $attributes = $this->getCategoryAttributesTemplate($category->name);
            
            if (empty($attributes)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Bu kategori için uygun şablon bulunamadı'
                ]);
            }

            // Insert attributes
            $inserted = 0;
            foreach ($attributes as $attr) {
                DB::connection('catalog_db')->table('category_attributes')->insert([
                    'category_id' => $categoryId,
                    'name' => $attr['name'],
                    'label' => $attr['label'],
                    'type' => $attr['type'],
                    'is_required' => $attr['is_required'] ?? false,
                    'options' => isset($attr['options']) ? json_encode($attr['options']) : null,
                    'unit' => $attr['unit'] ?? null,
                    'sort_order' => $attr['sort_order'] ?? $inserted,
                    'is_active' => true,
                    'marketplace' => 'all',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $inserted++;
            }

            return response()->json([
                'success' => true,
                'message' => "{$inserted} özellik başarıyla eklendi",
                'count' => $inserted
            ]);

        } catch (\Exception $e) {
            \Log::error('Error auto-generating attributes: ' . $e->getMessage());
            return response()->json(['error' => 'Özellikler oluşturulurken hata: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get attribute templates based on category name
     */
    private function getCategoryAttributesTemplate($categoryName)
    {
        $name = strtolower($categoryName);
        
        // Elektronik kategorileri
        if (str_contains($name, 'telefon') || str_contains($name, 'cep telefon')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'model', 'label' => 'Model', 'type' => 'text', 'is_required' => true, 'sort_order' => 2],
                ['name' => 'color', 'label' => 'Renk', 'type' => 'color', 'is_required' => true, 'sort_order' => 3, 
                 'options' => ['Siyah', 'Beyaz', 'Mavi', 'Kırmızı', 'Gri', 'Altın', 'Gümüş']],
                ['name' => 'storage', 'label' => 'Depolama', 'type' => 'select', 'is_required' => true, 'sort_order' => 4,
                 'options' => ['64GB', '128GB', '256GB', '512GB', '1TB']],
                ['name' => 'ram', 'label' => 'RAM', 'type' => 'select', 'is_required' => true, 'sort_order' => 5,
                 'options' => ['2GB', '3GB', '4GB', '6GB', '8GB', '12GB', '16GB']],
                ['name' => 'screen_size', 'label' => 'Ekran Boyutu', 'type' => 'number', 'unit' => 'inç', 'sort_order' => 6],
                ['name' => 'battery', 'label' => 'Batarya', 'type' => 'number', 'unit' => 'mAh', 'sort_order' => 7],
                ['name' => 'warranty', 'label' => 'Garanti', 'type' => 'select', 'sort_order' => 8,
                 'options' => ['1 Yıl', '2 Yıl', '3 Yıl']],
            ];
        }
        
        if (str_contains($name, 'laptop') || str_contains($name, 'dizüstü') || str_contains($name, 'notebook')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'model', 'label' => 'Model', 'type' => 'text', 'is_required' => true, 'sort_order' => 2],
                ['name' => 'processor', 'label' => 'İşlemci', 'type' => 'text', 'is_required' => true, 'sort_order' => 3],
                ['name' => 'ram', 'label' => 'RAM', 'type' => 'select', 'is_required' => true, 'sort_order' => 4,
                 'options' => ['4GB', '8GB', '16GB', '32GB', '64GB']],
                ['name' => 'storage_type', 'label' => 'Disk Tipi', 'type' => 'select', 'is_required' => true, 'sort_order' => 5,
                 'options' => ['SSD', 'HDD', 'SSD + HDD']],
                ['name' => 'storage_size', 'label' => 'Disk Kapasitesi', 'type' => 'select', 'is_required' => true, 'sort_order' => 6,
                 'options' => ['256GB', '512GB', '1TB', '2TB']],
                ['name' => 'screen_size', 'label' => 'Ekran Boyutu', 'type' => 'number', 'unit' => 'inç', 'is_required' => true, 'sort_order' => 7],
                ['name' => 'graphics_card', 'label' => 'Ekran Kartı', 'type' => 'text', 'sort_order' => 8],
                ['name' => 'os', 'label' => 'İşletim Sistemi', 'type' => 'select', 'sort_order' => 9,
                 'options' => ['Windows 10', 'Windows 11', 'macOS', 'Linux', 'FreeDOS']],
            ];
        }
        
        // Giyim kategorileri
        if (str_contains($name, 'tişört') || str_contains($name, 't-shirt') || str_contains($name, 'gömlek') || 
            str_contains($name, 'bluz') || str_contains($name, 'sweatshirt') || str_contains($name, 'kazak')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'size', 'label' => 'Beden', 'type' => 'size', 'is_required' => true, 'sort_order' => 2,
                 'options' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL']],
                ['name' => 'color', 'label' => 'Renk', 'type' => 'color', 'is_required' => true, 'sort_order' => 3,
                 'options' => ['Siyah', 'Beyaz', 'Gri', 'Lacivert', 'Mavi', 'Kırmızı', 'Yeşil', 'Sarı', 'Turuncu', 'Mor']],
                ['name' => 'material', 'label' => 'Kumaş', 'type' => 'select', 'sort_order' => 4,
                 'options' => ['%100 Pamuk', '%50 Pamuk %50 Polyester', 'Polyester', 'Viskon', 'Likra Karışımlı']],
                ['name' => 'pattern', 'label' => 'Desen', 'type' => 'select', 'sort_order' => 5,
                 'options' => ['Düz', 'Çizgili', 'Desenli', 'Baskılı', 'Nakışlı']],
                ['name' => 'fit', 'label' => 'Kesim', 'type' => 'select', 'sort_order' => 6,
                 'options' => ['Regular Fit', 'Slim Fit', 'Oversize', 'Crop']],
            ];
        }
        
        if (str_contains($name, 'pantolon') || str_contains($name, 'jean') || str_contains($name, 'kot')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'size', 'label' => 'Beden', 'type' => 'size', 'is_required' => true, 'sort_order' => 2,
                 'options' => ['28', '29', '30', '31', '32', '33', '34', '36', '38', '40', '42', '44']],
                ['name' => 'color', 'label' => 'Renk', 'type' => 'color', 'is_required' => true, 'sort_order' => 3,
                 'options' => ['Siyah', 'Lacivert', 'Mavi', 'Gri', 'Kahverengi', 'Beyaz', 'Haki']],
                ['name' => 'material', 'label' => 'Kumaş', 'type' => 'select', 'sort_order' => 4,
                 'options' => ['Denim', 'Kot', 'Pamuklu', 'Polyester', 'Likralı']],
                ['name' => 'fit', 'label' => 'Kesim', 'type' => 'select', 'sort_order' => 5,
                 'options' => ['Slim Fit', 'Regular Fit', 'Straight Fit', 'Skinny', 'Boyfriend', 'Mom Fit']],
                ['name' => 'waist_type', 'label' => 'Bel Tipi', 'type' => 'select', 'sort_order' => 6,
                 'options' => ['Normal Bel', 'Yüksek Bel', 'Düşük Bel']],
            ];
        }
        
        if (str_contains($name, 'ayakkabı') || str_contains($name, 'bot') || str_contains($name, 'spor ayakkab')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'size', 'label' => 'Numara', 'type' => 'select', 'is_required' => true, 'sort_order' => 2,
                 'options' => ['36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46']],
                ['name' => 'color', 'label' => 'Renk', 'type' => 'color', 'is_required' => true, 'sort_order' => 3,
                 'options' => ['Siyah', 'Beyaz', 'Gri', 'Mavi', 'Kırmızı', 'Kahverengi', 'Bej']],
                ['name' => 'material', 'label' => 'Malzeme', 'type' => 'select', 'sort_order' => 4,
                 'options' => ['Deri', 'Suni Deri', 'Tekstil', 'Süet', 'Kumaş']],
                ['name' => 'sole_type', 'label' => 'Taban Tipi', 'type' => 'select', 'sort_order' => 5,
                 'options' => ['Kauçuk', 'Eva', 'Termo', 'Polyuretan']],
            ];
        }
        
        // Ev & Yaşam
        if (str_contains($name, 'mobilya') || str_contains($name, 'koltuk') || str_contains($name, 'sandalye') || 
            str_contains($name, 'masa') || str_contains($name, 'dolap')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'sort_order' => 1],
                ['name' => 'material', 'label' => 'Malzeme', 'type' => 'select', 'is_required' => true, 'sort_order' => 2,
                 'options' => ['Ahşap', 'Metal', 'Plastik', 'Cam', 'MDF', 'Sunta']],
                ['name' => 'color', 'label' => 'Renk', 'type' => 'color', 'is_required' => true, 'sort_order' => 3,
                 'options' => ['Siyah', 'Beyaz', 'Kahverengi', 'Gri', 'Bej', 'Ceviz', 'Meşe']],
                ['name' => 'width', 'label' => 'Genişlik', 'type' => 'number', 'unit' => 'cm', 'sort_order' => 4],
                ['name' => 'height', 'label' => 'Yükseklik', 'type' => 'number', 'unit' => 'cm', 'sort_order' => 5],
                ['name' => 'depth', 'label' => 'Derinlik', 'type' => 'number', 'unit' => 'cm', 'sort_order' => 6],
                ['name' => 'warranty', 'label' => 'Garanti', 'type' => 'select', 'sort_order' => 7,
                 'options' => ['1 Yıl', '2 Yıl', '3 Yıl', '5 Yıl']],
            ];
        }
        
        // Kitap
        if (str_contains($name, 'kitap') || str_contains($name, 'roman') || str_contains($name, 'dergi')) {
            return [
                ['name' => 'author', 'label' => 'Yazar', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'publisher', 'label' => 'Yayınevi', 'type' => 'text', 'is_required' => true, 'sort_order' => 2],
                ['name' => 'isbn', 'label' => 'ISBN', 'type' => 'text', 'sort_order' => 3],
                ['name' => 'page_count', 'label' => 'Sayfa Sayısı', 'type' => 'number', 'sort_order' => 4],
                ['name' => 'language', 'label' => 'Dil', 'type' => 'select', 'is_required' => true, 'sort_order' => 5,
                 'options' => ['Türkçe', 'İngilizce', 'Almanca', 'Fransızca', 'İspanyolca']],
                ['name' => 'cover_type', 'label' => 'Kapak Tipi', 'type' => 'select', 'sort_order' => 6,
                 'options' => ['Karton Kapak', 'Ciltsiz', 'Ciltli', 'Plastik Kapak']],
                ['name' => 'publication_year', 'label' => 'Yayın Yılı', 'type' => 'number', 'sort_order' => 7],
            ];
        }
        
        // Oyuncak
        if (str_contains($name, 'oyuncak')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'sort_order' => 1],
                ['name' => 'age_range', 'label' => 'Yaş Aralığı', 'type' => 'select', 'is_required' => true, 'sort_order' => 2,
                 'options' => ['0-1 Yaş', '1-3 Yaş', '3-6 Yaş', '6-9 Yaş', '9-12 Yaş', '12+ Yaş']],
                ['name' => 'material', 'label' => 'Malzeme', 'type' => 'select', 'sort_order' => 3,
                 'options' => ['Plastik', 'Ahşap', 'Kumaş', 'Metal', 'Karma']],
                ['name' => 'battery_required', 'label' => 'Pil Gereksinimi', 'type' => 'boolean', 'sort_order' => 4],
                ['name' => 'battery_included', 'label' => 'Pil Dahil mi?', 'type' => 'boolean', 'sort_order' => 5],
            ];
        }
        
        // Kozmetik
        if (str_contains($name, 'kozmetik') || str_contains($name, 'makyaj') || str_contains($name, 'parfüm') ||
            str_contains($name, 'cilt bakım')) {
            return [
                ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
                ['name' => 'volume', 'label' => 'Hacim', 'type' => 'number', 'unit' => 'ml', 'sort_order' => 2],
                ['name' => 'skin_type', 'label' => 'Cilt Tipi', 'type' => 'select', 'sort_order' => 3,
                 'options' => ['Tüm Cilt Tipleri', 'Kuru Cilt', 'Yağlı Cilt', 'Karma Cilt', 'Hassas Cilt']],
                ['name' => 'spf', 'label' => 'SPF Değeri', 'type' => 'select', 'sort_order' => 4,
                 'options' => ['SPF 15', 'SPF 30', 'SPF 50', 'SPF 50+']],
                ['name' => 'gender', 'label' => 'Cinsiyet', 'type' => 'select', 'sort_order' => 5,
                 'options' => ['Kadın', 'Erkek', 'Unisex']],
            ];
        }
        
        // Genel özellikler (kategori tanınmadıysa)
        return [
            ['name' => 'brand', 'label' => 'Marka', 'type' => 'text', 'is_required' => true, 'sort_order' => 1],
            ['name' => 'model', 'label' => 'Model', 'type' => 'text', 'sort_order' => 2],
            ['name' => 'color', 'label' => 'Renk', 'type' => 'color', 'sort_order' => 3,
             'options' => ['Siyah', 'Beyaz', 'Gri', 'Mavi', 'Kırmızı', 'Yeşil']],
            ['name' => 'material', 'label' => 'Malzeme', 'type' => 'text', 'sort_order' => 4],
            ['name' => 'warranty', 'label' => 'Garanti', 'type' => 'select', 'sort_order' => 5,
             'options' => ['1 Yıl', '2 Yıl', '3 Yıl']],
        ];
    }

}

