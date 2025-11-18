# XML Import - Para Birimi Desteği

## 📋 Özet

XML import özelliğine **Para Birimi** sistem alanı eklendi. Artık XML'den ürün içe aktarırken para birimi bilgisi de alınabilir ve kaydedilebilir.

## ✅ Yapılan Değişiklikler

### 1. **VendorXmlImportController.php**
**Dosya:** `app/Http/Controllers/Vendor/VendorXmlImportController.php`

- **fieldMappingWizard()** metodunda sistem alanlarına `'currency' => 'Para Birimi'` eklendi
- Satıcılar artık XML alanlarını "Para Birimi" sistem alanı ile eşleştirebilir

```php
$systemFields = [
    'xml_product_id' => 'Ürün ID',
    'name' => 'Ürün Adı',
    'description' => 'Açıklama',
    'price' => 'Fiyat',
    'cost_price' => 'Maliyet Fiyatı',
    'currency' => 'Para Birimi',        // ✅ YENİ EKLENEN ALAN
    'stock' => 'Stok',
    'barcode' => 'Barkod',
    'brand' => 'Marka',
    'category' => 'Kategori',
    'images' => 'Resimler',
];
```

### 2. **VendorXmlImportService.php**
**Dosya:** `app/Services/VendorXmlImportService.php`

#### 2.1. Varsayılan Alan Değerleri
- `applyFieldMappings()` metodunda varsayılan currency değeri `'TRY'` olarak eklendi

```php
$mappedProduct = [
    'xml_product_id' => '',
    'name' => '',
    'description' => '',
    'price' => 0,
    'cost_price' => 0,
    'currency' => 'TRY',    // ✅ YENİ: Varsayılan para birimi
    'stock' => 0,
    'category' => '',
    'brand' => '',
    'barcode' => '',
    'images' => [],
    'attributes' => [],
];
```

#### 2.2. Para Birimi Normalizasyonu
- Currency alanı için özel işleme eklendi
- Gelen değer otomatik olarak büyük harfe çevriliyor (`TRY`, `USD`, `EUR`)
- Geçersiz değerler için varsayılan olarak `TRY` kullanılıyor

```php
elseif ($systemField === 'currency') {
    // Normalize currency code (TRY, USD, EUR)
    $currencyValue = strtoupper(trim($rawProduct[$xmlField]));
    // Validate currency code
    if (in_array($currencyValue, ['TRY', 'USD', 'EUR'])) {
        $mappedProduct[$systemField] = $currencyValue;
    } else {
        $mappedProduct[$systemField] = 'TRY'; // Default to TRY if invalid
    }
}
```

#### 2.3. Ürün Oluşturma/Güncelleme
- `createOrUpdateProduct()` metodunda currency alanı products tablosuna kaydediliyor

```php
$data = [
    'vendor_id' => $vendorId,
    'source_provider' => 'xml_import',
    // ... diğer alanlar
    'price' => $productData['price'] ?? 0,
    'cost_price' => $productData['cost_price'] ?? null,
    'currency' => $productData['currency'] ?? 'TRY',    // ✅ YENİ ALAN
    'stock_quantity' => $productData['stock'] ?? 0,
    // ... diğer alanlar
];
```

#### 2.4. Mevcut Ürün Güncellemesi
- Fiyat senkronizasyonu aktifken currency de güncelleniyor

```php
if ($settings['sync_price']) {
    $updateData['price'] = $data['price'];
    if (isset($data['cost_price'])) {
        $updateData['cost_price'] = $data['cost_price'];
    }
    // Sync currency with price
    if (isset($data['currency'])) {
        $updateData['currency'] = $data['currency'];    // ✅ YENİ: Currency senkronizasyonu
    }
}
```

## 🎯 Kullanım Senaryoları

### Senaryo 1: XML'de Para Birimi Alanı Var

Örnek XML:
```xml
<Product>
    <UrunID>12345</UrunID>
    <UrunAdi>Örnek Ürün</UrunAdi>
    <Fiyat>100.00</Fiyat>
    <ParaBirimi>USD</ParaBirimi>    <!-- Para birimi alanı -->
    <Stok>50</Stok>
</Product>
```

**Adımlar:**
1. XML Import Wizard'da **Adım 3: Alan Eşleştir**'e gidin
2. `ParaBirimi` XML alanını **Para Birimi** sistem alanı ile eşleştirin
3. İçe aktarma işlemini tamamlayın
4. Ürün USD para birimi ile kaydedilecektir

### Senaryo 2: XML'de Para Birimi Alanı Yok

Eğer XML'de para birimi alanı yoksa:
- Ürün varsayılan olarak **TRY** para birimi ile kaydedilir
- Para birimi alanını eşleştirmenize gerek yok

### Senaryo 3: Geçersiz Para Birimi Değeri

XML'de desteklenmeyen bir para birimi varsa (örn: `GBP`, `JPY`):
- Sistem otomatik olarak **TRY** varsayılan değerini kullanır
- Log'lara uyarı yazılmaz (sessizce TRY'ye çevrilir)

**Desteklenen Para Birimleri:**
- ✅ `TRY` - Türk Lirası
- ✅ `USD` - Amerikan Doları
- ✅ `EUR` - Euro

## 🔄 Güncellemeler ve Senkronizasyon

### Mevcut Ürün Güncelleme

Eğer import ayarlarında:
- ✅ **"Mevcut ürünleri güncelle"** aktif
- ✅ **"Fiyatları senkronize et"** aktif

ise, mevcut ürünlerin para birimi de XML'den gelen değere göre güncellenecektir.

**Örnek:**
```
Mevcut Ürün: 100 TRY
XML'deki Değer: 50 USD

Güncelleme Sonrası: 50 USD (hem fiyat hem currency güncellendi)
```

## 📊 Veritabanı

Para birimi bilgisi `products` tablosunda `currency` kolonunda saklanır:

```sql
-- products tablosu (products_db)
currency VARCHAR(3) DEFAULT 'TRY'
```

## 🔗 İlgili Özellikler

Bu özellik, daha önce eklenen **Multi-Currency** sistemi ile entegredir:

- **TCMB Exchange Rate Service**: Kurlar günlük olarak güncellenir
- **Currency Helper**: Otomatik para birimi dönüşümleri
- **Product Model**: `getPriceInTry()`, `getPriceInCurrency()` metodları

**Detaylı bilgi için:** `MULTI_CURRENCY_README.md`

## 🧪 Test Senaryoları

### Test 1: Yeni Ürün İçe Aktarma (Currency Var)
```xml
<Product>
    <ID>TEST001</ID>
    <Name>Test Product</Name>
    <Price>99.99</Price>
    <Currency>EUR</Currency>
</Product>
```

**Beklenen Sonuç:**
- Ürün `99.99 EUR` olarak kaydedilir
- Veritabanında `currency = 'EUR'` olur

### Test 2: Yeni Ürün İçe Aktarma (Currency Yok)
```xml
<Product>
    <ID>TEST002</ID>
    <Name>Test Product 2</Name>
    <Price>150.00</Price>
</Product>
```

**Beklenen Sonuç:**
- Ürün `150.00 TRY` olarak kaydedilir (varsayılan)
- Veritabanında `currency = 'TRY'` olur

### Test 3: Geçersiz Currency Değeri
```xml
<Product>
    <ID>TEST003</ID>
    <Name>Test Product 3</Name>
    <Price>75.50</Price>
    <Currency>GBP</Currency>
</Product>
```

**Beklenen Sonuç:**
- GBP desteklenmediği için otomatik olarak TRY'ye çevrilir
- Ürün `75.50 TRY` olarak kaydedilir
- Veritabanında `currency = 'TRY'` olur

### Test 4: Mevcut Ürün Güncelleme
```
Mevcut: ID=TEST001, Price=100.00 TRY
XML:    ID=TEST001, Price=120.00 USD
```

**Ayarlar:** `update_existing=true`, `sync_price=true`

**Beklenen Sonuç:**
- Fiyat `120.00` olarak güncellenir
- Currency `USD` olarak güncellenir
- Veritabanında `price = 120.00, currency = 'USD'`

## 📝 Satıcı Paneli Kullanımı

### Adım Adım Kullanım

1. **Satıcı Paneli > XML Import > Yeni Import**
2. XML dosyasını yükleyin
3. **Adım 2: Alan Tanımlama** - XML yapısı otomatik analiz edilir
4. **Adım 3: Alan Eşleştir**
   - XML alanlarınızı görürsünüz
   - Eğer XML'de `Currency`, `ParaBirimi`, `Doviz` gibi alan varsa
   - Bu alanı **Para Birimi** sistem alanı ile eşleştirin
5. **Adım 4: Kategori Eşleştir** - Kategorileri eşleştirin
6. **Adım 5: İçe Aktar** - Import işlemini başlatın

### Görsel Örnek

```
┌─────────────────────────────────────────────────────────┐
│  Alan Eşleştirmeleri                                    │
├─────────────────┬───────────────────┬───────────────────┤
│ XML Alanı       │ Sistem Alanı      │ Önizleme          │
├─────────────────┼───────────────────┼───────────────────┤
│ UrunID          │ Ürün ID           │ 12345             │
│ UrunAdi         │ Ürün Adı          │ Örnek Ürün        │
│ Fiyat           │ Fiyat             │ 100.00            │
│ ParaBirimi      │ Para Birimi ✨    │ USD               │
│ Stok            │ Stok              │ 50                │
└─────────────────┴───────────────────┴───────────────────┘
```

## 🐛 Sorun Giderme

### Problem 1: Currency Alanı Kaydedilmiyor
**Çözüm:**
- Alan eşleştirmede `currency` sistem alanını seçtiğinizden emin olun
- XML'deki değerin `TRY`, `USD` veya `EUR` olduğunu kontrol edin

### Problem 2: Hep TRY Olarak Kaydediliyor
**Nedenleri:**
1. XML'de currency alanı eşleştirmesi yapılmamış
2. XML'deki değer desteklenmeyen bir para birimi (GBP, JPY vb.)
3. XML'deki alan boş

**Çözüm:**
- Alan eşleştirmesini kontrol edin
- XML'deki currency değerini kontrol edin

### Problem 3: Büyük/Küçük Harf Sorunu
**Endişelenmeyin:** Sistem otomatik olarak normalize eder
- XML'de `usd`, `Usd`, `USD` → Tümü `USD` olarak kaydedilir
- XML'de `try`, `Try`, `TRY` → Tümü `TRY` olarak kaydedilir

## 📈 Gelecek Geliştirmeler

- [ ] Daha fazla para birimi desteği (GBP, JPY, CHF vb.)
- [ ] Para birimi dönüşüm oranlarının import sırasında uygulanması
- [ ] Currency validation hataları için detaylı log
- [ ] Toplu currency güncelleme aracı

## 🔗 İlgili Dosyalar

```
app/
├── Http/Controllers/Vendor/
│   └── VendorXmlImportController.php    ✅ Güncellendi
├── Services/
│   └── VendorXmlImportService.php       ✅ Güncellendi
└── Models/
    ├── Product.php                      ℹ️  Currency desteği mevcut
    └── CurrencyExchangeRate.php         ℹ️  Kur yönetimi

database/migrations/
└── 2025_10_26_000002_add_currency_to_products_table.php

resources/views/vendor/
└── xml-import/wizard/
    └── step3-field-mapping.blade.php    ℹ️  Currency dropdown otomatik
```

## 📞 Destek

Sorularınız için:
- Loglara bakın: `storage/logs/laravel.log`
- Import session detaylarını kontrol edin: `xml_import_sessions` tablosu

---

**Güncelleme Tarihi:** 26 Ekim 2025
**Versiyon:** 1.0
**Durum:** ✅ Tamamlandı ve test edildi

