# XML Veri Yapısı Dokümantasyonu

## Genel Bakış
Bu dokümantasyon, XML feed'inden çekilebilecek tüm ürün verilerini ve database eşleştirmelerini içerir.

---

## 📦 Temel Ürün Bilgileri

| XML Alan | Örnek Değer | Veritabanı Kolonu | Açıklama |
|----------|-------------|-------------------|-----------|
| `<Kod>` | 38652 | `source_product_id`, `sku` | Tedarikçi ürün kodu |
| `<Ad>` | AXLE RTX3050... | `name` | Ürün adı |
| `<Barkod>` | 38652 | `barcode` | Ürün barkodu |
| `<Marka>` | AXLE | - | Marka bilgisi (attributes'a kaydedilebilir) |
| `<Aciklama>` | - | `description` | Ürün açıklaması (boş ise Detay kullanılabilir) |
| `<Detay>` | HTML tablo | `description` | Detaylı HTML açıklama |

---

## 💰 Fiyat Bilgileri

| XML Alan | Örnek Değer | Veritabanı Kolonu | Açıklama |
|----------|-------------|-------------------|-----------|
| `<Fiyat_SK>` | 215.000000 | `compare_price` | Satış fiyatı (liste fiyatı) |
| `<Fiyat_Bayi>` | 195.000000 | `price` | **Ana satış fiyatı** (bayi fiyatı) |
| `<Fiyat_Ozel>` | 187.000000 | `cost_price` | Özel/maliyet fiyatı |
| `<Doviz>` | USD | `currency` | Para birimi (TRY/USD/EUR) |
| `<Kdv>` | 20 | - | KDV oranı (%) |

### Fiyat Stratejisi
```
Fiyat_Bayi (195 USD) → price (Ana satış fiyatı)
Fiyat_SK (215 USD)   → compare_price (İndirim öncesi fiyat)
Fiyat_Ozel (187 USD) → cost_price (Maliyet fiyatı)
```

---

## 📊 Stok Bilgileri

| XML Alan | Örnek Değer | Veritabanı Kolonu | Açıklama |
|----------|-------------|-------------------|-----------|
| `<Miktar>` | 4 | `stock_quantity` | Mevcut stok miktarı |

---

## 🗂️ Kategori Bilgileri

### Ana Yapı
```xml
<Kategoriler>
    <AnaKategoriId>6</AnaKategoriId>
    <AnaKategoriAd>Bilgisayar Bileşenleri</AnaKategoriAd>
    <AltKategoriId>242</AltKategoriId>
    <AltKategoriAd>Ekran Kartı</AltKategoriAd>
    <Kategori>Ekran Kartı PCI-Ex 16x</Kategori>
</Kategoriler>
```

| XML Alan | Örnek Değer | Veritabanı | Açıklama |
|----------|-------------|-----------|-----------|
| `<AnaKategoriId>` | 6 | - | Ana kategori ID |
| `<AnaKategoriAd>` | Bilgisayar Bileşenleri | `categories` | Ana kategori adı |
| `<AltKategoriId>` | 242 | - | Alt kategori ID |
| `<AltKategoriAd>` | Ekran Kartı | `categories` | Alt kategori adı |
| `<Kategori>` | Ekran Kartı PCI-Ex 16x | `categories` | Detay kategori |

**NOT:** XML kategorileri → Sistem kategorileriyle eşleştirilmeli (category mapping)

---

## 🖼️ Görsel Bilgileri

### Ana Resim
```xml
<AnaResim>https://api.gunes.net/Content/UrunResimleri/63e73155-9aea-444a-9f98-ec637aeb6b2d.JPG</AnaResim>
```
→ `main_image` (Ana ürün görseli)

### Ürün Resimleri (Galeri)
```xml
<urunResimleri>
    <UrunResimler>
        <UrunKodu>38652</UrunKodu>
        <Resim>https://api.gunes.net/.../resim1.JPG</Resim>
    </UrunResimler>
    <UrunResimler>
        <UrunKodu>38652</UrunKodu>
        <Resim>https://api.gunes.net/.../resim2.JPG</Resim>
    </UrunResimler>
    <!-- ... daha fazla -->
</urunResimleri>
```
→ `gallery` (JSON array olarak kaydedilir)

| Alan | Veritabanı Kolonu | Format |
|------|-------------------|---------|
| `<AnaResim>` | `main_image` | String (URL) |
| `<urunResimleri>` | `gallery` | JSON array |

---

## 🔧 Teknik Özellikler

```xml
<TeknikOzellikler>
    <UrunTeknikOzellikler>
        <UrunKodu>38652</UrunKodu>
        <Ozellik>Kapasite</Ozellik>
        <Deger>6GB</Deger>
    </UrunTeknikOzellikler>
    <!-- ... daha fazla -->
</TeknikOzellikler>
```

### Özellik Listesi (Örnek)

| Özellik | Değer | Açıklama |
|---------|-------|----------|
| Açıklama | Ekran Kartı | Ürün tipi |
| Arabirim | 16x | PCI-E versiyonu |
| Bellek | GDDR6 | Bellek tipi |
| Bellek Arayüz | 96bit | Bellek bus genişliği |
| Chipset Marka | Geforce | GPU üreticisi |
| Chipset Model | RTX3050 | GPU modeli |
| DVI | DVI/DP | DVI/DisplayPort desteği |
| HDMI | HDMI | HDMI desteği |
| Kapasite | 6GB | Bellek kapasitesi |
| Marka | AXLE | Ürün markası |
| Model | AX-RTX3050/6GD6P6DIP | Ürün modeli |
| Ürün Kodu | RTX3050 | İç ürün kodu |

**Veritabanı:** `xml_attributes` (JSON) veya `product_attribute_values` (ilişkisel)

---

## 📦 Lojistik Bilgileri

| XML Alan | Örnek Değer | Veritabanı Kolonu | Açıklama |
|----------|-------------|-------------------|-----------|
| `<Desi>` | 0.00 | `weight` veya custom field | Desi değeri (hacimsel ağırlık) |

---

## 🔄 Import Mapping Özeti

### Ürün Tablosu (`products`)

```php
[
    // Temel Bilgiler
    'source_product_id' => '<Kod>',
    'source_sku' => '<Kod>',
    'sku' => '<Kod>',
    'barcode' => '<Barkod>',
    'name' => '<Ad>',
    'description' => '<Detay>' veya '<Aciklama>',
    'short_description' => '<Ad>' (ilk 500 karakter),
    
    // Fiyat Bilgileri
    'price' => '<Fiyat_Bayi>',
    'compare_price' => '<Fiyat_SK>',
    'cost_price' => '<Fiyat_Ozel>',
    'currency' => '<Doviz>',
    
    // Stok
    'stock_quantity' => '<Miktar>',
    
    // Görseller
    'main_image' => '<AnaResim>',
    'gallery' => '<urunResimleri>' (JSON array),
    
    // Kategori
    'category_id' => Category mapping (<AltKategoriAd> eşleştirmesi),
    
    // Attributes
    'xml_attributes' => '<TeknikOzellikler>' (JSON),
]
```

---

## 📝 HTML Detay İşleme

`<Detay>` alanı CDATA içinde HTML tablo formatında gelir:

```html
<table width=100%>
    <tr>
        <td>Açıklama</td>
        <td>Ekran Kartı</td>
    </tr>
    <tr>
        <td>Kapasite</td>
        <td>6GB</td>
    </tr>
    <!-- ... -->
</table>
```

**İşleme Stratejileri:**
1. ✅ Olduğu gibi `description` alanına kaydet
2. ✅ HTML'i temizle ve düz metin olarak kaydet
3. ✅ Parse edip anahtar-değer çiftlerine dönüştür

---

## 🎯 Önerilen Import Algoritması

### 1. Ürün Temel Bilgileri
```
Kod → SKU, source_product_id
Ad → name (slug oluştur)
Barkod → barcode
```

### 2. Fiyatlandırma
```
Fiyat_Bayi → price (ANA FİYAT)
Fiyat_SK → compare_price (eski fiyat)
Fiyat_Ozel → cost_price (maliyet)
Doviz → currency (USD/EUR/TRY)
```

### 3. Kategori Eşleştirme
```
AltKategoriAd → Category mapping tablosundan system category_id bul
Kategori → Alt kategori veya tag olarak kullan
```

### 4. Görseller
```
AnaResim → Download → main_image
urunResimleri → Download all → gallery (JSON array)
```

### 5. Teknik Özellikler
```
TeknikOzellikler → Her bir özellik:
  - xml_attributes JSON'a ekle
  - VEYA product_attribute_values tablosuna kaydet
```

---

## ⚠️ Özel Durumlar

### 1. Boş Alanlar
- `<Aciklama/>` → Boş gelirse `<Detay>` kullan
- `<Desi>0.00</Desi>` → 0 değerini kontrol et

### 2. Para Birimi
- `<Doviz>USD</Doviz>` → "USD", "EUR", "TRY" olabilir
- Fiyat alanları ondalık ayırıcı olarak nokta kullanır

### 3. Kategori Eşleştirme
- XML kategorileri sistem kategorileriyle manuel eşleştirilmeli
- `AltKategoriId` + `AltKategoriAd` kombinasyonu kullan

### 4. Teknik Özellikler
- Her ürünün farklı özellikleri olabilir
- Esnek JSON yapı veya dinamik attribute sistemi kullan

---

## 📋 Kullanım Örneği

### XML'den Veri Çekme (PHP)
```php
$xml = simplexml_load_string($xmlContent);

foreach ($xml->XMLUrunView as $urun) {
    $productData = [
        'sku' => (string) $urun->Kod,
        'name' => (string) $urun->Ad,
        'price' => (float) $urun->Fiyat_Bayi,
        'compare_price' => (float) $urun->Fiyat_SK,
        'cost_price' => (float) $urun->Fiyat_Ozel,
        'currency' => (string) $urun->Doviz,
        'stock_quantity' => (int) $urun->Miktar,
        'barcode' => (string) $urun->Barkod,
        'main_image' => (string) $urun->AnaResim,
    ];
    
    // Galeri resimleri
    $gallery = [];
    foreach ($urun->urunResimleri->UrunResimler as $resim) {
        $gallery[] = (string) $resim->Resim;
    }
    $productData['gallery'] = json_encode($gallery);
    
    // Teknik özellikler
    $attributes = [];
    foreach ($urun->TeknikOzellikler->UrunTeknikOzellikler as $ozellik) {
        $attributes[(string) $ozellik->Ozellik] = (string) $ozellik->Deger;
    }
    $productData['xml_attributes'] = json_encode($attributes);
    
    // Kategori eşleştirme
    $categoryName = (string) $urun->Kategoriler->AltKategoriAd;
    $productData['category_id'] = getCategoryIdFromMapping($categoryName);
    
    // Detay (HTML)
    $productData['description'] = (string) $urun->Detay;
}
```

---

## 🔗 İlgili Dosyalar

- **Service:** `app/Services/VendorXmlImportService.php`
- **Controller:** `app/Http/Controllers/Vendor/VendorXmlImportController.php`
- **Wizard Views:** `resources/views/vendor/xml-import/wizard/`
- **Mapping:** Category mapping session'da saklanır

---

## 📊 Veri Kalitesi Kontrolleri

### Zorunlu Alanlar
- ✅ `<Kod>` - SKU için gerekli
- ✅ `<Ad>` - Ürün adı için gerekli
- ✅ `<Fiyat_Bayi>` - Ana fiyat için gerekli
- ✅ `<Miktar>` - Stok için gerekli
- ✅ `<Barkod>` - Barkod için gerekli (EAN-8/13 formatı)

### İsteğe Bağlı Alanlar
- `<Aciklama>` - Boş olabilir (Detay kullanılır)
- `<Fiyat_SK>` - Karşılaştırma fiyatı
- `<AnaResim>` - Ana görsel
- `<TeknikOzellikler>` - Teknik detaylar

---

## 💡 İpuçları

1. **Kategori Mapping:** XML'deki kategori adları ile sistem kategorilerini önceden eşleştir
2. **Görsel İndirme:** Resimleri asenkron indir (background job)
3. **Fiyat Stratejisi:** `Fiyat_Bayi`'yi ana fiyat olarak kullan
4. **Stok Senkronizasyonu:** Otomatik stok güncellemesi için kullan
5. **KDV:** `<Kdv>20</Kdv>` bilgisini settings'de sakla
6. **Döviz:** Para birimi kontrolü yap (USD/EUR/TRY)

---

**Son Güncelleme:** 2025-10-27
**Versiyon:** 1.0

