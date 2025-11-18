# Mikroservis Veritabanı Yapısı

**Proje:** E-Ticaret Marketplace Sistemi  
**Mimari:** Mikroservis Tabanlı Veritabanı Yapısı  
**Tarih:** 22 Ekim 2025

---

## 📊 Veritabanı Modülleri

| Modül | Veritabanı | Açıklama |
|-------|------------|----------|
| **Kullanıcı Servisi** | `users_db` | login, profil, yetkilendirme |
| **Ürün Servisi** | `products_db` | ürün verileri, stok, fiyat |
| **Sipariş Servisi** | `orders_db` | sipariş akışı, ödeme |
| **Katalog Servisi** | `catalog_db` | kategori ve filtre yapısı |
| **Entegrasyon Servisi** | `integrations_db` | Trendyol, HepsiBurada, N11 API senkronizasyonları |
| **Raporlama Servisi** | `analytics_db` | satış verileri, dashboard istatistikleri |

---

## 🗄️ Detaylı Açıklamalar

### 1. users_db - Kullanıcı Servisi
**Sorumluluklar:**
- Kullanıcı kayıt ve girişi (login)
- Kullanıcı profil bilgileri
- Yetkilendirme ve roller (admin, vendor, customer)
- Kullanıcı oturumları (sessions)
- E-posta doğrulama
- Şifre sıfırlama

**Ana Tablolar:**
- `users` - Kullanıcı temel bilgileri
- `customer_profiles` - Müşteri detay bilgileri
- `customer_sessions` - Kullanıcı oturumları
- `customer_points` - Müşteri puan sistemi
- `elite_memberships` - Elite üyelik bilgileri

**Connection String:** `users_db`

---

### 2. products_db - Ürün Servisi
**Sorumluluklar:**
- Ürün bilgileri (name, description, images)
- Ürün stok takibi
- Ürün fiyatlandırma
- Ürün varyantları
- Satıcı (vendor) bilgileri
- Ürün özellikleri (attributes)

**Ana Tablolar:**
- `products` - Ürün ana bilgileri
- `product_variants` - Ürün varyantları (renk, beden vb.)
- `product_attributes` - Ürün özellikleri
- `product_attribute_values` - Özellik değerleri
- `vendors` - Satıcı bilgileri
- `vendor_transactions` - Satıcı işlemleri
- `reviews` - Ürün yorumları

**Connection String:** `products_db`

---

### 3. orders_db - Sipariş Servisi
**Sorumluluklar:**
- Sipariş oluşturma ve takibi
- Sipariş durumları (pending, confirmed, shipped, delivered)
- Ödeme işlemleri
- Sipariş öğeleri (order items)
- İade ve iptal işlemleri
- Kargo takibi

**Ana Tablolar:**
- `orders` - Sipariş ana bilgileri
- `order_items` - Sipariş kalemleri
- `order_returns` - İade kayıtları
- `cancellations` - İptal kayıtları
- `payment_history` - Ödeme geçmişi
- `shipments` - Kargo bilgileri

**Connection String:** `orders_db`

---

### 4. catalog_db - Katalog Servisi
**Sorumluluklar:**
- Kategori yönetimi
- Kategori hiyerarşisi
- Filtre yapısı
- Kategori özellikleri (category attributes)
- SEO ve meta bilgiler

**Ana Tablolar:**
- `categories` - Kategori bilgileri
- `category_attributes` - Kategori özellikleri

**Önemli Not:**
- ⚠️ **Şu anda `categories` tablosu `mysql` (ana) veritabanında!**
- Category model connection belirtmediği için default DB kullanıyor
- İleride `catalog_db`'ye taşınabilir

**Connection String:** `catalog_db` (planlanmış) / `mysql` (şu anki)

---

### 5. integrations_db - Entegrasyon Servisi
**Sorumluluklar:**
- Pazaryeri entegrasyonları (Trendyol, HepsiBurada, N11)
- API senkronizasyonları
- Webhook yönetimi
- Vendor API anahtarları
- Dış sistem bağlantıları

**Ana Tablolar:**
- `vendor_integrations` - Entegrasyon ayarları
- `vendor_api_keys` - API anahtarları
- `vendor_webhooks` - Webhook yapılandırmaları

**Desteklenen Platformlar:**
- Trendyol
- HepsiBurada
- N11
- ERP sistemleri
- Muhasebe yazılımları

**Connection String:** `integrations_db`

---

### 6. analytics_db - Raporlama Servisi
**Sorumluluklar:**
- Satış raporları
- Dashboard istatistikleri
- Performans metrikleri
- Müşteri analizleri
- Satıcı performans raporları
- Finansal raporlar

**Ana Tablolar:**
- `credit_transactions` - Kredi işlemleri
- `vendor_transactions` - Satıcı işlem kayıtları
- Analytics tabloları (detay belirlenmemiş)

**Connection String:** `analytics_db`

---

## 🔗 Model Connection Yapılandırması

Laravel modellerinde veritabanı bağlantısı belirtme:

```php
class User extends Model
{
    protected $connection = 'users_db';
}

class Product extends Model
{
    protected $connection = 'products_db';
}

class Order extends Model
{
    protected $connection = 'orders_db';
}

class Category extends Model
{
    protected $connection = 'catalog_db'; // veya 'mysql' (şu anki)
}

class VendorIntegration extends Model
{
    protected $connection = 'integrations_db';
}
```

---

## ⚙️ Database Configuration

`config/database.php` içinde tanımlı tüm bağlantılar:

```php
'connections' => [
    'mysql' => [...],           // Ana veritabanı (default)
    'users_db' => [...],        // Kullanıcı servisi
    'products_db' => [...],     // Ürün servisi
    'orders_db' => [...],       // Sipariş servisi
    'catalog_db' => [...],      // Katalog servisi
    'integrations_db' => [...], // Entegrasyon servisi
    'analytics_db' => [...],    // Raporlama servisi
]
```

---

## 📝 Önemli Notlar

1. **Default Connection:** `mysql` (ana veritabanı)
2. **Her model kendi connection'ını belirtmeli**
3. **Migration'lar connection belirtmeli:**
   ```php
   Schema::connection('users_db')->create('users', function($table) {
       // ...
   });
   ```

4. **Seeder'lar connection belirtmeli:**
   ```php
   DB::connection('users_db')->table('users')->insert([...]);
   ```

5. **Query Builder kullanımı:**
   ```php
   DB::connection('products_db')->table('products')->get();
   ```

---

## 🚨 Dikkat Edilmesi Gerekenler

- Her veritabanı işleminde **doğru connection** kullanıldığından emin olun
- Cross-database join'ler **desteklenmez** (mikroservis mimarisi)
- Servisler arası veri paylaşımı için **API** veya **Event** kullanın
- Transaction'lar **tek veritabanı** içinde çalışır
- Foreign key'ler **sadece aynı veritabanı** içinde kullanılabilir

---

## 🔄 Migration Çalıştırma

Tüm veritabanları için:
```bash
php artisan migrate
```

Belirli bir connection için:
```bash
php artisan migrate --database=users_db
php artisan migrate --database=products_db
php artisan migrate --database=orders_db
```

---

**Son Güncelleme:** 22 Ekim 2025  
**Güncelleyen:** AI Assistant  
**Durum:** Aktif Kullanımda ✅

