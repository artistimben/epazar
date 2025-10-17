<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryAttributeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CategoryAttribute::with('category');
        
        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        
        $attributes = $query->orderBy('category_id')->orderBy('sort_order')->paginate(20);
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        
        return view('admin.category-attributes.index', compact('attributes', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $typeOptions = CategoryAttribute::getTypeOptions();
        
        return view('admin.category-attributes.create', compact('categories', 'typeOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,number,select,multiselect,color,size,boolean',
            'options' => 'nullable|array',
            'unit' => 'nullable|string|max:50',
            'is_required' => 'boolean',
            'is_variant' => 'boolean',
            'is_filterable' => 'boolean',
            'is_searchable' => 'boolean',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);
        
        $data = $request->all();
        $data['slug'] = Str::slug($data['name']);
        
        // Ensure unique slug within category
        $originalSlug = $data['slug'];
        $counter = 1;
        while (CategoryAttribute::where('category_id', $data['category_id'])
            ->where('slug', $data['slug'])
            ->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        CategoryAttribute::create($data);
        
        return redirect()->route('admin.category-attributes.index')
            ->with('success', 'Kategori özelliği başarıyla oluşturuldu.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CategoryAttribute $categoryAttribute)
    {
        $categoryAttribute->load('category', 'productAttributeValues.product');
        
        return view('admin.category-attributes.show', compact('categoryAttribute'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CategoryAttribute $categoryAttribute)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $typeOptions = CategoryAttribute::getTypeOptions();
        
        return view('admin.category-attributes.edit', compact('categoryAttribute', 'categories', 'typeOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategoryAttribute $categoryAttribute)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,number,select,multiselect,color,size,boolean',
            'options' => 'nullable|array',
            'unit' => 'nullable|string|max:50',
            'is_required' => 'boolean',
            'is_variant' => 'boolean',
            'is_filterable' => 'boolean',
            'is_searchable' => 'boolean',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);
        
        $data = $request->all();
        $data['slug'] = Str::slug($data['name']);
        
        // Ensure unique slug within category (excluding current record)
        $originalSlug = $data['slug'];
        $counter = 1;
        while (CategoryAttribute::where('category_id', $data['category_id'])
            ->where('slug', $data['slug'])
            ->where('id', '!=', $categoryAttribute->id)
            ->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        $categoryAttribute->update($data);
        
        return redirect()->route('admin.category-attributes.index')
            ->with('success', 'Kategori özelliği başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoryAttribute $categoryAttribute)
    {
        // Check if attribute is used by products
        if ($categoryAttribute->productAttributeValues()->exists()) {
            return redirect()->route('admin.category-attributes.index')
                ->with('error', 'Bu özellik kullanılan ürünlerde mevcut olduğu için silinemez.');
        }
        
        $categoryAttribute->delete();
        
        return redirect()->route('admin.category-attributes.index')
            ->with('success', 'Kategori özelliği başarıyla silindi.');
    }
}
