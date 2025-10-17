<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryTreeController extends Controller
{
    public function index()
    {
        // Ana kategorileri ve alt kategorilerini getir
        $categories = Category::with(['children.children.children'])
            ->whereNull('parent_id')
            ->active()
            ->orderBy('sort_order')
            ->get();

        return view('categories.tree', compact('categories'));
    }

    public function getCategoryTree()
    {
        $categories = Category::with(['children.children.children'])
            ->whereNull('parent_id')
            ->active()
            ->orderBy('sort_order')
            ->get();

        return response()->json($categories);
    }

    public function getCategoryPath($categoryId)
    {
        $category = Category::find($categoryId);
        
        if (!$category) {
            return response()->json(['error' => 'Kategori bulunamadı'], 404);
        }

        $path = $category->getBreadcrumb();
        
        return response()->json([
            'category' => $category,
            'path' => $path
        ]);
    }
}