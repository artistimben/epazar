<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Setting;

echo "Varsayılan ayarlar ekleniyor...\n";

// Genel Ayarlar
Setting::set('site_name', 'Boztech Epazar', 'string', 'general', 'Site adı');
Setting::set('site_url', 'http://localhost:8000', 'string', 'general', 'Site URL');
Setting::set('admin_email', 'admin@boztech.com', 'string', 'general', 'Admin e-posta adresi');
Setting::set('site_description', 'Türkiye\'nin en büyük B2B e-ticaret platformu. Binlerce satıcı, milyonlarca ürün ile işletmenizi büyütün.', 'string', 'general', 'Site açıklaması');

// Finansal Ayarlar
Setting::set('currency', 'TRY', 'string', 'financial', 'Para birimi');
Setting::set('tax_rate', '18', 'number', 'financial', 'KDV oranı (%)');
Setting::set('shipping_cost', '25', 'number', 'financial', 'Kargo ücreti');
Setting::set('free_shipping_limit', '150', 'number', 'financial', 'Ücretsiz kargo limiti');
Setting::set('commission_rate', '5', 'number', 'financial', 'Komisyon oranı (%)');

// Sistem Ayarları
Setting::set('max_upload_size', '10', 'number', 'system', 'Maksimum dosya yükleme boyutu (MB)');
Setting::set('allowed_file_types', 'jpg,jpeg,png,gif,pdf', 'string', 'system', 'İzin verilen dosya türleri');
Setting::set('maintenance_mode', '0', 'boolean', 'system', 'Bakım modu');
Setting::set('registration_enabled', '1', 'boolean', 'system', 'Kayıt açık');
Setting::set('email_verification', '1', 'boolean', 'system', 'E-posta doğrulama');

echo "Varsayılan ayarlar başarıyla eklendi!\n";
echo "Toplam " . Setting::count() . " ayar eklendi.\n";
