# Kullanıcı Hesapları Listesi

**Tarih:** 22.10.2025 16:10:24
**Veritabanı:** users_db (Mikroservis Mimarisi)

---

## 🔑 Admin Hesapları

| İsim | Email | Şifre | Telefon |
|------|-------|-------|----------|
| Sistem Yöneticisi | admin@boztech.com | `admin123` | +90 532 123 4567 |

## 🏪 Satıcı Hesapları

| # | İsim | Email | Şifre | Telefon |
|---|------|-------|-------|----------|
| 1 | Ali Özkan | ali@evdekorasyon.com | `vendor123` | +90 534 345 6789 |
| 2 | Aylin Kara | aylin@bebemerkezi.com | `vendor123` | +90 539 890 1234 |
| 3 | Burak Arslan | burak@oyuncakdunyasi.com | `vendor123` | +90 531 901 2345 |
| 4 | Elif Güneş | elif@kozmetikdunyasi.com | `vendor123` | +90 537 678 9012 |
| 5 | Fatma Aydın | fatma@kitapdunyasi.com | `vendor123` | +90 535 456 7890 |
| 6 | Hasan Yurt | hasan@spor365.com | `vendor123` | +90 536 567 8901 |
| 7 | Mehmet Kaya | mehmet.kaya@teknostore.com | `vendor123` | +90 532 456 7890 |
| 8 | Mustafa Şahin | mustafa@otomobildunyasi.com | `vendor123` | +90 538 789 0123 |
| 9 | Satıcı | satici@satici.com | `(bilinmiyor)` | 05551234567 |
| 10 | Selin Toprak | selin@petshop.com | `vendor123` | +90 532 012 3456 |
| 11 | Zeynep Çelik | zeynep@modaevi.com | `vendor123` | +90 533 234 5678 |

## 👤 Müşteri Hesapları

| # | İsim | Email | Şifre | Telefon |
|---|------|-------|-------|----------|image.png
| 1 | Ahmet Yılmaz | ahmet.yilmaz@gmail.com | `12345678` | +90 532 234 5678 |
| 2 | Ayşe Demir | ayse.demir@hotmail.com | `12345678` | +90 533 345 6789 |

---

## 📊 Özet

| Rol | Sayı |
|-----|------|
| Admin | 1 |
| Satıcı | 11 |
| Müşteri | 2 |
| **TOPLAM** | **14** |

---

## ⚠️ Önemli Notlar

1. **Aktif Veritabanı:** `users_db` - Bu mikroservis mimarisinde kullanılan veritabanıdır.
2. **Eski Veritabanı:** `mysql` (ticaret) veritabanında 3 eski test kullanıcısı var ama bunlar kullanılmıyor.
3. **Varsayılan Şifreler:**
   - Admin: `admin123`
   - Satıcılar: `vendor123`
   - Müşteriler: `12345678`
4. **Vendor Detayları:** Satıcı detayları `products_db.vendors` tablosunda saklanmaktadır.
5. **API Anahtarları:** Satıcı API anahtarları `integrations_db.vendor_api_keys` tablosunda bulunmaktadır.
