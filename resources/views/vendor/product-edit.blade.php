<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Düzenle - <?= $_SESSION['vendor_store_name'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --vendor-primary: #28a745;
            --vendor-dark: #1e7e34;
            --vendor-light: #d4edda;
            --vendor-orange: #fd7e14;
            --vendor-blue: #007bff;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .sidebar {
            background: white;
            min-height: calc(100vh - 76px);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 76px;
        }
        
        .sidebar .nav-link {
            color: #333;
            padding: 0.75rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar .nav-link:hover {
            background-color: var(--vendor-light);
            color: var(--vendor-primary);
            border-left-color: var(--vendor-primary);
        }
        
        .sidebar .nav-link.active {
            background-color: var(--vendor-light);
            color: var(--vendor-primary);
            border-left-color: var(--vendor-primary);
            font-weight: 600;
        }
        
        .main-content {
            padding: 2rem;
        }
        
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #666;
            font-size: 1.1rem;
        }
        
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .form-control, .form-select, .form-control-file {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--vendor-primary);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        
        .btn-vendor {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-vendor:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }
        
        .btn-outline-vendor {
            border: 2px solid var(--vendor-primary);
            color: var(--vendor-primary);
            background: transparent;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-outline-vendor:hover {
            background: var(--vendor-primary);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
            color: white;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .required {
            color: #dc3545;
        }
        
        .current-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/vendor">
                <i class="bi bi-shop me-2"></i>Satıcı Paneli
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i><?= $_SESSION['vendor_store_name'] ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/vendor/profile"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="/vendor/settings"><i class="bi bi-gear me-2"></i>Ayarlar</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/vendor/logout"><i class="bi bi-box-arrow-right me-2"></i>Çıkış Yap</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <nav class="nav flex-column">
                        <a class="nav-link" href="/vendor">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link active" href="/vendor/products">
                            <i class="bi bi-box me-2"></i>Ürünlerim
                        </a>
                        <a class="nav-link" href="/vendor/orders">
                            <i class="bi bi-cart-check me-2"></i>Siparişler
                        </a>
                        <a class="nav-link" href="/vendor/revenue">
                            <i class="bi bi-graph-up me-2"></i>Gelir Raporları
                        </a>
                        <a class="nav-link" href="/vendor/customers">
                            <i class="bi bi-people me-2"></i>Müşteriler
                        </a>
                        <a class="nav-link" href="/vendor/analytics">
                            <i class="bi bi-bar-chart me-2"></i>Analitik
                        </a>
                        <a class="nav-link" href="/vendor/settings">
                            <i class="bi bi-gear me-2"></i>Ayarlar
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Page Header -->
                    <div class="page-header">
                        <h1 class="page-title">Ürün Düzenle</h1>
                        <p class="page-subtitle">Mevcut ürün bilgilerini güncelleyin.</p>
                        <div class="d-flex gap-2 mt-3">
                            <a href="/vendor/products" class="btn-outline-vendor">
                                <i class="bi bi-arrow-left me-2"></i>Ürünlere Dön
                            </a>
                            <a href="/vendor/products/delete/1" class="btn-danger" onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                <i class="bi bi-trash me-2"></i>Ürünü Sil
                            </a>
                        </div>
                    </div>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            <?php if ($_GET['error'] === 'required'): ?>
                                <i class="bi bi-exclamation-triangle me-2"></i>Lütfen tüm zorunlu alanları doldurun.
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Product Form -->
                    <form method="POST" action="/vendor/products/edit/1" enctype="multipart/form-data">
                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-info-circle me-2"></i>Temel Bilgiler</h5>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Ürün Adı <span class="required">*</span></label>
                                        <input type="text" class="form-control" id="name" name="name" required 
                                               value="Samsung Galaxy S24 Ultra 256GB">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="sku" class="form-label">SKU Kodu</label>
                                        <input type="text" class="form-control" id="sku" name="sku" 
                                               value="SAMSUNG-S24U-256">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Ürün Açıklaması</label>
                                <textarea class="form-control" id="description" name="description" rows="4">Samsung Galaxy S24 Ultra, en gelişmiş AI özellikleri ve profesyonel fotoğrafçılık yetenekleri ile öne çıkan premium akıllı telefon. 200MP ana kamera, S Pen desteği ve güçlü performans sunar.</textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Kategori</label>
                                        <select class="form-select" id="category" name="category">
                                            <option value="elektronik" selected>Elektronik</option>
                                            <option value="giyim">Giyim</option>
                                            <option value="ayakkabi">Ayakkabı</option>
                                            <option value="ev-yasam">Ev & Yaşam</option>
                                            <option value="spor">Spor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="brand" class="form-label">Marka</label>
                                        <input type="text" class="form-control" id="brand" name="brand" 
                                               value="Samsung">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-currency-dollar me-2"></i>Fiyat & Stok</h5>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="currency" class="form-label">Para Birimi <span class="required">*</span></label>
                                        <select class="form-select" id="currency" name="currency" required>
                                            <option value="TRY" selected>₺ Türk Lirası</option>
                                            <option value="USD">$ Amerikan Doları</option>
                                            <option value="EUR">€ Euro</option>
                                        </select>
                                        <small class="form-text text-muted">Kurlar TCMB'den otomatik güncellenir</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Satış Fiyatı <span class="required">*</span></label>
                                        <input type="number" class="form-control" id="price" name="price" required 
                                               value="45999" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="cost_price" class="form-label">Maliyet Fiyatı</label>
                                        <input type="number" class="form-control" id="cost_price" name="cost_price" 
                                               value="35000" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="stock" class="form-label">Stok Miktarı <span class="required">*</span></label>
                                        <input type="number" class="form-control" id="stock" name="stock" required 
                                               value="15" min="0">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="weight" class="form-label">Ağırlık (kg)</label>
                                        <input type="number" class="form-control" id="weight" name="weight" 
                                               value="0.232" step="0.01" min="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="dimensions" class="form-label">Boyutlar (cm)</label>
                                        <input type="text" class="form-control" id="dimensions" name="dimensions" 
                                               value="16.2x7.9x0.8">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-image me-2"></i>Ürün Görselleri</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Mevcut Görsel</label>
                                <div class="mb-3">
                                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=200&h=200&fit=crop" 
                                         alt="Mevcut Ürün" class="current-image">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="images" class="form-label">Yeni Fotoğraflar</label>
                                <input type="file" class="form-control" id="images" name="images[]" multiple 
                                       accept="image/*">
                                <div class="form-text">Yeni fotoğraflar mevcut fotoğrafları değiştirecektir.</div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h5 class="mb-4"><i class="bi bi-tags me-2"></i>SEO & Etiketler</h5>
                            
                            <div class="mb-3">
                                <label for="seo_title" class="form-label">SEO Başlığı</label>
                                <input type="text" class="form-control" id="seo_title" name="seo_title" 
                                       value="Samsung Galaxy S24 Ultra 256GB - En İyi Android Telefon">
                            </div>
                            
                            <div class="mb-3">
                                <label for="seo_description" class="form-label">SEO Açıklaması</label>
                                <textarea class="form-control" id="seo_description" name="seo_description" rows="2">Samsung Galaxy S24 Ultra 256GB, AI özellikleri ve profesyonel kamera sistemi ile en gelişmiş Android akıllı telefon deneyimi sunar.</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tags" class="form-label">Etiketler</label>
                                <input type="text" class="form-control" id="tags" name="tags" 
                                       value="samsung, galaxy, s24, ultra, android, akıllı telefon, kamera">
                                <div class="form-text">Etiketleri virgül ile ayırın.</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="/vendor/products" class="btn-outline-vendor">
                                <i class="bi bi-x-circle me-2"></i>İptal
                            </a>
                            <button type="submit" class="btn-vendor">
                                <i class="bi bi-check-circle me-2"></i>Değişiklikleri Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validasyonu
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value;
            const price = document.getElementById('price').value;
            const stock = document.getElementById('stock').value;
            
            if (!name || !price || !stock) {
                e.preventDefault();
                alert('Lütfen tüm zorunlu alanları doldurun!');
                return false;
            }
            
            if (parseFloat(price) <= 0) {
                e.preventDefault();
                alert('Fiyat 0\'dan büyük olmalıdır!');
                return false;
            }
            
            if (parseInt(stock) < 0) {
                e.preventDefault();
                alert('Stok miktarı negatif olamaz!');
                return false;
            }
        });
        
        // Ürün silme onayı
        function confirmDelete() {
            return confirm('Bu ürünü silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.');
        }
    </script>
</body>
</html>
