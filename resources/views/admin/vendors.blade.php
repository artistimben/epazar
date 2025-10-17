<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satıcı Yönetimi - Ticaret Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-purple: #8B5CF6;
            --primary-orange: #F97316;
            --primary-blue: #3B82F6;
            --primary-green: #10B981;
            --dark-bg: #1F2937;
            --light-bg: #F9FAFB;
            --border-color: #E5E7EB;
            --text-primary: #111827;
            --text-secondary: #6B7280;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-primary);
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--primary-blue) 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .admin-nav {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 15px 0;
        }
        
        .admin-nav .nav-link {
            color: var(--text-primary);
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .admin-nav .nav-link:hover,
        .admin-nav .nav-link.active {
            background: var(--primary-purple);
            color: white;
        }
        
        .admin-content {
            padding: 30px 0;
        }
        
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-2px);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-bottom: 15px;
        }
        
        .stats-icon.purple { background: var(--primary-purple); }
        .stats-icon.orange { background: var(--primary-orange); }
        .stats-icon.blue { background: var(--primary-blue); }
        .stats-icon.green { background: var(--primary-green); }
        
        .stats-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        
        .stats-label {
            color: var(--text-secondary);
            font-size: 14px;
        }
        
        .vendor-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .vendor-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .vendor-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .vendor-logo {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-right: 15px;
        }
        
        .vendor-info h5 {
            margin: 0;
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .vendor-info p {
            margin: 0;
            color: var(--text-secondary);
            font-size: 14px;
        }
        
        .vendor-stats {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-item .number {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-purple);
        }
        
        .stat-item .label {
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .btn-primary {
            background: var(--primary-purple);
            border-color: var(--primary-purple);
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            transform: translateY(-1px);
        }
        
        .btn-outline-primary {
            color: var(--primary-purple);
            border-color: var(--primary-purple);
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-purple);
            border-color: var(--primary-purple);
            color: white;
        }
        
        .table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .table thead th {
            background: var(--light-bg);
            border: none;
            font-weight: 600;
            color: var(--text-primary);
            padding: 15px;
        }
        
        .table tbody td {
            border: none;
            padding: 15px;
            vertical-align: middle;
        }
        
        .table tbody tr {
            border-bottom: 1px solid #f0f0f0;
        }
        
        .table tbody tr:last-child {
            border-bottom: none;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge-success {
            background: var(--primary-green);
            color: white;
        }
        
        .badge-warning {
            background: var(--primary-orange);
            color: white;
        }
        
        .badge-info {
            background: var(--primary-blue);
            color: white;
        }
        
        .badge-danger {
            background: #EF4444;
            color: white;
        }
        
        .search-box {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 15px;
            width: 100%;
            transition: border-color 0.3s ease;
        }
        
        .search-box:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }
        
        .filter-select {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 15px;
            transition: border-color 0.3s ease;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-0">
                        <i class="bi bi-shop-window me-2"></i>
                        Ticaret Admin Panel
                    </h2>
                    <p class="mb-0 opacity-75">Satıcı Yönetimi</p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="d-flex align-items-center justify-content-end gap-3">
                        <span class="opacity-75">Hoş geldiniz, <?= $_SESSION['admin_username'] ?? 'Admin' ?></span>
                        <a href="/admin/logout" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Çıkış
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Admin Navigation -->
    <nav class="admin-nav">
        <div class="container">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link" href="/admin">
                        <i class="bi bi-speedometer2 me-1"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/categories">
                        <i class="bi bi-tags me-1"></i>
                        Kategoriler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/products">
                        <i class="bi bi-box me-1"></i>
                        Ürünler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/orders">
                        <i class="bi bi-cart-check me-1"></i>
                        Siparişler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/admin/vendors">
                        <i class="bi bi-people me-1"></i>
                        Satıcılar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/users">
                        <i class="bi bi-person-lines-fill me-1"></i>
                        Kullanıcılar
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Admin Content -->
    <div class="admin-content">
        <div class="container">
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon purple">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stats-number">10</div>
                        <div class="stats-label">Toplam Satıcı</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon orange">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stats-number">8</div>
                        <div class="stats-label">Aktif Satıcı</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon blue">
                            <i class="bi bi-box"></i>
                        </div>
                        <div class="stats-number">1,250</div>
                        <div class="stats-label">Toplam Ürün</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon green">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <div class="stats-number">₺2.5M</div>
                        <div class="stats-label">Toplam Satış</div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Satıcı Yönetimi</h4>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>
                                Yeni Satıcı
                            </button>
                            <button class="btn btn-outline-primary">
                                <i class="bi bi-download me-1"></i>
                                Excel İndir
                            </button>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" class="search-box" placeholder="Satıcı ara...">
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Durumlar</option>
                                <option>Aktif</option>
                                <option>Pasif</option>
                                <option>Beklemede</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Kategoriler</option>
                                <option>Elektronik</option>
                                <option>Moda</option>
                                <option>Ev & Mobilya</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Şehirler</option>
                                <option>İstanbul</option>
                                <option>Ankara</option>
                                <option>İzmir</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-primary w-100">
                                <i class="bi bi-search me-1"></i>
                                Filtrele
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vendors Grid -->
            <div class="row mb-4">
                <!-- TechStore -->
                <div class="col-md-6 col-lg-4">
                    <div class="vendor-card">
                        <div class="vendor-header">
                            <div class="vendor-logo">
                                <i class="bi bi-laptop"></i>
                            </div>
                            <div class="vendor-info">
                                <h5>TechStore</h5>
                                <p>Elektronik ve Teknoloji</p>
                            </div>
                        </div>
                        <div class="vendor-stats">
                            <div class="stat-item">
                                <div class="number">45</div>
                                <div class="label">Ürün</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">156</div>
                                <div class="label">Sipariş</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">₺850K</div>
                                <div class="label">Satış</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge badge-success">Aktif</span>
                        </div>
                    </div>
                </div>

                <!-- FashionHub -->
                <div class="col-md-6 col-lg-4">
                    <div class="vendor-card">
                        <div class="vendor-header">
                            <div class="vendor-logo">
                                <i class="bi bi-person-dress"></i>
                            </div>
                            <div class="vendor-info">
                                <h5>FashionHub</h5>
                                <p>Moda ve Giyim</p>
                            </div>
                        </div>
                        <div class="vendor-stats">
                            <div class="stat-item">
                                <div class="number">120</div>
                                <div class="label">Ürün</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">89</div>
                                <div class="label">Sipariş</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">₺420K</div>
                                <div class="label">Satış</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge badge-success">Aktif</span>
                        </div>
                    </div>
                </div>

                <!-- HomeDecor -->
                <div class="col-md-6 col-lg-4">
                    <div class="vendor-card">
                        <div class="vendor-header">
                            <div class="vendor-logo">
                                <i class="bi bi-house"></i>
                            </div>
                            <div class="vendor-info">
                                <h5>HomeDecor</h5>
                                <p>Ev ve Mobilya</p>
                            </div>
                        </div>
                        <div class="vendor-stats">
                            <div class="stat-item">
                                <div class="number">78</div>
                                <div class="label">Ürün</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">45</div>
                                <div class="label">Sipariş</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">₺680K</div>
                                <div class="label">Satış</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge badge-success">Aktif</span>
                        </div>
                    </div>
                </div>

                <!-- BabyStore -->
                <div class="col-md-6 col-lg-4">
                    <div class="vendor-card">
                        <div class="vendor-header">
                            <div class="vendor-logo">
                                <i class="bi bi-baby-carriage"></i>
                            </div>
                            <div class="vendor-info">
                                <h5>BabyStore</h5>
                                <p>Bebek ve Çocuk</p>
                            </div>
                        </div>
                        <div class="vendor-stats">
                            <div class="stat-item">
                                <div class="number">95</div>
                                <div class="label">Ürün</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">67</div>
                                <div class="label">Sipariş</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">₺320K</div>
                                <div class="label">Satış</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge badge-success">Aktif</span>
                        </div>
                    </div>
                </div>

                <!-- SportsWorld -->
                <div class="col-md-6 col-lg-4">
                    <div class="vendor-card">
                        <div class="vendor-header">
                            <div class="vendor-logo">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <div class="vendor-info">
                                <h5>SportsWorld</h5>
                                <p>Spor ve Outdoor</p>
                            </div>
                        </div>
                        <div class="vendor-stats">
                            <div class="stat-item">
                                <div class="number">62</div>
                                <div class="label">Ürün</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">34</div>
                                <div class="label">Sipariş</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">₺180K</div>
                                <div class="label">Satış</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge badge-warning">Beklemede</span>
                        </div>
                    </div>
                </div>

                <!-- BookStore -->
                <div class="col-md-6 col-lg-4">
                    <div class="vendor-card">
                        <div class="vendor-header">
                            <div class="vendor-logo">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="vendor-info">
                                <h5>BookStore</h5>
                                <p>Kitap ve Kırtasiye</p>
                            </div>
                        </div>
                        <div class="vendor-stats">
                            <div class="stat-item">
                                <div class="number">0</div>
                                <div class="label">Ürün</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">0</div>
                                <div class="label">Sipariş</div>
                            </div>
                            <div class="stat-item">
                                <div class="number">₺0</div>
                                <div class="label">Satış</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="badge badge-danger">Pasif</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Table -->
            <div class="row">
                <div class="col-md-12">
                    <h5 class="mb-3">Detaylı Satıcı Listesi</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Satıcı</th>
                                    <th>Kategori</th>
                                    <th>Ürün Sayısı</th>
                                    <th>Sipariş Sayısı</th>
                                    <th>Toplam Satış</th>
                                    <th>Durum</th>
                                    <th>Kayıt Tarihi</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="vendor-logo me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                <i class="bi bi-laptop"></i>
                                            </div>
                                            <div>
                                                <strong>TechStore</strong>
                                                <br>
                                                <small class="text-muted">techstore@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Elektronik</td>
                                    <td>45</td>
                                    <td>156</td>
                                    <td><strong>₺850,000</strong></td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>15.03.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="vendor-logo me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                <i class="bi bi-person-dress"></i>
                                            </div>
                                            <div>
                                                <strong>FashionHub</strong>
                                                <br>
                                                <small class="text-muted">fashionhub@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Moda</td>
                                    <td>120</td>
                                    <td>89</td>
                                    <td><strong>₺420,000</strong></td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>22.03.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="vendor-logo me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                <i class="bi bi-house"></i>
                                            </div>
                                            <div>
                                                <strong>HomeDecor</strong>
                                                <br>
                                                <small class="text-muted">homedecor@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Ev & Mobilya</td>
                                    <td>78</td>
                                    <td>45</td>
                                    <td><strong>₺680,000</strong></td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>08.04.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="vendor-logo me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                <i class="bi bi-baby-carriage"></i>
                                            </div>
                                            <div>
                                                <strong>BabyStore</strong>
                                                <br>
                                                <small class="text-muted">babystore@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Anne & Çocuk</td>
                                    <td>95</td>
                                    <td>67</td>
                                    <td><strong>₺320,000</strong></td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>12.04.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="vendor-logo me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                <i class="bi bi-trophy"></i>
                                            </div>
                                            <div>
                                                <strong>SportsWorld</strong>
                                                <br>
                                                <small class="text-muted">sportsworld@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Spor & Outdoor</td>
                                    <td>62</td>
                                    <td>34</td>
                                    <td><strong>₺180,000</strong></td>
                                    <td><span class="badge badge-warning">Beklemede</span></td>
                                    <td>25.05.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="vendor-logo me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                <i class="bi bi-book"></i>
                                            </div>
                                            <div>
                                                <strong>BookStore</strong>
                                                <br>
                                                <small class="text-muted">bookstore@email.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Kitap & Kırtasiye</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td><strong>₺0</strong></td>
                                    <td><span class="badge badge-danger">Pasif</span></td>
                                    <td>30.06.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


