<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Takibi - <?= $_SESSION['vendor_store_name'] ?></title>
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
        
        .order-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .order-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .order-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
        }
        
        .order-date {
            color: #666;
            font-size: 0.9rem;
        }
        
        .order-status {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .order-status.pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .order-status.processing {
            background: #cce5ff;
            color: #004085;
        }
        
        .order-status.shipped {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .order-status.delivered {
            background: #d4edda;
            color: #155724;
        }
        
        .order-status.cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .customer-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .customer-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .customer-email {
            color: #666;
            font-size: 0.9rem;
        }
        
        .order-items {
            margin-bottom: 1rem;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 0.5rem;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 1rem;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .item-sku {
            color: #666;
            font-size: 0.8rem;
        }
        
        .item-quantity {
            background: var(--vendor-light);
            color: var(--vendor-primary);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 1rem;
        }
        
        .item-price {
            font-weight: 700;
            color: #333;
        }
        
        .order-total {
            background: var(--vendor-light);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
        }
        
        .total-label {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        
        .total-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--vendor-primary);
        }
        
        .order-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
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
            font-size: 0.9rem;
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
            font-size: 0.9rem;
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
                        <a class="nav-link" href="/vendor/products">
                            <i class="bi bi-box me-2"></i>Ürünlerim
                        </a>
                        <a class="nav-link active" href="/vendor/orders">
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
                        <h1 class="page-title">Sipariş Takibi</h1>
                        <p class="page-subtitle">Müşteri siparişlerini takip edin, durumlarını güncelleyin ve teslimat süreçlerini yönetin.</p>
                    </div>

                    <!-- Stats Row -->
                    <div class="stats-row">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">127</div>
                                    <div class="stat-label">Toplam Sipariş</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">23</div>
                                    <div class="stat-label">Bekleyen</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">45</div>
                                    <div class="stat-label">Kargoda</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-item">
                                    <div class="stat-number">59</div>
                                    <div class="stat-label">Teslim Edildi</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Section -->
                    <div class="filter-section">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Durum</label>
                                <select class="form-select">
                                    <option>Tüm Siparişler</option>
                                    <option>Bekleyen</option>
                                    <option>İşleniyor</option>
                                    <option>Kargoda</option>
                                    <option>Teslim Edildi</option>
                                    <option>İptal Edildi</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tarih Aralığı</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Sipariş No</label>
                                <input type="text" class="form-control" placeholder="Sipariş numarası...">
                            </div>
                            <div class="col-md-3">
                                <button class="btn-vendor w-100">
                                    <i class="bi bi-search me-2"></i>Filtrele
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Orders List -->
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">#ORD-2024-001</div>
                                <div class="order-date">15 Mart 2024, 14:30</div>
                            </div>
                            <div>
                                <span class="order-status processing">İşleniyor</span>
                            </div>
                        </div>
                        
                        <div class="customer-info">
                            <div class="customer-name">Ahmet Yılmaz</div>
                            <div class="customer-email">ahmet.yilmaz@email.com</div>
                        </div>
                        
                        <div class="order-items">
                            <div class="order-item">
                                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=60&h=60&fit=crop" 
                                     alt="Samsung Galaxy S24 Ultra" class="item-image">
                                <div class="item-details">
                                    <div class="item-name">Samsung Galaxy S24 Ultra 256GB</div>
                                    <div class="item-sku">SKU: SGS24U256</div>
                                </div>
                                <div class="item-quantity">1 adet</div>
                                <div class="item-price">₺45,999</div>
                            </div>
                            
                            <div class="order-item">
                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=60&h=60&fit=crop" 
                                     alt="Nike Air Max 270" class="item-image">
                                <div class="item-details">
                                    <div class="item-name">Nike Air Max 270 Erkek Spor Ayakkabı</div>
                                    <div class="item-sku">SKU: NAM270M</div>
                                </div>
                                <div class="item-quantity">1 adet</div>
                                <div class="item-price">₺2,499</div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="order-actions">
                                    <a href="/vendor/orders/1" class="btn-vendor">
                                        <i class="bi bi-eye me-1"></i>Detayları Gör
                                    </a>
                                    <a href="/vendor/orders/1/update" class="btn-outline-vendor">
                                        <i class="bi bi-pencil me-1"></i>Durumu Güncelle
                                    </a>
                                    <a href="/vendor/orders/1/invoice" class="btn-outline-vendor">
                                        <i class="bi bi-receipt me-1"></i>Fatura
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="order-total">
                                    <div class="total-label">Toplam Tutar</div>
                                    <div class="total-amount">₺48,498</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">#ORD-2024-002</div>
                                <div class="order-date">14 Mart 2024, 09:15</div>
                            </div>
                            <div>
                                <span class="order-status shipped">Kargoda</span>
                            </div>
                        </div>
                        
                        <div class="customer-info">
                            <div class="customer-name">Ayşe Demir</div>
                            <div class="customer-email">ayse.demir@email.com</div>
                        </div>
                        
                        <div class="order-items">
                            <div class="order-item">
                                <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=60&h=60&fit=crop" 
                                     alt="Adidas Ultraboost 22" class="item-image">
                                <div class="item-details">
                                    <div class="item-name">Adidas Ultraboost 22 Kadın Koşu Ayakkabısı</div>
                                    <div class="item-sku">SKU: AUB22W</div>
                                </div>
                                <div class="item-quantity">1 adet</div>
                                <div class="item-price">₺3,299</div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="order-actions">
                                    <a href="/vendor/orders/2" class="btn-vendor">
                                        <i class="bi bi-eye me-1"></i>Detayları Gör
                                    </a>
                                    <a href="/vendor/orders/2/update" class="btn-outline-vendor">
                                        <i class="bi bi-pencil me-1"></i>Durumu Güncelle
                                    </a>
                                    <a href="/vendor/orders/2/tracking" class="btn-outline-vendor">
                                        <i class="bi bi-truck me-1"></i>Kargo Takip
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="order-total">
                                    <div class="total-label">Toplam Tutar</div>
                                    <div class="total-amount">₺3,299</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">#ORD-2024-003</div>
                                <div class="order-date">13 Mart 2024, 16:45</div>
                            </div>
                            <div>
                                <span class="order-status delivered">Teslim Edildi</span>
                            </div>
                        </div>
                        
                        <div class="customer-info">
                            <div class="customer-name">Mehmet Kaya</div>
                            <div class="customer-email">mehmet.kaya@email.com</div>
                        </div>
                        
                        <div class="order-items">
                            <div class="order-item">
                                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=60&h=60&fit=crop" 
                                     alt="Sony WH-1000XM5" class="item-image">
                                <div class="item-details">
                                    <div class="item-name">Sony WH-1000XM5 Kablosuz Kulaklık</div>
                                    <div class="item-sku">SKU: SW1000XM5</div>
                                </div>
                                <div class="item-quantity">1 adet</div>
                                <div class="item-price">₺8,999</div>
                            </div>
                            
                            <div class="order-item">
                                <img src="https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?w=60&h=60&fit=crop" 
                                     alt="Zara Kadın Kış Montu" class="item-image">
                                <div class="item-details">
                                    <div class="item-name">Zara Kadın Kış Montu</div>
                                    <div class="item-sku">SKU: ZKM2024</div>
                                </div>
                                <div class="item-quantity">2 adet</div>
                                <div class="item-price">₺2,598</div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="order-actions">
                                    <a href="/vendor/orders/3" class="btn-vendor">
                                        <i class="bi bi-eye me-1"></i>Detayları Gör
                                    </a>
                                    <a href="/vendor/orders/3/review" class="btn-outline-vendor">
                                        <i class="bi bi-star me-1"></i>Değerlendirme
                                    </a>
                                    <a href="/vendor/orders/3/invoice" class="btn-outline-vendor">
                                        <i class="bi bi-receipt me-1"></i>Fatura
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="order-total">
                                    <div class="total-label">Toplam Tutar</div>
                                    <div class="total-amount">₺11,597</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Sipariş sayfalama">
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
</body>
</html>
