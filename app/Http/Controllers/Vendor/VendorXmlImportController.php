<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\AdvancedXmlImport;
use App\Models\XmlImportLog;
use App\Services\AdvancedXmlImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class VendorXmlImportController extends Controller
{
    protected $xmlImportService;

    public function __construct(AdvancedXmlImportService $xmlImportService)
    {
        $this->xmlImportService = $xmlImportService;
    }

    /**
     * Display a listing of XML imports for the vendor
     */
    public function index(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $imports = AdvancedXmlImport::where('vendor_id', $vendor->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('vendor.xml-import.index', compact('imports'));
    }

    /**
     * Store a new XML import configuration
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'xml_url' => 'nullable|url',
            'download_images' => 'boolean',
            'import_parts' => 'integer|min:1',
            'product_tag' => 'nullable|string',
            'primary_key' => 'nullable|string',
            'global_language' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasyon hatası',
                'errors' => $validator->errors()
            ], 422);
        }

        $vendor = Auth::user()->vendor;

        $import = AdvancedXmlImport::create([
            'vendor_id' => $vendor->id,
            'name' => $request->name,
            'xml_url' => $request->xml_url,
            'download_images' => $request->boolean('download_images', true),
            'import_parts' => $request->input('import_parts', 1),
            'product_tag' => $request->input('product_tag', 'SHOP'),
            'primary_key' => $request->input('primary_key', 'product_id'),
            'multiple_feed' => $request->boolean('multiple_feed', false),
            'global_language' => $request->input('global_language', 'tr'),
            'out_of_stock_status' => $request->input('out_of_stock_status', '2-3_days'),
            'tax_class' => $request->input('tax_class', 'none'),
            'length_class' => $request->input('length_class', 'centimeter'),
            'weight_class' => $request->input('weight_class', 'kilogram'),
            'default_manufacturer_id' => $request->input('default_manufacturer_id'),
            'default_feature_group' => $request->input('default_feature_group'),
            'status' => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'XML import yapılandırması oluşturuldu',
            'import' => $import
        ]);
    }

    /**
     * Download and analyze XML file
     */
    public function downloadXml(Request $request, AdvancedXmlImport $import)
    {
        try {
            // Check if the import belongs to the current vendor
            $vendor = Auth::user()->vendor;
            if ($import->vendor_id !== $vendor->id) {
                return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
            }

            $result = $import->downloadAndAnalyzeXml();

            if ($result['success']) {
            return response()->json([
                'success' => true,
                    'message' => 'XML başarıyla indirildi ve analiz edildi',
                    'data' => [
                        'xml_size_mb' => $import->xml_size_mb,
                        'total_products' => $import->total_products,
                        'sample_product' => $result['sample_product'] ?? null,
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'XML indirme hatası'
            ], 400);

        } catch (\Exception $e) {
            Log::error('XML Download Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload and analyze XML file from computer
     */
    public function uploadXmlFile(Request $request, AdvancedXmlImport $import)
    {
        try {
            // Check if the import belongs to the current vendor
            $vendor = Auth::user()->vendor;
            if ($import->vendor_id !== $vendor->id) {
                return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
            }

            // Validate the file
            $validator = Validator::make($request->all(), [
                'xml_file' => 'required|file|mimes:xml|max:51200', // 50 MB max
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosya geçersiz: ' . $validator->errors()->first()
                ], 422);
            }

            $file = $request->file('xml_file');
            
            // Read the file content
            $xmlContent = file_get_contents($file->getRealPath());
            
            // Analyze the XML content
            $result = $import->analyzeXmlContent($xmlContent);

            if ($result['success']) {
                // Save the file to storage
                $fileName = 'xml_imports/' . $vendor->id . '/' . $import->id . '_' . time() . '.xml';
                \Storage::put($fileName, $xmlContent);
                
                return response()->json([
                    'success' => true,
                    'message' => 'XML başarıyla yüklendi ve analiz edildi',
                    'data' => [
                        'xml_size_mb' => $import->xml_size_mb,
                        'total_products' => $import->total_products,
                        'sample_product' => $result['sample_product'] ?? null,
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'XML analiz hatası'
            ], 400);

        } catch (\Exception $e) {
            Log::error('XML Upload Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show field mapping page
     */
    public function fieldMapping(AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            abort(403, 'Yetkisiz işlem');
        }

        return view('vendor.xml-import.field-mapping', compact('import'));
    }

    /**
     * Update field mappings
     */
    public function updateFieldMappings(Request $request, AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
        }

        $import->field_mappings = $request->input('field_mappings', []);
        $import->save();

            return response()->json([
                'success' => true,
            'message' => 'Alan eşleştirmeleri kaydedildi'
        ]);
    }

    /**
     * Show import & CRON page
     */
    public function import(AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            abort(403, 'Yetkisiz işlem');
        }

        $logs = XmlImportLog::where('import_id', $import->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('vendor.xml-import.import', compact('import', 'logs'));
    }

    /**
     * Start import process
     */
    public function startImport(Request $request, AdvancedXmlImport $import)
    {
        try {
            $vendor = Auth::user()->vendor;
            if ($import->vendor_id !== $vendor->id) {
                return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
            }

            $result = $this->xmlImportService->startImport($import);

            if ($result['success']) {
            return response()->json([
                'success' => true,
                    'message' => 'İçe aktarma başlatıldı',
                    'log_id' => $result['log_id']
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'İçe aktarma başlatılamadı'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Start Import Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test import (first 10 products)
     */
    public function testImport(Request $request, AdvancedXmlImport $import)
    {
        try {
            $vendor = Auth::user()->vendor;
            if ($import->vendor_id !== $vendor->id) {
                return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
            }

            $result = $this->xmlImportService->testImport($import, 10);

            return response()->json($result);

        } catch (\Exception $e) {
            Log::error('Test Import Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Test hatası: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get import status
     */
    public function getImportStatus(AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
        }

        $latestLog = XmlImportLog::where('import_id', $import->id)
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json([
            'success' => true,
            'import' => [
                'status' => $import->status,
                'total_products' => $import->total_products,
                'processed_products' => $import->processed_products,
                'successful_products' => $import->successful_products,
                'failed_products' => $import->failed_products,
                'last_import_time' => $import->last_import_time,
            ],
            'latest_log' => $latestLog ? [
                'status' => $latestLog->status,
                'total_items' => $latestLog->total_items,
                'processed_items' => $latestLog->processed_items,
                'successful_items' => $latestLog->successful_items,
                'failed_items' => $latestLog->failed_items,
                'started_at' => $latestLog->started_at,
                'completed_at' => $latestLog->completed_at,
            ] : null
        ]);
    }

    /**
     * Get CRON job link
     */
    public function getCronJobLink(AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
        }

        $cronUrl = route('vendor.xml-import.cron', ['import' => $import->id]);

        return response()->json([
            'success' => true,
            'cron_url' => $cronUrl,
            'cron_command' => "*/30 * * * * curl -s {$cronUrl}"
        ]);
    }

    /**
     * Get import logs
     */
    public function getImportLogs(AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            return response()->json(['success' => false, 'message' => 'Yetkisiz işlem'], 403);
        }

        $logs = XmlImportLog::where('import_id', $import->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'logs' => $logs
        ]);
    }

    /**
     * Delete an import configuration
     */
    public function destroy(AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            abort(403, 'Yetkisiz işlem');
        }

        $import->delete();

        return redirect()->route('vendor.xml-import.index')
            ->with('success', 'XML import yapılandırması silindi');
    }

    /**
     * Update an import configuration
     */
    public function update(Request $request, AdvancedXmlImport $import)
    {
        $vendor = Auth::user()->vendor;
        if ($import->vendor_id !== $vendor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Yetkisiz işlem'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'xml_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasyon hatası',
                'errors' => $validator->errors()
            ], 422);
        }

        $import->update([
            'name' => $request->input('name', $import->name),
            'xml_url' => $request->input('xml_url', $import->xml_url),
            'download_images' => $request->boolean('download_images', $import->download_images),
            'import_parts' => $request->input('import_parts', $import->import_parts),
            'product_tag' => $request->input('product_tag', $import->product_tag),
            'primary_key' => $request->input('primary_key', $import->primary_key),
            'multiple_feed' => $request->boolean('multiple_feed', $import->multiple_feed),
            'global_language' => $request->input('global_language', $import->global_language),
            'out_of_stock_status' => $request->input('out_of_stock_status', $import->out_of_stock_status),
            'tax_class' => $request->input('tax_class', $import->tax_class),
            'length_class' => $request->input('length_class', $import->length_class),
            'weight_class' => $request->input('weight_class', $import->weight_class),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'XML import yapılandırması güncellendi',
            'import' => $import
        ]);
    }

    /**
     * WIZARD SYSTEM - Yeni XML Import Akışı
     */

    /**
     * Step 1: Start wizard and upload XML
     */
    public function startWizard(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        // Create new session
        $session = DB::table('xml_import_sessions')->insertGetId([
            'vendor_id' => $vendor->id,
            'status' => 'parsing',
            'current_step' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return view('vendor.xml-import.wizard.step1-upload', compact('session'));
    }

    /**
     * Upload and parse XML
     */
    public function uploadXmlWizard(Request $request)
    {
        $vendor = Auth::user()->vendor;
        $service = app(\App\Services\VendorXmlImportService::class);
        $uploadMethod = $request->input('upload_method', 'file');

        try {
            if ($uploadMethod === 'url') {
                // URL/IP'den XML indir
                $validator = Validator::make($request->all(), [
                    'xml_url' => ['required', 'max:500', function ($attribute, $value, $fail) {
                        // URL veya IP adresi kontrolü
                        if (!filter_var($value, FILTER_VALIDATE_URL) && !filter_var($value, FILTER_VALIDATE_IP)) {
                            // IP adresi ile başlayan URL kontrolü (http://192.168.1.1/...)
                            if (!preg_match('/^https?:\/\/(\d{1,3}\.){3}\d{1,3}/', $value)) {
                                $fail('Geçerli bir URL veya IP adresi girin. Örnek: http://192.168.1.100/products.xml');
                            }
                        }
                    }],
                    'session_id' => 'required|integer',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first()
                    ], 422);
                }

                $xmlUrl = $request->input('xml_url');
                
                // URL'de http:// veya https:// yoksa ekle
                if (!preg_match('/^https?:\/\//', $xmlUrl)) {
                    $xmlUrl = 'http://' . $xmlUrl;
                }
                $username = $request->input('username');
                $password = $request->input('password');

                // URL'den XML dosyasını indir
                $ch = curl_init($xmlUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 60); // 60 saniye timeout
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                
                // HTTP Basic Auth
                if ($username && $password) {
                    curl_setopt($ch, CURLOPT_USERPWD, $username . ':' . $password);
                }

                $xmlContent = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $error = curl_error($ch);
                curl_close($ch);

                if ($error) {
                    return response()->json([
                        'success' => false,
                        'message' => 'URL\'den indirme hatası: ' . $error
                    ], 500);
                }

                if ($httpCode !== 200) {
                    return response()->json([
                        'success' => false,
                        'message' => 'HTTP Hatası: ' . $httpCode . ' - URL\'den dosya indirilemedi'
                    ], 500);
                }

                if (empty($xmlContent)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'XML dosyası boş veya erişilemiyor'
                    ], 500);
                }

                // İndirilen XML'i geçici dosyaya kaydet
                $fileName = 'xml_imports/' . $vendor->id . '/url_' . time() . '_' . md5($xmlUrl) . '.xml';
                \Storage::put($fileName, $xmlContent);
                $filePath = $fileName;
                
            } else {
                // Dosya yükleme (mevcut kod)
                $validator = Validator::make($request->all(), [
                    'xml_file' => 'required|file|mimes:xml|max:102400', // 100 MB
                    'session_id' => 'required|integer',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first()
                    ], 422);
                }

                $file = $request->file('xml_file');
                $filePath = $file->store('xml_imports/' . $vendor->id);
            }
            
            // Parse XML RAW (without field mappings)
            $xmlData = $service->parseXmlRaw(storage_path('app/' . $filePath));

            // Only store essential data (not all products!)
            $essentialData = [
                'available_fields' => $xmlData['available_fields'],
                'sample_products' => $xmlData['sample_products'],
                'total_products' => $xmlData['total_products'],
            ];

            // Update session
            DB::table('xml_import_sessions')
                ->where('id', $request->session_id)
                ->where('vendor_id', $vendor->id)
                ->update([
                    'xml_file_path' => $filePath,
                    'total_products' => $xmlData['total_products'],
                    'parsed_data' => json_encode($essentialData), // Only store essential data!
                    'current_step' => 2,
                    'status' => 'field_mapping',
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'XML başarıyla parse edildi',
                'data' => [
                    'total_products' => $xmlData['total_products'],
                    'available_fields' => $xmlData['available_fields'],
                ],
                'redirect' => route('vendor.xml-import.wizard.define-fields', $request->session_id)
            ]);

        } catch (\Exception $e) {
            Log::error('XML parse error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'XML parse hatası: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Step 2: Define XML fields (which field is category, name, price, etc.)
     */
    public function defineFieldsWizard($sessionId)
    {
        $vendor = Auth::user()->vendor;

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return redirect()->route('vendor.xml-import.wizard.start')
                ->with('error', 'Session bulunamadı');
        }

        $xmlData = json_decode($session->parsed_data, true);
        $availableFields = $xmlData['available_fields'] ?? [];
        $sampleProducts = $xmlData['sample_products'] ?? [];

        // Load saved field mappings template for this vendor
        $savedMappings = DB::table('xml_field_mappings')
            ->where('vendor_id', $vendor->id)
            ->get()
            ->pluck('system_field_name', 'xml_field_name')
            ->toArray();
        
        // If we have saved mappings, auto-apply them to available fields
        $previousMappings = [];
        if (!empty($savedMappings)) {
            foreach ($availableFields as $xmlField) {
                if (isset($savedMappings[$xmlField])) {
                    $previousMappings[$xmlField] = $savedMappings[$xmlField];
                }
            }
        }
        
        Log::info("Loaded saved field mappings for vendor {$vendor->id}: " . count($previousMappings) . " mappings found");

        return view('vendor.xml-import.wizard.step2-define-fields', compact(
            'session',
            'sessionId',
            'availableFields',
            'sampleProducts',
            'previousMappings'
        ));
    }

    /**
     * Save field definitions
     */
    public function saveFieldDefinitionsWizard(Request $request, $sessionId)
    {
        $vendor = Auth::user()->vendor;
        $service = app(\App\Services\VendorXmlImportService::class);

        $fieldMappings = $request->input('field_mappings', []);
        
        Log::info('Field mappings received: ' . json_encode($fieldMappings));
        
        // Validate field mappings
        if (empty($fieldMappings)) {
            return response()->json([
                'success' => false,
                'message' => 'Alan tanımlamaları boş! Lütfen en az Ürün ID, Ürün Adı ve Kategori alanlarını seçin.'
            ], 422);
        }

        // Get session
        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Session bulunamadı'], 404);
        }

        // Re-parse XML with field mappings
        $xmlData = $service->parseXml(storage_path('app/' . $session->xml_file_path), $fieldMappings);

        Log::info('XML parsed with categories: ' . json_encode($xmlData['categories'] ?? []));

        // Only store essential data (categories and samples)
        $essentialData = [
            'categories' => $xmlData['categories'] ?? [],
            'sample_products' => $xmlData['products'] ?? [], // Already limited to 3
            'total_products' => $xmlData['total_products'] ?? 0, // Use from xmlData
            'total_categories' => $xmlData['total_categories'] ?? 0,
        ];

        // Save field mappings as template for future imports
        DB::transaction(function () use ($vendor, $fieldMappings) {
            // Delete old mappings
            DB::table('xml_field_mappings')
                ->where('vendor_id', $vendor->id)
                ->delete();
            
            // Save new mappings
            foreach ($fieldMappings as $xmlField => $systemField) {
                DB::table('xml_field_mappings')->insert([
                    'vendor_id' => $vendor->id,
                    'xml_field_name' => $xmlField,
                    'system_field_name' => $systemField,
                    'is_required' => in_array($systemField, ['xml_product_id', 'name', 'category']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            Log::info("Field mappings saved as template for vendor {$vendor->id}");
        });

        // Update session
        DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->update([
                'field_mappings' => json_encode($fieldMappings),
                'parsed_data' => json_encode($essentialData), // Only store essential data!
                'total_categories' => $xmlData['total_categories'] ?? 0,
                'current_step' => 3,
                'status' => 'category_mapping',
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Alan tanımlamaları kaydedildi ve template olarak saklandı',
            'redirect' => route('vendor.xml-import.wizard.category-mapping', $sessionId)
        ]);
    }

    /**
     * Step 2: Category mapping page
     */
    public function categoryMappingWizard($sessionId)
    {
        $vendor = Auth::user()->vendor;
        $service = app(\App\Services\VendorXmlImportService::class);

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return redirect()->route('vendor.xml-import.wizard.start')
                ->with('error', 'Session bulunamadı');
        }

        // CHECK: Field mappings must be defined before category mapping!
        $fieldMappings = json_decode($session->field_mappings ?? '[]', true);
        if (empty($fieldMappings)) {
            return redirect()->route('vendor.xml-import.wizard.define-fields', $sessionId)
                ->with('error', '⚠️ Önce Adım 2: Alan Tanımlama adımını tamamlamalısınız!');
        }

        $xmlData = json_decode($session->parsed_data, true);
        $xmlCategories = $xmlData['categories'] ?? [];

        // Get system categories
        $systemCategories = \App\Models\Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Get existing mappings
        $mappings = $service->getCategoryMappings($vendor->id);

        return view('vendor.xml-import.wizard.step2-category-mapping', compact(
            'session',
            'sessionId',
            'xmlCategories',
            'systemCategories',
            'mappings'
        ));
    }

    /**
     * Auto-match categories
     */
    public function autoMatchCategoriesWizard(Request $request, $sessionId)
    {
        $vendor = Auth::user()->vendor;
        $service = app(\App\Services\VendorXmlImportService::class);

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Session bulunamadı'], 404);
        }

        $xmlData = json_decode($session->parsed_data, true);
        $xmlCategories = $xmlData['categories'] ?? [];

        // Auto-match
        $threshold = $request->input('threshold', 80);
        $mappings = $service->autoMatchAllCategories($xmlCategories, $vendor->id, $threshold);

        return response()->json([
            'success' => true,
            'message' => 'Otomatik eşleştirme tamamlandı',
            'mappings' => $mappings
        ]);
    }

    /**
     * Delete a specific category mapping
     */
    public function deleteCategoryMapping(Request $request, $sessionId)
    {
        $vendor = Auth::user()->vendor;

        $validator = Validator::make($request->all(), [
            'xml_category' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        DB::table('xml_category_mappings')
            ->where('provider', 'vendor_' . $vendor->id)
            ->where('external_category_name', $request->xml_category)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Eşleştirme kaldırıldı'
        ]);
    }

    /**
     * Clear all category mappings for this vendor
     */
    public function clearAllCategoryMappings($sessionId)
    {
        $vendor = Auth::user()->vendor;

        DB::table('xml_category_mappings')
            ->where('provider', 'vendor_' . $vendor->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tüm eşleştirmeler temizlendi'
        ]);
    }

    /**
     * Save category mapping
     */
    public function saveCategoryMappingWizard(Request $request, $sessionId)
    {
        $vendor = Auth::user()->vendor;
        $service = app(\App\Services\VendorXmlImportService::class);

        $validator = Validator::make($request->all(), [
            'xml_category' => 'required|string',
            'category_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $service->saveCategoryMapping($request->xml_category, $request->category_id, $vendor->id);

        return response()->json([
            'success' => true,
            'message' => 'Eşleştirme kaydedildi'
        ]);
    }

    /**
     * Continue to next step from category mapping
     */
    public function categoryMappingComplete($sessionId)
    {
        $vendor = Auth::user()->vendor;

        // Get all category mappings for this vendor
        $mappings = DB::table('xml_category_mappings')
            ->where('provider', 'vendor_' . $vendor->id)
            ->where('is_active', true)
            ->get(['external_category_name', 'local_category_id'])
            ->pluck('local_category_id', 'external_category_name')
            ->toArray();

        Log::info('Category mappings saved to session: ' . json_encode($mappings));

        DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->update([
                'category_mappings' => json_encode($mappings),
                'current_step' => 4,
                'status' => 'importing',
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori eşleştirmeleri kaydedildi',
            'redirect' => route('vendor.xml-import.wizard.import-settings', $sessionId)
        ]);
    }

    /**
     * Step 3: Field mapping page
     */
    public function fieldMappingWizard($sessionId)
    {
        $vendor = Auth::user()->vendor;

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return redirect()->route('vendor.xml-import.wizard.start')
                ->with('error', 'Session bulunamadı');
        }

        $xmlData = json_decode($session->parsed_data, true);
        $sampleProducts = array_slice($xmlData['products'] ?? [], 0, 5);

        // Standard system fields
        $systemFields = [
            'xml_product_id' => 'Ürün ID',
            'name' => 'Ürün Adı',
            'description' => 'Açıklama',
            'price' => 'Fiyat',
            'cost_price' => 'Maliyet Fiyatı',
            'currency' => 'Para Birimi',
            'stock' => 'Stok',
            'barcode' => 'Barkod',
            'brand' => 'Marka',
            'category' => 'Kategori',
            'images' => 'Resimler',
        ];

        return view('vendor.xml-import.wizard.step3-field-mapping', compact(
            'session',
            'sessionId',
            'sampleProducts',
            'systemFields'
        ));
    }

    /**
     * Save field mappings
     */
    public function saveFieldMappingsWizard(Request $request, $sessionId)
    {
        $vendor = Auth::user()->vendor;

        $mappings = $request->input('mappings', []);

        // Save to session
        DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->update([
                'field_mappings' => json_encode($mappings),
                'current_step' => 4,
                'status' => 'importing',
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Alan eşleştirmeleri kaydedildi',
            'redirect' => route('vendor.xml-import.wizard.import-settings', $sessionId)
        ]);
    }

    /**
     * Step 4: Import settings page
     */
    public function importSettingsWizard($sessionId)
    {
        $vendor = Auth::user()->vendor;

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return redirect()->route('vendor.xml-import.wizard.start')
                ->with('error', 'Session bulunamadı');
        }

        return view('vendor.xml-import.wizard.step4-import-settings', compact('session', 'sessionId'));
    }

    /**
     * Step 5: Start import
     */
    public function startImportWizard(Request $request, $sessionId)
    {
        $vendor = Auth::user()->vendor;
        $service = app(\App\Services\VendorXmlImportService::class);

        $settings = [
            'update_existing' => $request->boolean('update_existing', true),
            'sync_stock' => $request->boolean('sync_stock', true),
            'sync_price' => $request->boolean('sync_price', true),
            'download_images' => $request->boolean('download_images', true),
            'batch_size' => $request->input('batch_size', 100),
            'default_currency' => $request->input('default_currency', 'TRY'),
        ];

        // Get session
        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return redirect()->route('vendor.xml-import.wizard.start')
                ->with('error', 'Session bulunamadı');
        }

        // VALIDATE: Category mappings must exist!
        $categoryMappings = json_decode($session->category_mappings, true) ?? [];
        if (empty($categoryMappings)) {
            return redirect()->route('vendor.xml-import.wizard.category-mapping', $sessionId)
                ->with('error', '⚠️ Kategori eşleştirmeleri yapılmamış! Lütfen önce XML kategorilerini sistem kategorileriyle eşleştirin.');
        }

        Log::info("Starting import with category mappings:", ['mappings' => $categoryMappings]);

        // Update session status
        DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->update([
                'settings' => json_encode($settings),
                'status' => 'importing',
                'started_at' => now(),
                'updated_at' => now(),
            ]);

        // Start import process in background
        dispatch(function () use ($sessionId, $vendor, $service, $session, $settings) {
            try {
                $fieldMappings = json_decode($session->field_mappings, true) ?? [];
                $categoryMappings = json_decode($session->category_mappings, true) ?? [];
                
                // Parse XML and import products
                $service->importProducts(
                    $sessionId,
                    $vendor->id,
                    storage_path('app/' . $session->xml_file_path),
                    $fieldMappings,
                    $categoryMappings,
                    $settings
                );
            } catch (\Exception $e) {
                Log::error('Import failed: ' . $e->getMessage());
                DB::table('xml_import_sessions')
                    ->where('id', $sessionId)
                    ->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                        'completed_at' => now(),
                    ]);
            }
        })->afterResponse();

        return redirect()->route('vendor.xml-import.wizard.import-progress', $sessionId);
    }

    /**
     * Step 5: Import progress page
     */
    public function importProgressWizard($sessionId)
    {
        $vendor = Auth::user()->vendor;

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return redirect()->route('vendor.xml-import.wizard.start')
                ->with('error', 'Session bulunamadı');
        }

        return view('vendor.xml-import.wizard.step5-import-progress', compact('session', 'sessionId'));
    }

    /**
     * Get import progress (AJAX)
     */
    public function getImportProgressWizard($sessionId)
    {
        $vendor = Auth::user()->vendor;

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return response()->json(['success' => false], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'total_products' => $session->total_products,
                'processed_products' => $session->processed_products,
                'successful_products' => $session->successful_products,
                'skipped_products' => $session->skipped_products ?? 0,
                'failed_products' => $session->failed_products,
                'status' => $session->status,
            ]
        ]);
    }

    /**
     * Step 6: Import results page
     */
    public function importResultsWizard($sessionId)
    {
        $vendor = Auth::user()->vendor;

        $session = DB::table('xml_import_sessions')
            ->where('id', $sessionId)
            ->where('vendor_id', $vendor->id)
            ->first();

        if (!$session) {
            return redirect()->route('vendor.xml-import.wizard.start')
                ->with('error', 'Session bulunamadı');
        }

        return view('vendor.xml-import.wizard.step6-import-results', compact('session', 'sessionId'));
    }

    /**
     * Save auto update settings
     */
    public function saveAutoUpdate(Request $request)
    {
        $vendor = Auth::user()->vendor;
        
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|integer',
            'auto_update_enabled' => 'boolean',
            'auto_update_interval_minutes' => 'required_if:auto_update_enabled,1|integer|min:5|max:10080',
            'auto_update_xml_url' => 'required_if:auto_update_enabled,1|url|max:500',
            'auto_update_username' => 'nullable|string|max:255',
            'auto_update_password' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $sessionId = $request->input('session_id');
            
            // Check if session belongs to vendor
            $session = DB::table('xml_import_sessions')
                ->where('id', $sessionId)
                ->where('vendor_id', $vendor->id)
                ->first();

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session bulunamadı'
                ], 404);
            }

            $autoUpdateEnabled = $request->boolean('auto_update_enabled', false);
            $updateData = [
                'auto_update_enabled' => $autoUpdateEnabled,
                'auto_update_status' => $autoUpdateEnabled ? 'active' : 'paused',
                'updated_at' => now(),
            ];

            if ($autoUpdateEnabled) {
                $intervalMinutes = $request->input('auto_update_interval_minutes', 60);
                $xmlUrl = $request->input('auto_update_xml_url');
                
                // URL'de http:// veya https:// yoksa ekle
                if (!preg_match('/^https?:\/\//', $xmlUrl)) {
                    $xmlUrl = 'http://' . $xmlUrl;
                }

                $updateData['auto_update_interval_minutes'] = $intervalMinutes;
                $updateData['auto_update_xml_url'] = $xmlUrl;
                $updateData['auto_update_next_run_at'] = now()->addMinutes($intervalMinutes);
                
                // Username ve password
                if ($request->has('auto_update_username')) {
                    $updateData['auto_update_username'] = $request->input('auto_update_username');
                }
                
                // Password sadece değiştirilirse güncelle
                if ($request->filled('auto_update_password')) {
                    $updateData['auto_update_password'] = $request->input('auto_update_password');
                }
                
                // İlk kurulumda total_runs sıfırla
                if (!isset($session->auto_update_total_runs)) {
                    $updateData['auto_update_total_runs'] = 0;
                }
            } else {
                // Devre dışı bırakıldığında next_run_at'i temizle
                $updateData['auto_update_next_run_at'] = null;
            }

            DB::table('xml_import_sessions')
                ->where('id', $sessionId)
                ->where('vendor_id', $vendor->id)
                ->update($updateData);

            return response()->json([
                'success' => true,
                'message' => $autoUpdateEnabled 
                    ? 'Otomatik güncelleme aktif edildi. XML dosyası ' . $updateData['auto_update_interval_minutes'] . ' dakikada bir otomatik olarak güncellenecek.' 
                    : 'Otomatik güncelleme devre dışı bırakıldı.'
            ]);

        } catch (\Exception $e) {
            Log::error('Auto update save error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }
}

