<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdvancedXmlImport;
use App\Models\XmlImportLog;
use App\Services\AdvancedXmlImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdvancedXmlImportController extends Controller
{
    protected AdvancedXmlImportService $importService;

    public function __construct(AdvancedXmlImportService $importService)
    {
        $this->importService = $importService;
    }

    /**
     * Ana sayfa - Import listesi
     */
    public function index()
    {
        $imports = AdvancedXmlImport::orderBy('created_at', 'desc')->get();
        
        return view('admin.advanced-xml-import.index', compact('imports'));
    }

    /**
     * Yeni import oluştur
     */
    public function create()
    {
        return view('admin.advanced-xml-import.create');
    }

    /**
     * Import'u kaydet
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'xml_url' => 'required|url',
            'download_images' => 'boolean',
            'import_parts' => 'integer|min:1|max:10',
            'product_tag' => 'required|string',
            'primary_key' => 'required|string',
            'multiple_feed' => 'boolean',
            'global_language' => 'required|string',
            'out_of_stock_status' => 'required|string',
            'tax_class' => 'required|string',
            'length_class' => 'required|string',
            'weight_class' => 'required|string',
            'default_manufacturer_id' => 'nullable|integer',
            'default_feature_group' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $import = AdvancedXmlImport::create($request->all());

            // XML'i analiz et
            $analysis = $import->analyzeXml();
            
            if (!$analysis['success']) {
                $import->delete();
                return response()->json([
                    'success' => false,
                    'message' => $analysis['message']
                ], 400);
            }

            // Analiz sonuçlarını güncelle
            $import->update([
                'xml_size_mb' => $analysis['xml_size_mb'],
                'total_products' => $analysis['product_count'],
                'status' => 'active'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Import başarıyla oluşturuldu',
                'import' => $import,
                'analysis' => $analysis
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import oluşturulurken hata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import düzenleme sayfası
     */
    public function edit(AdvancedXmlImport $import)
    {
        return view('admin.advanced-xml-import.edit', compact('import'));
    }

    /**
     * Field mapping sayfası
     */
    public function fieldMapping(AdvancedXmlImport $import)
    {
        $availableFields = [];
        
        // XML'i analiz et ve mevcut alanları al
        $analysis = $import->analyzeXml();
        if ($analysis['success']) {
            $availableFields = $analysis['available_fields'];
        }
        
        return view('admin.advanced-xml-import.field-mapping', compact('import', 'availableFields'));
    }

    /**
     * Import sayfası
     */
    public function import(AdvancedXmlImport $import)
    {
        return view('admin.advanced-xml-import.import', compact('import'));
    }

    /**
     * Import'u güncelle
     */
    public function update(Request $request, AdvancedXmlImport $import)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'xml_url' => 'required|url',
            'download_images' => 'boolean',
            'import_parts' => 'integer|min:1|max:10',
            'product_tag' => 'required|string',
            'primary_key' => 'required|string',
            'multiple_feed' => 'boolean',
            'global_language' => 'required|string',
            'out_of_stock_status' => 'required|string',
            'tax_class' => 'required|string',
            'length_class' => 'required|string',
            'weight_class' => 'required|string',
            'default_manufacturer_id' => 'nullable|integer',
            'default_feature_group' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $import->update($request->all());

            // XML'i yeniden analiz et
            $analysis = $import->analyzeXml();
            
            if (!$analysis['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $analysis['message']
                ], 400);
            }

            // Analiz sonuçlarını güncelle
            $import->update([
                'xml_size_mb' => $analysis['xml_size_mb'],
                'total_products' => $analysis['product_count']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Import başarıyla güncellendi',
                'import' => $import,
                'analysis' => $analysis
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import güncellenirken hata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * XML'i indir ve analiz et
     */
    public function downloadXml(Request $request, AdvancedXmlImport $import)
    {
        try {
            $result = $import->downloadXml();
            
            if ($result['success']) {
                $analysis = $import->analyzeXml();
                $result['analysis'] = $analysis;
            }

            return response()->json($result);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'XML indirme hatası: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Alan eşleştirmelerini güncelle
     */
    public function updateFieldMappings(Request $request, AdvancedXmlImport $import)
    {
        $validator = Validator::make($request->all(), [
            'field_mappings' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $import->update([
                'field_mappings' => $request->field_mappings
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Alan eşleştirmeleri güncellendi'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Alan eşleştirmeleri güncellenirken hata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import'u başlat
     */
    public function startImport(Request $request, AdvancedXmlImport $import)
    {
        try {
            $log = $this->importService->startImport($import, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Import başlatıldı',
                'log_id' => $log->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import başlatılırken hata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import testi
     */
    public function testImport(Request $request, AdvancedXmlImport $import)
    {
        try {
            $result = $this->importService->testImport($import, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Test tamamlandı',
                'result' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test sırasında hata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * CRON endpoint
     */
    public function cron(AdvancedXmlImport $import)
    {
        try {
            $this->importService->startImport($import, ['cron' => true]);

            return response()->json([
                'success' => true,
                'message' => 'CRON import başlatıldı'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'CRON import hatası: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import durumunu kontrol et
     */
    public function status(AdvancedXmlImport $import)
    {
        $log = $import->lastLog;
        
        return response()->json([
            'import' => $import,
            'log' => $log,
            'progress' => $log ? $log->progress_percentage : 0,
            'success_rate' => $log ? $log->success_rate : 0,
        ]);
    }

    /**
     * Import'u sil
     */
    public function destroy(AdvancedXmlImport $import)
    {
        try {
            $import->delete();

            return response()->json([
                'success' => true,
                'message' => 'Import silindi'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import silinirken hata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import logları
     */
    public function logs(AdvancedXmlImport $import)
    {
        $logs = $import->logs()->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.advanced-xml-import.logs', compact('import', 'logs'));
    }
}
