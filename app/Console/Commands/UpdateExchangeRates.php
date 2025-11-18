<?php

namespace App\Console\Commands;

use App\Services\TcmbExchangeRateService;
use Illuminate\Console\Command;

class UpdateExchangeRates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exchange-rates:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'TCMB\'den döviz kurlarını günceller';

    /**
     * Execute the console command.
     */
    public function handle(TcmbExchangeRateService $service): int
    {
        $this->info('TCMB döviz kurları güncelleniyor...');
        
        try {
            $results = $service->updateExchangeRates();
            
            $this->line('');
            $this->info('Güncelleme Sonuçları:');
            $this->line('─────────────────────────────────');
            
            foreach ($results as $currency => $result) {
                if ($result['success']) {
                    $this->line(sprintf(
                        '<info>✓</info> %s: Alış: %s TRY | Satış: %s TRY',
                        $currency,
                        number_format($result['rate']['buying_rate'], 4),
                        number_format($result['rate']['selling_rate'], 4)
                    ));
                } else {
                    $this->line(sprintf(
                        '<error>✗</error> %s: %s',
                        $currency,
                        $result['error']
                    ));
                }
            }
            
            $this->line('─────────────────────────────────');
            $this->info('Son Güncelleme: ' . $service->getLastUpdateTime());
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('Hata: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

