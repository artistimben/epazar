<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = DB::table('banners')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_banners' => $banners->count(),
            'active_banners' => $banners->where('is_active', true)->count(),
            'inactive_banners' => $banners->where('is_active', false)->count(),
        ];

        return view('admin.banners.index', compact('banners', 'stats'));
    }

    public function create(): View
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url',
            'position' => 'required|in:top,middle,bottom,sidebar',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('banners', $filename, 'public');
        }

        DB::table('banners')->insert([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'link_url' => $request->link_url,
            'position' => $request->position,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->sort_order ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner başarıyla oluşturuldu.');
    }

    public function edit($id): View
    {
        $banner = DB::table('banners')->find($id);
        
        if (!$banner) {
            abort(404);
        }

        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = DB::table('banners')->find($id);
        
        if (!$banner) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url',
            'position' => 'required|in:top,middle,bottom,sidebar',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $imagePath = $banner->image;
        if ($request->hasFile('image')) {
            // Eski resmi sil
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('banners', $filename, 'public');
        }

        DB::table('banners')->where('id', $id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'link_url' => $request->link_url,
            'position' => $request->position,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->sort_order ?? 0,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner başarıyla güncellendi.');
    }

    public function destroy($id)
    {
        $banner = DB::table('banners')->find($id);
        
        if (!$banner) {
            abort(404);
        }

        // Resmi sil
        if ($banner->image && Storage::disk('public')->exists($banner->image)) {
            Storage::disk('public')->delete($banner->image);
        }

        DB::table('banners')->where('id', $id)->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner başarıyla silindi.');
    }

    public function toggle($id)
    {
        $banner = DB::table('banners')->find($id);
        
        if (!$banner) {
            abort(404);
        }

        DB::table('banners')->where('id', $id)->update([
            'is_active' => !$banner->is_active,
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'is_active' => !$banner->is_active
        ]);
    }
}