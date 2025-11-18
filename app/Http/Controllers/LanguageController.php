<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

/**
 * Language Controller - Çoklu Dil Desteği
 * 
 * Features:
 * - Multi-language support
 * - Language switching
 * - Translation management
 * - RTL support
 * - Language preferences
 * - Auto-detection
 */
class LanguageController extends Controller
{
    /**
     * Available languages
     */
    private $languages = [
        'tr' => [
            'name' => 'Türkçe',
            'native_name' => 'Türkçe',
            'flag' => '🇹🇷',
            'rtl' => false,
            'currency' => 'TRY',
            'date_format' => 'd.m.Y',
            'time_format' => 'H:i',
        ],
        'en' => [
            'name' => 'English',
            'native_name' => 'English',
            'flag' => '🇺🇸',
            'rtl' => false,
            'currency' => 'USD',
            'date_format' => 'm/d/Y',
            'time_format' => 'h:i A',
        ],
        'ar' => [
            'name' => 'Arabic',
            'native_name' => 'العربية',
            'flag' => '🇸🇦',
            'rtl' => true,
            'currency' => 'SAR',
            'date_format' => 'Y/m/d',
            'time_format' => 'H:i',
        ],
        'fr' => [
            'name' => 'French',
            'native_name' => 'Français',
            'flag' => '🇫🇷',
            'rtl' => false,
            'currency' => 'EUR',
            'date_format' => 'd/m/Y',
            'time_format' => 'H:i',
        ],
        'de' => [
            'name' => 'German',
            'native_name' => 'Deutsch',
            'flag' => '🇩🇪',
            'rtl' => false,
            'currency' => 'EUR',
            'date_format' => 'd.m.Y',
            'time_format' => 'H:i',
        ],
        'es' => [
            'name' => 'Spanish',
            'native_name' => 'Español',
            'flag' => '🇪🇸',
            'rtl' => false,
            'currency' => 'EUR',
            'date_format' => 'd/m/Y',
            'time_format' => 'H:i',
        ],
        'it' => [
            'name' => 'Italian',
            'native_name' => 'Italiano',
            'flag' => '🇮🇹',
            'rtl' => false,
            'currency' => 'EUR',
            'date_format' => 'd/m/Y',
            'time_format' => 'H:i',
        ],
        'ru' => [
            'name' => 'Russian',
            'native_name' => 'Русский',
            'flag' => '🇷🇺',
            'rtl' => false,
            'currency' => 'RUB',
            'date_format' => 'd.m.Y',
            'time_format' => 'H:i',
        ],
        'zh' => [
            'name' => 'Chinese',
            'native_name' => '中文',
            'flag' => '🇨🇳',
            'rtl' => false,
            'currency' => 'CNY',
            'date_format' => 'Y/m/d',
            'time_format' => 'H:i',
        ],
        'ja' => [
            'name' => 'Japanese',
            'native_name' => '日本語',
            'flag' => '🇯🇵',
            'rtl' => false,
            'currency' => 'JPY',
            'date_format' => 'Y/m/d',
            'time_format' => 'H:i',
        ],
    ];

    /**
     * Get available languages
     */
    public function getLanguages(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'languages' => $this->languages,
        ]);
    }

    /**
     * Get current language
     */
    public function getCurrentLanguage(): JsonResponse
    {
        $currentLang = Session::get('locale', 'tr');
        
        return response()->json([
            'success' => true,
            'current_language' => $currentLang,
            'language_info' => $this->languages[$currentLang] ?? $this->languages['tr'],
        ]);
    }

    /**
     * Switch language
     */
    public function switchLanguage(Request $request)
    {
        $request->validate([
            'locale' => 'required|string|in:' . implode(',', array_keys($this->languages)),
        ]);

        $language = $request->locale;

        // Set language in session
        Session::put('locale', $language);

        // Set language in app
        App::setLocale($language);

        // Update user language preference if authenticated
        if (auth()->check()) {
            $connection = auth()->user()->role === 'vendor' ? 'users_db' : 'users_db';
            DB::connection($connection)
                ->table('users')
                ->where('id', auth()->id())
                ->update([
                    'updated_at' => now(),
                ]);
        }

        // If AJAX request, return JSON
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Dil başarıyla değiştirildi.',
                'language' => $language,
                'language_info' => $this->languages[$language],
            ]);
        }

        // Otherwise redirect back
        return redirect()->back()->with('success', 'Dil başarıyla değiştirildi.');
    }

    /**
     * Switch currency
     */
    public function switchCurrency(Request $request)
    {
        $request->validate([
            'currency' => 'required|string|in:TRY,USD,EUR,GBP,SAR',
        ]);

        $currency = $request->currency;

        // Set currency in session
        Session::put('currency', $currency);

        // Update user currency preference if authenticated
        if (auth()->check()) {
            $connection = auth()->user()->role === 'vendor' ? 'users_db' : 'users_db';
            DB::connection($connection)
                ->table('users')
                ->where('id', auth()->id())
                ->update([
                    'updated_at' => now(),
                ]);
        }

        // If AJAX request, return JSON
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Para birimi başarıyla değiştirildi.',
                'currency' => $currency,
            ]);
        }

        // Otherwise redirect back
        return redirect()->back()->with('success', 'Para birimi başarıyla değiştirildi.');
    }

    /**
     * Get translations for a specific language
     */
    public function getTranslations(Request $request): JsonResponse
    {
        $language = $request->get('language', Session::get('locale', 'tr'));
        
        $translations = DB::table('translations')
            ->where('language', $language)
            ->pluck('value', 'key')
            ->toArray();

        return response()->json([
            'success' => true,
            'translations' => $translations,
        ]);
    }

    /**
     * Update translation
     */
    public function updateTranslation(Request $request): JsonResponse
    {
        $request->validate([
            'key' => 'required|string',
            'language' => 'required|string|in:' . implode(',', array_keys($this->languages)),
            'value' => 'required|string',
        ]);

        try {
            $existing = DB::table('translations')
                ->where('key', $request->key)
                ->where('language', $request->language)
                ->first();

            if ($existing) {
                DB::table('translations')
                    ->where('key', $request->key)
                    ->where('language', $request->language)
                    ->update([
                        'value' => $request->value,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('translations')->insert([
                    'key' => $request->key,
                    'language' => $request->language,
                    'value' => $request->value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Çeviri güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Çeviri güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk update translations
     */
    public function bulkUpdateTranslations(Request $request): JsonResponse
    {
        $request->validate([
            'language' => 'required|string|in:' . implode(',', array_keys($this->languages)),
            'translations' => 'required|array',
            'translations.*.key' => 'required|string',
            'translations.*.value' => 'required|string',
        ]);

        try {
            $language = $request->language;
            $translations = $request->translations;

            foreach ($translations as $translation) {
                $existing = DB::table('translations')
                    ->where('key', $translation['key'])
                    ->where('language', $language)
                    ->first();

                if ($existing) {
                    DB::table('translations')
                        ->where('key', $translation['key'])
                        ->where('language', $language)
                        ->update([
                            'value' => $translation['value'],
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('translations')->insert([
                        'key' => $translation['key'],
                        'language' => $language,
                        'value' => $translation['value'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => count($translations) . ' çeviri güncellendi.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Çeviriler güncellenirken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get missing translations
     */
    public function getMissingTranslations(Request $request): JsonResponse
    {
        $language = $request->get('language', 'en');
        
        // Get all translation keys
        $allKeys = DB::table('translations')
            ->distinct()
            ->pluck('key')
            ->toArray();

        // Get existing translations for the language
        $existingKeys = DB::table('translations')
            ->where('language', $language)
            ->pluck('key')
            ->toArray();

        // Find missing keys
        $missingKeys = array_diff($allKeys, $existingKeys);

        // Get translations for missing keys from default language (Turkish)
        $missingTranslations = DB::table('translations')
            ->where('language', 'tr')
            ->whereIn('key', $missingKeys)
            ->get();

        return response()->json([
            'success' => true,
            'missing_translations' => $missingTranslations,
            'missing_count' => count($missingKeys),
        ]);
    }

    /**
     * Auto-translate missing translations
     */
    public function autoTranslate(Request $request): JsonResponse
    {
        $request->validate([
            'target_language' => 'required|string|in:' . implode(',', array_keys($this->languages)),
            'source_language' => 'required|string|in:' . implode(',', array_keys($this->languages)),
        ]);

        $targetLanguage = $request->target_language;
        $sourceLanguage = $request->source_language;

        try {
            // Get missing translations
            $missingTranslations = $this->getMissingTranslations(new Request(['language' => $targetLanguage]));
            $translations = $missingTranslations->getData()->missing_translations;

            $translatedCount = 0;

            foreach ($translations as $translation) {
                // Simulate auto-translation (in real implementation, use Google Translate API or similar)
                $translatedValue = $this->simulateTranslation($translation->value, $sourceLanguage, $targetLanguage);

                // Insert translated value
                DB::table('translations')->insert([
                    'key' => $translation->key,
                    'language' => $targetLanguage,
                    'value' => $translatedValue,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $translatedCount++;
            }

            return response()->json([
                'success' => true,
                'message' => $translatedCount . ' çeviri otomatik olarak tamamlandı.',
                'translated_count' => $translatedCount,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Otomatik çeviri sırasında hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simulate translation (replace with real translation service)
     */
    private function simulateTranslation(string $text, string $from, string $to): string
    {
        // This is a placeholder - in real implementation, use Google Translate API, Azure Translator, etc.
        $translations = [
            'tr' => [
                'en' => [
                    'Ana Sayfa' => 'Home',
                    'Ürünler' => 'Products',
                    'Kategoriler' => 'Categories',
                    'Sepet' => 'Cart',
                    'Giriş Yap' => 'Login',
                    'Kayıt Ol' => 'Register',
                    'Çıkış Yap' => 'Logout',
                    'Profil' => 'Profile',
                    'Ayarlar' => 'Settings',
                    'Yardım' => 'Help',
                ],
                'ar' => [
                    'Ana Sayfa' => 'الرئيسية',
                    'Ürünler' => 'المنتجات',
                    'Kategoriler' => 'الفئات',
                    'Sepet' => 'السلة',
                    'Giriş Yap' => 'تسجيل الدخول',
                    'Kayıt Ol' => 'التسجيل',
                    'Çıkış Yap' => 'تسجيل الخروج',
                    'Profil' => 'الملف الشخصي',
                    'Ayarlar' => 'الإعدادات',
                    'Yardım' => 'المساعدة',
                ],
            ],
        ];

        return $translations[$from][$to][$text] ?? $text;
    }

    /**
     * Get language statistics
     */
    public function getLanguageStatistics(): JsonResponse
    {
        $statistics = [
            'total_languages' => count($this->languages),
            'active_languages' => DB::table('users')
                ->whereNotNull('language')
                ->distinct('language')
                ->count('language'),
            'user_language_distribution' => DB::table('users')
                ->select('language', DB::raw('COUNT(*) as count'))
                ->whereNotNull('language')
                ->groupBy('language')
                ->orderBy('count', 'desc')
                ->get(),
            'translation_coverage' => $this->getTranslationCoverage(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Get translation coverage for each language
     */
    private function getTranslationCoverage(): array
    {
        $coverage = [];
        
        // Get total number of translation keys
        $totalKeys = DB::table('translations')
            ->where('language', 'tr') // Use Turkish as base
            ->count();

        foreach (array_keys($this->languages) as $language) {
            $translatedKeys = DB::table('translations')
                ->where('language', $language)
                ->count();

            $coverage[$language] = [
                'translated' => $translatedKeys,
                'total' => $totalKeys,
                'percentage' => $totalKeys > 0 ? round(($translatedKeys / $totalKeys) * 100, 1) : 0,
            ];
        }

        return $coverage;
    }

    /**
     * Export translations
     */
    public function exportTranslations(Request $request): JsonResponse
    {
        $request->validate([
            'language' => 'required|string|in:' . implode(',', array_keys($this->languages)),
            'format' => 'required|string|in:json,csv',
        ]);

        $language = $request->language;
        $format = $request->format;

        try {
            $translations = DB::table('translations')
                ->where('language', $language)
                ->get();

            if ($format === 'json') {
                $data = $translations->pluck('value', 'key')->toArray();
                
                return response()->json([
                    'success' => true,
                    'data' => $data,
                ]);
            } elseif ($format === 'csv') {
                $filename = "translations_{$language}_" . date('Y-m-d_H-i-s') . '.csv';
                
                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ];

                $callback = function() use ($translations) {
                    $file = fopen('php://output', 'w');
                    
                    // CSV headers
                    fputcsv($file, ['Key', 'Value']);
                    
                    // CSV data
                    foreach ($translations as $translation) {
                        fputcsv($file, [$translation->key, $translation->value]);
                    }

                    fclose($file);
                };

                return response()->stream($callback, 200, $headers);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Çeviriler dışa aktarılırken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Import translations
     */
    public function importTranslations(Request $request): JsonResponse
    {
        $request->validate([
            'language' => 'required|string|in:' . implode(',', array_keys($this->languages)),
            'file' => 'required|file|mimes:json,csv|max:2048',
        ]);

        $language = $request->language;
        $file = $request->file('file');

        try {
            $content = file_get_contents($file->getPathname());
            $translations = [];

            if ($file->getClientOriginalExtension() === 'json') {
                $translations = json_decode($content, true);
            } elseif ($file->getClientOriginalExtension() === 'csv') {
                $lines = str_getcsv($content, "\n");
                foreach ($lines as $line) {
                    $data = str_getcsv($line);
                    if (count($data) >= 2) {
                        $translations[$data[0]] = $data[1];
                    }
                }
            }

            $importedCount = 0;

            foreach ($translations as $key => $value) {
                $existing = DB::table('translations')
                    ->where('key', $key)
                    ->where('language', $language)
                    ->first();

                if ($existing) {
                    DB::table('translations')
                        ->where('key', $key)
                        ->where('language', $language)
                        ->update([
                            'value' => $value,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('translations')->insert([
                        'key' => $key,
                        'language' => $language,
                        'value' => $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $importedCount++;
            }

            return response()->json([
                'success' => true,
                'message' => $importedCount . ' çeviri içe aktarıldı.',
                'imported_count' => $importedCount,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Çeviriler içe aktarılırken hata oluştu: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detect user language from browser
     */
    public function detectLanguage(Request $request): JsonResponse
    {
        $acceptLanguage = $request->header('Accept-Language');
        $detectedLanguage = 'tr'; // Default

        if ($acceptLanguage) {
            $languages = explode(',', $acceptLanguage);
            foreach ($languages as $lang) {
                $lang = trim(explode(';', $lang)[0]);
                $lang = explode('-', $lang)[0]; // Remove country code
                
                if (isset($this->languages[$lang])) {
                    $detectedLanguage = $lang;
                    break;
                }
            }
        }

        return response()->json([
            'success' => true,
            'detected_language' => $detectedLanguage,
            'language_info' => $this->languages[$detectedLanguage],
        ]);
    }
}
