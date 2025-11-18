# Çoklu Para Birimi Sistemi

## 📊 Genel Bakış

Ticaret platformuna **USD**, **EUR** ve **TRY** desteği eklenmiştir. Döviz kurları **TCMB (Türkiye Cumhuriyet Merkez Bankası)** API'sinden otomatik olarak güncellenmektedir.

## 🚀 Özellikler

### ✅ Eklenen Özellikler

1. **Çoklu Para Birimi Desteği**
   - TRY (Türk Lirası) - Varsayılan
   - USD (Amerikan Doları)
   - EUR (Euro)

2. **Otomatik Kur Güncellemesi**
   - TCMB API entegrasyonu
   - Günde 2 kez otomatik güncelleme (09:00 ve 15:30)
   - Manuel güncelleme komutu

3. **Ürün Yönetimi**
   - Ürünler herhangi bir para biriminde eklenebilir
   - Fiyatlar otomatik olarak diğer para birimlerine çevrilir
   - Ürün ekleme/düzenleme formlarında para birimi seçimi

4. **Veritabanı Yapısı**
   - `currency_exchange_rates` tablosu (kurları saklar)
   - `products.currency` kolonu (ürünün para birimini saklar)

## 📁 Dosya Yapısı

```
database/migrations/
├── 2025_10_26_000001_create_currency_exchange_rates_table.php
└── 2025_10_26_000002_add_currency_to_products_table.php

app/Models/
├── CurrencyExchangeRate.php

app/Services/
└── TcmbExchangeRateService.php

app/Console/Commands/
└── UpdateExchangeRates.php

app/Helpers/
└── CurrencyHelper.php (güncellendi)

app/Models/
└── Product.php (güncellendi - currency desteği)

resources/views/vendor/products/
├── create.blade.php (güncellendi)
└── edit.blade.php (güncellendi)
```

## 🔧 Kullanım

### 1. Migration'ları Çalıştırma

```bash
php artisan migrate
```

### 2. TCMB'den Kur Güncelleme (Manuel)

```bash
php artisan exchange-rates:update
```

**Çıktı Örneği:**
```
TCMB döviz kurları güncelleniyor...

Güncelleme Sonuçları:
─────────────────────────────────
✓ USD: Alış: 41.8427 TRY | Satış: 41.9180 TRY
✓ EUR: Alış: 48.5943 TRY | Satış: 48.6819 TRY
─────────────────────────────────
Son Güncelleme: 26.10.2025 06:50
```

### 3. Otomatik Kur Güncellemesi

Kurlar günde 2 kez otomatik güncellenir:
- **09:00** - Sabah güncellemesi
- **15:30** - TCMB kur açıklamasından sonra

**Laravel Scheduler'ı Aktif Etme:**
```bash
# Windows (Task Scheduler)
# Her dakika çalışacak şekilde:
# php C:\xampp\htdocs\ticaret\artisan schedule:run

# Linux/Mac (Crontab)
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## 💻 Kod Kullanımı

### 1. Para Birimi Dönüştürme

```php
use App\Helpers\CurrencyHelper;

// 100 USD'yi TRY'ye çevir
$tryAmount = CurrencyHelper::convert(100, 'USD', 'TRY');

// Formatlanmış fiyat gösterimi
$formatted = CurrencyHelper::format(100, 'TRY', 'USD'); // "₺ 4.191,80"
```

### 2. Product Model'de Kullanım

```php
// Ürünün TRY karşılığını al
$priceInTry = $product->getPriceInTry();

// Ürünün belirli bir para birimindeki fiyatını al
$priceInUsd = $product->getPriceInCurrency('USD');

// Formatlanmış fiyat
$formattedPrice = $product->formatted_price; // "$  100.00"
```

### 3. View'lerde Kullanım

```blade
{{-- Ürün fiyatını göster --}}
<p>{{ $product->formatted_price }}</p>

{{-- Manuel dönüştürme --}}
<p>{{ CurrencyHelper::format($product->price, 'TRY', $product->currency) }}</p>

{{-- Para birimi sembolü --}}
<span>{{ CurrencyHelper::getSymbol('USD') }}</span> {{-- $ --}}
```

## 🛠️ Vendor Panel Kullanımı

### Ürün Ekleme/Düzenleme

1. **Vendor Panel** → **Ürünler** → **Yeni Ürün Ekle**
2. **Fiyat Bilgileri** bölümünde:
   - **Para Birimi** seçimi yapın (TRY/USD/EUR)
   - Fiyatları seçtiğiniz para biriminde girin
3. Sistem otomatik olarak diğer para birimlerine çevirir

![Currency Selection](https://via.placeholder.com/800x200?text=Para+Birimi+Seçimi)

## 📊 Veritabanı Şeması

### currency_exchange_rates

| Kolon | Tip | Açıklama |
|-------|-----|----------|
| id | bigint | Primary key |
| currency_code | varchar(3) | USD, EUR, TRY |
| currency_name | varchar(50) | Para birimi adı |
| buying_rate | decimal(15,6) | TCMB alış kuru |
| selling_rate | decimal(15,6) | TCMB satış kuru |
| rate_to_try | decimal(15,6) | TRY'ye çevrim oranı |
| symbol | varchar(10) | Para birimi sembolü |
| is_active | boolean | Aktif/Pasif |
| last_updated_at | timestamp | Son güncelleme zamanı |

### products (eklenen kolon)

| Kolon | Tip | Açıklama |
|-------|-----|----------|
| currency | varchar(3) | Ürünün para birimi (TRY, USD, EUR) |

## 🔍 API Endpoint'leri (Gelecek Geliştirme)

```php
// Mevcut kurları getir
GET /api/exchange-rates

// Belirli bir para birimi kurunu getir
GET /api/exchange-rates/{currency}

// Dönüştürme yap
GET /api/exchange-rates/convert?amount=100&from=USD&to=TRY
```

## ⚙️ Yapılandırma

### TCMB API URL'leri

Service içinde tanımlı:
- **Ana URL**: `https://www.tcmb.gov.tr/kurlar/today.xml`
- **Yedek URL**: `https://www.tcmb.gov.tr/kurlar/{YYMM}/{DDMMYYYY}.xml`

### Cache Ayarları

Kurlar 1 saat (3600 saniye) cache'lenir:
```php
Cache::remember('exchange_rates', 3600, function () {
    // ...
});
```

## 🐛 Hata Ayıklama

### Log Kayıtları

Kur güncellemeleri log'lanır:
```bash
tail -f storage/logs/laravel.log
```

**Örnek Log:**
```
[2025-10-26 06:50:23] local.INFO: TCMB Kur Güncellendi: USD = 41.9180 TRY
[2025-10-26 06:50:23] local.INFO: TCMB Kur Güncellendi: EUR = 48.6819 TRY
```

### Sorun Giderme

#### TCMB API Erişim Hatası
```bash
# Hata: TCMB verisi alınamadı
# Çözüm: İnternet bağlantısını kontrol edin
php artisan exchange-rates:update
```

#### Migration Hatası
```bash
# Hata: Table already exists
# Çözüm: Rollback yapıp tekrar migrate edin
php artisan migrate:rollback
php artisan migrate
```

## 📝 Gelecek Geliştirmeler

- [ ] Admin panel'de kur yönetimi arayüzü
- [ ] Müşterilerin tercih ettiği para biriminde alışveriş yapması
- [ ] Fiyat geçmişi ve trend analizi
- [ ] Daha fazla para birimi desteği (GBP, JPY, vb.)
- [ ] Manuel kur girişi özelliği
- [ ] Kur alarmları ve bildirimler

## 🎯 Test Senaryoları

### 1. Yeni Ürün Ekleme Testi
```
1. Vendor panele giriş yapın
2. Yeni ürün ekle sayfasına gidin
3. Para birimi olarak USD seçin
4. Fiyat: 100.00 girin
5. Ürünü kaydedin
6. Ürün listesinde TRY karşılığının göründüğünü kontrol edin
```

### 2. Kur Güncelleme Testi
```bash
# Kurları güncelleyin
php artisan exchange-rates:update

# Veritabanında kontrol edin
SELECT * FROM currency_exchange_rates;
```

### 3. Dönüştürme Testi
```php
// tinker ile test
php artisan tinker

>>> use App\Helpers\CurrencyHelper;
>>> CurrencyHelper::convert(100, 'USD', 'TRY');
=> 4191.8
```

## 👥 İletişim & Destek

Sorularınız için:
- **E-posta**: support@ticaret.com
- **Dokümantasyon**: /docs

---

**Son Güncelleme**: 26 Ekim 2025  
**Versiyon**: 1.0.0  
**Geliştirici**: Ticaret Platform Team

