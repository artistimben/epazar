<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\CategoryMappingProfile;
use App\Models\CategoryMappingItem;
use Illuminate\Http\Request;

class CategoryMappingProfileController extends Controller
{
    /**
     * Yeni profil kaydet
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255|unique:category_mapping_profiles,name',
                'mappings' => 'required|array',
                'mappings.*.xml_category' => 'required|string',
                'mappings.*.system_category_id' => 'required|integer|exists:categories,id',
            ]);

            // Profil oluştur
            $profile = CategoryMappingProfile::create([
                'name' => $request->name,
                'description' => $request->description ?? '',
            ]);

            // Eşleştirmeleri kaydet
            foreach ($request->mappings as $mapping) {
                CategoryMappingItem::create([
                    'profile_id' => $profile->id,
                    'xml_category' => $mapping['xml_category'],
                    'system_category_id' => $mapping['system_category_id'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Profil başarıyla kaydedildi!',
                'profile' => $profile,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profil kaydedilemedi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Profil yükle
     */
    public function load($id)
    {
        try {
            $profile = CategoryMappingProfile::with('items.systemCategory')->findOrFail($id);

            $mappings = $profile->items->map(function ($item) {
                return [
                    'xml_category' => $item->xml_category,
                    'system_category_id' => $item->system_category_id,
                    'system_category_name' => $item->systemCategory ? $item->systemCategory->name : 'Silinmiş',
                ];
            });

            return response()->json([
                'success' => true,
                'profile' => $profile,
                'mappings' => $mappings,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profil yüklenemedi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Profil güncelle
     */
    public function update(Request $request, $id)
    {
        try {
            $profile = CategoryMappingProfile::findOrFail($id);

            $request->validate([
                'mappings' => 'required|array',
                'mappings.*.xml_category' => 'required|string',
                'mappings.*.system_category_id' => 'required|integer|exists:categories,id',
            ]);

            // Eski eşleştirmeleri sil
            $profile->items()->delete();

            // Yeni eşleştirmeleri ekle
            foreach ($request->mappings as $mapping) {
                CategoryMappingItem::create([
                    'profile_id' => $profile->id,
                    'xml_category' => $mapping['xml_category'],
                    'system_category_id' => $mapping['system_category_id'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Profil güncellendi!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profil güncellenemedi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Profil sil
     */
    public function destroy($id)
    {
        try {
            $profile = CategoryMappingProfile::findOrFail($id);
            $profile->delete(); // Cascade delete items otomatik

            return response()->json([
                'success' => true,
                'message' => 'Profil silindi!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profil silinemedi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
