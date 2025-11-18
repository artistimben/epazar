<?php

namespace App\Services;

use App\Models\CurrencyExchangeRate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class TcmbExchangeRateService
{
    /**
     * TCMB API Endpoint
     */
    const TCMB_XML_URL = 'https://www.tcmb.gov.tr/kurlar/today.xml';

    /**
     * Supported currencies
     */
    const SUPPORTED_CURRENCIES = ['USD', 'EUR'];

    /**
     * Fetch and update exchange rates from TCMB
     */
    public function updateExchangeRates(): array
    {
        try {
            $xml = $this->fetchTcmbData();
            
            if (!$xml) {
                throw new Exception('TCMB verisi alınamadı');
            }

            $results = [];
            
            foreach (self::SUPPORTED_CURRENCIES as $currencyCode) {
                try {
                    $rate = $this->parseRate($xml, $currencyCode);
                    
                    if ($rate) {
                        $this->updateCurrencyRate($currencyCode, $rate);
                        $results[$currencyCode] = [
                            'success' => true,
                            'rate' => $rate,
                        ];
                        
                        Log::info("TCMB Kur Güncellendi: {$currencyCode} = {$rate['selling_rate']} TRY");
                    }
                } catch (Exception $e) {
                    $results[$currencyCode] = [
                        'success' => false,
                        'error' => $e->getMessage(),
                    ];
                    
                    Log::error("TCMB Kur Güncellenemedi ({$currencyCode}): " . $e->getMessage());
                }
            }

            // Cache'i temizle
            Cache::forget('exchange_rates');
            
            return $results;
            
        } catch (Exception $e) {
            Log::error('TCMB Kur Güncelleme Hatası: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Fetch XML data from TCMB
     */
    protected function fetchTcmbData(): ?\SimpleXMLElement
    {
        try {
            $response = Http::timeout(10)->get(self::TCMB_XML_URL);
            
            if ($response->successful()) {
                $xml = simplexml_load_string($response->body());
                return $xml;
            }
            
            // Eğer today.xml başarısız olursa, tarihe özel URL dene
            $date = now()->format('Ym') . '/' . now()->format('dmY');
            $alternativeUrl = "https://www.tcmb.gov.tr/kurlar/{$date}.xml";
            
            $response = Http::timeout(10)->get($alternativeUrl);
            
            if ($response->successful()) {
                return simplexml_load_string($response->body());
            }
            
            return null;
            
        } catch (Exception $e) {
            Log::error('TCMB XML Fetch Hatası: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Parse rate from XML
     */
    protected function parseRate(\SimpleXMLElement $xml, string $currencyCode): ?array
    {
        foreach ($xml->Currency as $currency) {
            $code = (string) $currency['CurrencyCode'];
            
            if ($code === $currencyCode) {
                $unit = (float) $currency->Unit;
                $forexBuying = (float) $currency->ForexBuying;
                $forexSelling = (float) $currency->ForexSelling;
                
                // Unit değerine göre normalize et (örn: 100 JPY için)
                $buyingRate = $unit > 1 ? $forexBuying / $unit : $forexBuying;
                $sellingRate = $unit > 1 ? $forexSelling / $unit : $forexSelling;
                
                return [
                    'buying_rate' => $buyingRate,
                    'selling_rate' => $sellingRate,
                    'rate_to_try' => $sellingRate, // Satış kuru kullanılır
                ];
            }
        }
        
        return null;
    }

    /**
     * Update currency rate in database
     */
    protected function updateCurrencyRate(string $currencyCode, array $rate): void
    {
        CurrencyExchangeRate::where('currency_code', $currencyCode)
            ->update([
                'buying_rate' => $rate['buying_rate'],
                'selling_rate' => $rate['selling_rate'],
                'rate_to_try' => $rate['rate_to_try'],
                'last_updated_at' => now(),
                'updated_at' => now(),
            ]);
    }

    /**
     * Get cached exchange rates
     */
    public function getCachedRates(): array
    {
        return Cache::remember('exchange_rates', 3600, function () {
            return CurrencyExchangeRate::where('is_active', true)
                ->pluck('rate_to_try', 'currency_code')
                ->toArray();
        });
    }

    /**
     * Get last update time
     */
    public function getLastUpdateTime(): ?string
    {
        $latestUpdate = CurrencyExchangeRate::whereNotNull('last_updated_at')
            ->orderBy('last_updated_at', 'desc')
            ->first();
            
        return $latestUpdate ? $latestUpdate->last_updated_at->format('d.m.Y H:i') : null;
    }

    /**
     * Convert amount between currencies
     */
    public function convert(float $amount, string $from, string $to): float
    {
        if ($from === $to) {
            return $amount;
        }

        $rates = $this->getCachedRates();

        // Önce TRY'ye çevir
        $fromRate = $rates[$from] ?? 1;
        $amountInTRY = $from === 'TRY' ? $amount : $amount * $fromRate;

        // Sonra hedef para birimine çevir
        $toRate = $rates[$to] ?? 1;
        return $to === 'TRY' ? $amountInTRY : $amountInTRY / $toRate;
    }
}

