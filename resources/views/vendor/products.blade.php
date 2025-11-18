<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Yönetimi - <?= $_SESSION['vendor_store_name'] ?></title>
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
        
        .product-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .product-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--vendor-primary);
            margin-bottom: 0.5rem;
        }
        
        .product-stock {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1rem;
        }
        
        .product-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-vendor {
            background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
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
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-outline-vendor:hover {
            background: var(--vendor-primary);
            color: white;
        }
        
        .stats-row {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--vendor-primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--vendor-primary);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        
        /* Product List Styles */
        .products-list {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            overflow: hidden;
        }
        
        .product-list-item {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .product-list-item:last-child {
            border-bottom: none;
        }
        
        .product-list-item:hover {
            background-color: #f8f9fa;
        }
        
        .product-list-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        
        .product-list-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .product-list-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--vendor-primary);
        }
        
        .product-list-stock {
            font-size: 0.9rem;
            color: #666;
        }
        
        .product-list-actions {
            display: flex;
            gap: 0.5rem;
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
                        <h1 class="page-title">Ürün Yönetimi</h1>
                        <p class="page-subtitle">Mağazanızdaki ürünleri yönetin, yeni ürün ekleyin ve stok durumunu takip edin.</p>
                        <div class="d-flex gap-2 mt-3">
                            <a href="/vendor/products/add" class="btn-vendor">
                                <i class="bi bi-plus-circle me-2"></i>Yeni Ürün Ekle
                            </a>
                            <a href="/vendor/products/import" class="btn-outline-vendor">
                                <i class="bi bi-upload me-2"></i>Toplu Yükleme
                            </a>
                            <button id="deleteAllProductsBtn" class="btn btn-danger">
                                <i class="bi bi-trash-fill me-2"></i>Tüm Ürünleri Sil
                            </button>
                        </div>
                    </div>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success">
                            <?php if ($_GET['success'] === 'added'): ?>
                                <i class="bi bi-check-circle me-2"></i>Ürün başarıyla eklendi!
                            <?php elseif ($_GET['success'] === 'updated'): ?>
                                <i class="bi bi-check-circle me-2"></i>Ürün başarıyla güncellendi!
                            <?php elseif ($_GET['success'] === 'deleted'): ?>
                                <i class="bi bi-check-circle me-2"></i>Ürün başarıyla silindi!
                            <?php elseif ($_GET['success'] === 'imported'): ?>
                                <i class="bi bi-check-circle me-2"></i>Ürünler başarıyla içe aktarıldı!
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Stats Row -->
                    <div class="stats-row">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">89</div>
                                    <div class="stat-label">Toplam Ürün</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">76</div>
                                    <div class="stat-label">Aktif Ürün</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">13</div>
                                    <div class="stat-label">Stokta Yok</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">4.8</div>
                                    <div class="stat-label">Ortalama Puan</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Section -->
                    <div class="filter-section">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-select">
                                    <option>Tüm Kategoriler</option>
                                    <option>Elektronik</option>
                                    <option>Giyim</option>
                                    <option>Ayakkabı</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Stok Durumu</label>
                                <select class="form-select">
                                    <option>Tüm Ürünler</option>
                                    <option>Stokta Var</option>
                                    <option>Stokta Yok</option>
                                    <option>Az Stok</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Arama</label>
                                <input type="text" class="form-control" placeholder="Ürün adı veya SKU...">
                            </div>
                            <div class="col-md-3">
                                <button class="btn-vendor w-100">
                                    <i class="bi bi-search me-2"></i>Filtrele
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Products List -->
                    <div class="products-list">
                        <!-- Product 1 -->
                        <div class="product-list-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=100&h=100&fit=crop" 
                                         alt="Samsung Galaxy S24 Ultra" class="product-list-image">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="product-list-title">Samsung Galaxy S24 Ultra 256GB</h6>
                                    <small class="text-muted">SKU: SAMSUNG-S24U-256</small>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-price">₺45,999</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-stock">
                                        <i class="bi bi-check-circle text-success me-1"></i>Stokta: 15 adet
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-actions">
                                        <a href="/vendor/products/edit/1" class="btn-outline-vendor btn-sm me-1" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="/vendor/products/1" class="btn-vendor btn-sm me-1" title="Detay">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/vendor/products/delete/1" class="btn btn-danger btn-sm" title="Sil" 
                                           onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product 2 -->
                        <div class="product-list-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=100&h=100&fit=crop" 
                                         alt="Apple iPhone 15 Pro Max" class="product-list-image">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="product-list-title">Apple iPhone 15 Pro Max 512GB</h6>
                                    <small class="text-muted">SKU: APPLE-IP15PM-512</small>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-price">₺65,999</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-stock">
                                        <i class="bi bi-check-circle text-success me-1"></i>Stokta: 8 adet
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-actions">
                                        <a href="/vendor/products/edit/2" class="btn-outline-vendor btn-sm me-1" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="/vendor/products/2" class="btn-vendor btn-sm me-1" title="Detay">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/vendor/products/delete/2" class="btn btn-danger btn-sm" title="Sil" 
                                           onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product 3 -->
                        <div class="product-list-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100&h=100&fit=crop" 
                                         alt="Nike Air Max 270" class="product-list-image">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="product-list-title">Nike Air Max 270 Erkek Spor Ayakkabı</h6>
                                    <small class="text-muted">SKU: NIKE-AM270-M</small>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-price">₺2,499</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-stock">
                                        <i class="bi bi-exclamation-triangle text-warning me-1"></i>Az Stok: 3 adet
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-actions">
                                        <a href="/vendor/products/edit/3" class="btn-outline-vendor btn-sm me-1" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="/vendor/products/3" class="btn-vendor btn-sm me-1" title="Detay">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/vendor/products/delete/3" class="btn btn-danger btn-sm" title="Sil" 
                                           onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product 4 -->
                        <div class="product-list-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=100&h=100&fit=crop" 
                                         alt="Adidas Ultraboost 22" class="product-list-image">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="product-list-title">Adidas Ultraboost 22 Kadın Koşu Ayakkabısı</h6>
                                    <small class="text-muted">SKU: ADIDAS-UB22-W</small>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-price">₺3,299</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-stock">
                                        <i class="bi bi-check-circle text-success me-1"></i>Stokta: 18 adet
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-actions">
                                        <a href="/vendor/products/edit/4" class="btn-outline-vendor btn-sm me-1" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="/vendor/products/4" class="btn-vendor btn-sm me-1" title="Detay">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/vendor/products/delete/4" class="btn btn-danger btn-sm" title="Sil" 
                                           onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product 5 -->
                        <div class="product-list-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100&h=100&fit=crop" 
                                         alt="Sony WH-1000XM5" class="product-list-image">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="product-list-title">Sony WH-1000XM5 Kablosuz Kulaklık</h6>
                                    <small class="text-muted">SKU: SONY-WH1000XM5</small>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-price">₺8,999</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-stock">
                                        <i class="bi bi-x-circle text-danger me-1"></i>Stokta Yok
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-actions">
                                        <a href="/vendor/products/edit/5" class="btn-outline-vendor btn-sm me-1" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="/vendor/products/5" class="btn-vendor btn-sm me-1" title="Detay">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/vendor/products/delete/5" class="btn btn-danger btn-sm" title="Sil" 
                                           onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product 6 -->
                        <div class="product-list-item">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=100&h=100&fit=crop" 
                                         alt="Zara Kadın Kış Montu" class="product-list-image">
                                </div>
                                <div class="col-md-4">
                                    <h6 class="product-list-title">Zara Kadın Kış Montu</h6>
                                    <small class="text-muted">SKU: ZARA-WINTER-W</small>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-price">₺1,299</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-stock">
                                        <i class="bi bi-check-circle text-success me-1"></i>Stokta: 30 adet
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="product-list-actions">
                                        <a href="/vendor/products/edit/6" class="btn-outline-vendor btn-sm me-1" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="/vendor/products/6" class="btn-vendor btn-sm me-1" title="Detay">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/vendor/products/delete/6" class="btn btn-danger btn-sm" title="Sil" 
                                           onclick="return confirm('Bu ürünü silmek istediğinizden emin misiniz?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Ürün sayfalama">
                        <ul class="pagination justify-content-center mt-4">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Önceki</a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link" href="#">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">Sonraki</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Tüm Ürünleri Sil
        document.getElementById('deleteAllProductsBtn')?.addEventListener('click', function() {
            if (confirm('⚠️ DİKKAT! Tüm ürünlerinizi silmek üzeresiniz. Bu işlem geri alınamaz!\n\nDevam etmek istediğinizden emin misiniz?')) {
                // İkinci onay
                if (confirm('Son kez soruyoruz: TÜM ÜRÜNLERİNİZ SİLİNECEK!\n\nBu işlemi onaylıyor musunuz?')) {
                    // AJAX isteği gönder
                    fetch('/satici/products-delete-all', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo csrf_token(); ?>'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            window.location.reload();
                        } else {
                            alert('❌ Hata: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('❌ Bir hata oluştu. Lütfen tekrar deneyin.');
                    });
                }
            }
        });
    </script>
</body>
</html>
