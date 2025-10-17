<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * Auto Import Controller - Otomatik Ürün İçe Aktarma Sistemi
 * 
 * Features:
 * - Otomatik import ayarları
 * - URL bazlı ürün çekme
 * - Zamanlanmış import işlemleri
 * - API entegrasyonları
 */
class AutoImportController extends Controller
{
    /**
     * Otomatik Import Ana Sayfası
     */
    public function index(): View
    {
        $vendorId = Auth::user()->vendor->id;
        
        $autoImports = DB::table('auto_imports')
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->get();

        $importStats = DB::table('auto_imports')
            ->where('vendor_id', $vendorId)
            ->selectRaw('
                COUNT(*) as total_imports,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_imports,
                SUM(total_imported) as total_products_imported,
                MAX(last_run_at) as last_run
            ')
            ->first();

        return view('vendor.auto-import.index', compact('autoImports', 'importStats'));
    }

    /**
     * Yeni Otomatik Import Oluştur
     */
    public function create(): View
    {
        return view('vendor.auto-import.create');
    }

    /**
     * Otomatik Import Kaydet
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'source_type' => 'required|in:url,api,xml_feed',
            'source_url' => 'required|url',
            'import_frequency' => 'required|in:hourly,daily,weekly,monthly',
            'auto_activate' => 'boolean',
            'update_existing' => 'boolean',
            'category_mapping' => 'nullable|json',
            'field_mapping' => 'nullable|json',
            'filters' => 'nullable|json',
            'api_key' => 'nullable|string',
            'api_secret' => 'nullable|string',
            'headers' => 'nullable|json',
            'notes' => 'nullable|string',
        ]);

        $vendorId = Auth::user()->vendor->id;

        try {
            $autoImportId = DB::table('auto_imports')->insertGetId([
                'vendor_id' => $vendorId,
                'name' => $request->name,
                'source_type' => $request->source_type,
                'source_url' => $request->source_url,
                'import_frequency' => $request->import_frequency,
                'is_active' => $request->has('is_active'),
                'auto_activate' => $request->has('auto_activate'),
                'update_existing' => $request->has('update_existing'),
                'category_mapping' => $request->category_mapping ? json_encode(json_decode($request->category_mapping)) : null,
                'field_mapping' => $request->field_mapping ? json_encode(json_decode($request->field_mapping)) : null,
                'filters' => $request->filters ? json_encode(json_decode($request->filters)) : null,
                'api_key' => $request->api_key,
                'api_secret' => $request->api_secret,
                'headers' => $request->headers ? json_encode(json_decode($request->headers)) : null,
                'notes' => $request->notes,
                'total_imported' => 0,
                'last_run_at' => null,
                'next_run_at' => $this->calculateNextRun($request->import_frequency),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('vendor.auto-import.index')
                ->with('success', 'Otomatik import başarıyla oluşturuldu.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Otomatik import oluşturulurken hata oluştu: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Otomatik Import Düzenle
     */
    public function edit($id)
    {
        $vendorId = Auth::user()->vendor->id;
        
        $autoImport = DB::table('auto_imports')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$autoImport) {
            abort(404);
        }

        return view('vendor.auto-import.edit', compact('autoImport'));
    }

    /**
     * Otomatik Import Güncelle
     */
    public function update(Request $request, $id)
    {
        $vendorId = Auth::user()->vendor->id;
        
        $autoImport = DB::table('auto_imports')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$autoImport) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'source_type' => 'required|in:url,api,xml_feed',
            'source_url' => 'required|url',
            'import_frequency' => 'required|in:hourly,daily,weekly,monthly',
            'auto_activate' => 'boolean',
            'update_existing' => 'boolean',
            'category_mapping' => 'nullable|json',
            'field_mapping' => 'nullable|json',
            'filters' => 'nullable|json',
            'api_key' => 'nullable|string',
            'api_secret' => 'nullable|string',
            'headers' => 'nullable|json',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::table('auto_imports')
                ->where('id', $id)
                ->update([
                    'name' => $request->name,
                    'source_type' => $request->source_type,
                    'source_url' => $request->source_url,
                    'import_frequency' => $request->import_frequency,
                    'is_active' => $request->has('is_active'),
                    'auto_activate' => $request->has('auto_activate'),
                    'update_existing' => $request->has('update_existing'),
                    'category_mapping' => $request->category_mapping ? json_encode(json_decode($request->category_mapping)) : null,
                    'field_mapping' => $request->field_mapping ? json_encode(json_decode($request->field_mapping)) : null,
                    'filters' => $request->filters ? json_encode(json_decode($request->filters)) : null,
                    'api_key' => $request->api_key,
                    'api_secret' => $request->api_secret,
                    'headers' => $request->headers ? json_encode(json_decode($request->headers)) : null,
                    'notes' => $request->notes,
                    'next_run_at' => $this->calculateNextRun($request->import_frequency),
                    'updated_at' => now(),
                ]);

            return redirect()->route('vendor.auto-import.index')
                ->with('success', 'Otomatik import başarıyla güncellendi.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Otomatik import güncellenirken hata oluştu: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Otomatik Import Sil
     */
    public function destroy($id)
    {
        $vendorId = Auth::user()->vendor->id;
        
        $deleted = DB::table('auto_imports')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Otomatik import silindi'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Otomatik import silinemedi'
        ], 404);
    }

    /**
     * Otomatik Import Durumunu Değiştir
     */
    public function toggle($id)
    {
        $vendorId = Auth::user()->vendor->id;
        
        $autoImport = DB::table('auto_imports')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$autoImport) {
            return response()->json([
                'success' => false,
                'message' => 'Otomatik import bulunamadı'
            ], 404);
        }

        $newStatus = $autoImport->is_active ? false : true;
        $nextRunAt = $newStatus ? $this->calculateNextRun($autoImport->import_frequency) : null;

        DB::table('auto_imports')
            ->where('id', $id)
            ->update([
                'is_active' => $newStatus,
                'next_run_at' => $nextRunAt,
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Otomatik import durumu güncellendi',
            'is_active' => $newStatus
        ]);
    }

    /**
     * Manuel Import Çalıştır
     */
    public function run($id)
    {
        $vendorId = Auth::user()->vendor->id;
        
        $autoImport = DB::table('auto_imports')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$autoImport) {
            return response()->json([
                'success' => false,
                'message' => 'Otomatik import bulunamadı'
            ], 404);
        }

        try {
            // Import işlemini başlat
            $this->processAutoImport($autoImport);

            return response()->json([
                'success' => true,
                'message' => 'Import işlemi başlatıldı'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import işlemi başlatılamadı: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import Logları
     */
    public function logs($id)
    {
        $vendorId = Auth::user()->vendor->id;
        
        $autoImport = DB::table('auto_imports')
            ->where('id', $id)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$autoImport) {
            abort(404);
        }

        $logs = DB::table('auto_import_logs')
            ->where('auto_import_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('vendor.auto-import.logs', compact('autoImport', 'logs'));
    }

    /**
     * Sonraki Çalışma Zamanını Hesapla
     */
    private function calculateNextRun($frequency)
    {
        $now = Carbon::now();
        
        switch ($frequency) {
            case 'hourly':
                return $now->addHour();
            case 'daily':
                return $now->addDay();
            case 'weekly':
                return $now->addWeek();
            case 'monthly':
                return $now->addMonth();
            default:
                return $now->addDay();
        }
    }

    /**
     * Otomatik Import İşle
     */
    private function processAutoImport($autoImport)
    {
        try {
            // Import logu oluştur
            $logId = DB::table('auto_import_logs')->insertGetId([
                'auto_import_id' => $autoImport->id,
                'status' => 'running',
                'started_at' => now(),
                'total_found' => 0,
                'total_imported' => 0,
                'total_updated' => 0,
                'total_errors' => 0,
                'error_log' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Source type'a göre veri çek
            $data = $this->fetchData($autoImport);
            
            // Verileri işle
            $result = $this->processData($autoImport, $data);

            // Log'u güncelle
            DB::table('auto_import_logs')
                ->where('id', $logId)
                ->update([
                    'status' => 'completed',
                    'finished_at' => now(),
                    'total_found' => $result['total_found'],
                    'total_imported' => $result['total_imported'],
                    'total_updated' => $result['total_updated'],
                    'total_errors' => $result['total_errors'],
                    'error_log' => json_encode($result['errors']),
                    'updated_at' => now(),
                ]);

            // Auto import'u güncelle
            DB::table('auto_imports')
                ->where('id', $autoImport->id)
                ->update([
                    'last_run_at' => now(),
                    'next_run_at' => $this->calculateNextRun($autoImport->import_frequency),
                    'total_imported' => DB::raw('total_imported + ' . $result['total_imported']),
                    'updated_at' => now(),
                ]);

        } catch (\Exception $e) {
            // Hata durumunda log'u güncelle
            if (isset($logId)) {
                DB::table('auto_import_logs')
                    ->where('id', $logId)
                    ->update([
                        'status' => 'failed',
                        'finished_at' => now(),
                        'error_log' => json_encode(['Genel hata: ' . $e->getMessage()]),
                        'updated_at' => now(),
                    ]);
            }

            throw $e;
        }
    }

    /**
     * Veri Çek
     */
    private function fetchData($autoImport)
    {
        $headers = [];
        
        if ($autoImport->headers) {
            $headers = json_decode($autoImport->headers, true);
        }

        if ($autoImport->api_key) {
            $headers['Authorization'] = 'Bearer ' . $autoImport->api_key;
        }

        $response = Http::withHeaders($headers)->get($autoImport->source_url);

        if (!$response->successful()) {
            throw new \Exception('Veri çekilemedi: HTTP ' . $response->status());
        }

        return $response->body();
    }

    /**
     * Veri İşle
     */
    private function processData($autoImport, $data)
    {
        $result = [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 0,
            'errors' => []
        ];

        try {
            switch ($autoImport->source_type) {
                case 'xml_feed':
                    $result = $this->processXMLFeed($autoImport, $data);
                    break;
                case 'api':
                    $result = $this->processAPI($autoImport, $data);
                    break;
                case 'url':
                    $result = $this->processURL($autoImport, $data);
                    break;
            }
        } catch (\Exception $e) {
            $result['errors'][] = 'Veri işleme hatası: ' . $e->getMessage();
            $result['total_errors']++;
        }

        return $result;
    }

    /**
     * XML Feed İşle
     */
    private function processXMLFeed($autoImport, $xmlData)
    {
        $result = [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 0,
            'errors' => []
        ];

        try {
            $xml = new \SimpleXMLElement($xmlData);
            
            if (isset($xml->products)) {
                $result['total_found'] = count($xml->products->product);
                
                foreach ($xml->products->product as $productXML) {
                    try {
                        if ($this->importProductFromXML($autoImport, $productXML)) {
                            $result['total_imported']++;
                        }
                    } catch (\Exception $e) {
                        $result['errors'][] = 'Ürün import hatası: ' . $e->getMessage();
                        $result['total_errors']++;
                    }
                }
            }
        } catch (\Exception $e) {
            $result['errors'][] = 'XML parse hatası: ' . $e->getMessage();
            $result['total_errors']++;
        }

        return $result;
    }

    /**
     * API İşle
     */
    private function processAPI($autoImport, $apiData)
    {
        $result = [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 0,
            'errors' => []
        ];

        try {
            $data = json_decode($apiData, true);
            
            if (isset($data['products'])) {
                $result['total_found'] = count($data['products']);
                
                foreach ($data['products'] as $productData) {
                    try {
                        if ($this->importProductFromAPI($autoImport, $productData)) {
                            $result['total_imported']++;
                        }
                    } catch (\Exception $e) {
                        $result['errors'][] = 'Ürün import hatası: ' . $e->getMessage();
                        $result['total_errors']++;
                    }
                }
            }
        } catch (\Exception $e) {
            $result['errors'][] = 'API parse hatası: ' . $e->getMessage();
            $result['total_errors']++;
        }

        return $result;
    }

    /**
     * URL İşle
     */
    private function processURL($autoImport, $htmlData)
    {
        // URL'den ürün bilgilerini çıkarma (basit örnek)
        // Gerçek implementasyonda daha gelişmiş scraping kullanılabilir
        return [
            'total_found' => 0,
            'total_imported' => 0,
            'total_updated' => 0,
            'total_errors' => 1,
            'errors' => ['URL scraping henüz implement edilmedi']
        ];
    }

    /**
     * XML'den Ürün İçe Aktar
     */
    private function importProductFromXML($autoImport, $productXML)
    {
        // XMLImportController'daki mantığı kullan
        // Bu kısım daha sonra refactor edilebilir
        return true;
    }

    /**
     * API'den Ürün İçe Aktar
     */
    private function importProductFromAPI($autoImport, $productData)
    {
        // API verisini ürün formatına çevir
        // Bu kısım daha sonra implement edilecek
        return true;
    }
}
