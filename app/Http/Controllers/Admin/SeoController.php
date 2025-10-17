<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function index(): View
    {
        $seoSettings = DB::table('seo_settings')->first();
        
        $stats = [
            'total_pages' => DB::table('seo_pages')->count(),
            'optimized_pages' => DB::table('seo_pages')->where('is_optimized', true)->count(),
            'meta_titles' => DB::table('seo_pages')->whereNotNull('meta_title')->count(),
            'meta_descriptions' => DB::table('seo_pages')->whereNotNull('meta_description')->count(),
        ];

        return view('admin.seo.index', compact('seoSettings', 'stats'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_title' => 'required|string|max:60',
            'site_description' => 'required|string|max:160',
            'site_keywords' => 'nullable|string|max:255',
            'google_analytics' => 'nullable|string|max:50',
            'google_search_console' => 'nullable|string|max:100',
            'facebook_pixel' => 'nullable|string|max:50',
            'twitter_handle' => 'nullable|string|max:50',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only([
            'site_title', 'site_description', 'site_keywords',
            'google_analytics', 'google_search_console', 'facebook_pixel', 'twitter_handle'
        ]);

        // OG Image upload
        if ($request->hasFile('og_image')) {
            $image = $request->file('og_image');
            $filename = 'og-image.' . $image->getClientOriginalExtension();
            $data['og_image'] = $image->storeAs('seo', $filename, 'public');
        }

        $existing = DB::table('seo_settings')->first();
        
        if ($existing) {
            DB::table('seo_settings')->where('id', $existing->id)->update([
                ...$data,
                'updated_at' => now()
            ]);
        } else {
            DB::table('seo_settings')->insert([
                ...$data,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Cache'i temizle
        Cache::forget('seo_settings');

        return redirect()->route('admin.seo.index')
            ->with('success', 'SEO ayarları başarıyla güncellendi.');
    }

    public function pages(): View
    {
        $pages = DB::table('seo_pages')
            ->orderBy('page_type')
            ->orderBy('page_name')
            ->get();

        return view('admin.seo.pages', compact('pages'));
    }

    public function updatePage(Request $request, $id)
    {
        $request->validate([
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:60',
            'og_description' => 'nullable|string|max:160',
            'canonical_url' => 'nullable|url',
            'is_optimized' => 'boolean',
        ]);

        DB::table('seo_pages')->where('id', $id)->update([
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'og_title' => $request->og_title,
            'og_description' => $request->og_description,
            'canonical_url' => $request->canonical_url,
            'is_optimized' => $request->boolean('is_optimized', false),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.seo.pages')
            ->with('success', 'Sayfa SEO ayarları güncellendi.');
    }

    public function sitemap()
    {
        $pages = DB::table('seo_pages')
            ->where('is_active', true)
            ->orderBy('priority', 'desc')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        foreach ($pages as $page) {
            $xml .= '<url>';
            $xml .= '<loc>' . url($page->url) . '</loc>';
            $xml .= '<lastmod>' . $page->updated_at . '</lastmod>';
            $xml .= '<changefreq>' . $page->changefreq . '</changefreq>';
            $xml .= '<priority>' . $page->priority . '</priority>';
            $xml .= '</url>';
        }
        
        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }

    public function robots()
    {
        $robots = "User-agent: *\n";
        $robots .= "Allow: /\n";
        $robots .= "Disallow: /admin/\n";
        $robots .= "Disallow: /satici/\n";
        $robots .= "Disallow: /musteri/\n";
        $robots .= "Disallow: /api/\n";
        $robots .= "\nSitemap: " . url('/sitemap.xml');

        return response($robots, 200, [
            'Content-Type' => 'text/plain'
        ]);
    }
}