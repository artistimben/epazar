<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AdvancedXmlImport;
use App\Services\AdvancedXmlImportService;

class AdvancedXmlImportCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'xml:import-advanced 
                            {import_id : Import ID}
                            {--test : Test mode - only analyze XML}
                            {--force : Force import even if already running}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run advanced XML import by ID';

    protected AdvancedXmlImportService $importService;

    /**
     * Create a new command instance.
     */
    public function __construct(AdvancedXmlImportService $importService)
    {
        parent::__construct();
        $this->importService = $importService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $importId = $this->argument('import_id');
        $testMode = $this->option('test');
        $force = $this->option('force');

        try {
            $import = AdvancedXmlImport::findOrFail($importId);
            
            $this->info("XML Import başlatılıyor: {$import->name}");
            $this->info("XML URL: {$import->xml_url}");
            
            if ($testMode) {
                $this->info("Test modu aktif...");
                $result = $this->importService->testImport($import, []);
                
                if ($result['success']) {
                    $this->info("Test başarılı!");
                    $this->info("Toplam ürün: " . $result['xml_info']['total_products']);
                    $this->info("XML boyutu: " . $result['xml_info']['xml_size_mb'] . " MB");
                    $this->info("Test edilen ürün sayısı: " . $result['test_count']);
                    
                    $this->table(
                        ['Index', 'Ürün Adı', 'Fiyat', 'Stok', 'Durum'],
                        collect($result['results'])->map(function ($item) {
                            return [
                                $item['index'],
                                $item['parsed_data']['name'] ?? '-',
                                $item['parsed_data']['price'] ?? '-',
                                $item['parsed_data']['quantity'] ?? '-',
                                $item['validation'] ? 'Geçerli' : 'Geçersiz'
                            ];
                        })
                    );
                } else {
                    $this->error("Test başarısız: " . $result['message']);
                    return 1;
                }
            } else {
                // Normal import
                $log = $this->importService->startImport($import, ['cron' => true]);
                
                $this->info("Import başlatıldı. Log ID: {$log->id}");
                $this->info("İlerlemeyi takip etmek için admin panelini kontrol edin.");
            }

            return 0;

        } catch (\Exception $e) {
            $this->error("Hata: " . $e->getMessage());
            return 1;
        }
    }
}
