<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Yönetimi - Ticaret Admin</title>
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
        
        .badge-secondary {
            background: #6B7280;
            color: white;
        }
        
        .order-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
                    <p class="mb-0 opacity-75">Sipariş Yönetimi</p>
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
                    <a class="nav-link active" href="/admin/orders">
                        <i class="bi bi-cart-check me-1"></i>
                        Siparişler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/vendors">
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
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <div class="stats-number">156</div>
                        <div class="stats-label">Toplam Sipariş</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon orange">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="stats-number">23</div>
                        <div class="stats-label">Bekleyen Sipariş</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon blue">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div class="stats-number">45</div>
                        <div class="stats-label">Kargoda</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stats-number">88</div>
                        <div class="stats-label">Tamamlanan</div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Sipariş Yönetimi</h4>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">
                                <i class="bi bi-download me-1"></i>
                                Excel İndir
                            </button>
                            <button class="btn btn-outline-primary">
                                <i class="bi bi-printer me-1"></i>
                                Yazdır
                            </button>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <input type="text" class="search-box" placeholder="Sipariş ara...">
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Durumlar</option>
                                <option>Bekliyor</option>
                                <option>Hazırlanıyor</option>
                                <option>Kargoda</option>
                                <option>Teslim Edildi</option>
                                <option>İptal Edildi</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Ödeme Durumları</option>
                                <option>Ödendi</option>
                                <option>Bekliyor</option>
                                <option>İade Edildi</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" class="filter-select" placeholder="Tarih Seç">
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Satıcılar</option>
                                <option>TechStore</option>
                                <option>FashionHub</option>
                                <option>HomeDecor</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button class="btn btn-outline-primary w-100">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Sipariş No</th>
                                    <th>Müşteri</th>
                                    <th>Ürünler</th>
                                    <th>Satıcı</th>
                                    <th>Tutar</th>
                                    <th>Durum</th>
                                    <th>Ödeme</th>
                                    <th>Tarih</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>#ORD-2024-001</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Ahmet Yılmaz</strong>
                                            <br>
                                            <small class="text-muted">ahmet@email.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>iPhone 15 Pro</strong>
                                            <br>
                                            <small class="text-muted">Adet: 1</small>
                                        </div>
                                    </td>
                                    <td>TechStore</td>
                                    <td><strong>₺45,999</strong></td>
                                    <td>
                                        <span class="badge badge-warning order-status">
                                            <i class="bi bi-clock"></i>
                                            Hazırlanıyor
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <i class="bi bi-check-circle"></i>
                                            Ödendi
                                        </span>
                                    </td>
                                    <td>01.10.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>#ORD-2024-002</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Ayşe Demir</strong>
                                            <br>
                                            <small class="text-muted">ayse@email.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Kadın Elbise</strong>
                                            <br>
                                            <small class="text-muted">Adet: 2</small>
                                        </div>
                                    </td>
                                    <td>FashionHub</td>
                                    <td><strong>₺598</strong></td>
                                    <td>
                                        <span class="badge badge-info order-status">
                                            <i class="bi bi-truck"></i>
                                            Kargoda
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <i class="bi bi-check-circle"></i>
                                            Ödendi
                                        </span>
                                    </td>
                                    <td>30.09.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>#ORD-2024-003</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Mehmet Kaya</strong>
                                            <br>
                                            <small class="text-muted">mehmet@email.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Samsung Galaxy S24</strong>
                                            <br>
                                            <small class="text-muted">Adet: 1</small>
                                        </div>
                                    </td>
                                    <td>TechStore</td>
                                    <td><strong>₺38,999</strong></td>
                                    <td>
                                        <span class="badge badge-success order-status">
                                            <i class="bi bi-check-circle"></i>
                                            Teslim Edildi
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <i class="bi bi-check-circle"></i>
                                            Ödendi
                                        </span>
                                    </td>
                                    <td>28.09.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>#ORD-2024-004</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Fatma Öz</strong>
                                            <br>
                                            <small class="text-muted">fatma@email.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Koltuk Takımı</strong>
                                            <br>
                                            <small class="text-muted">Adet: 1</small>
                                        </div>
                                    </td>
                                    <td>HomeDecor</td>
                                    <td><strong>₺12,999</strong></td>
                                    <td>
                                        <span class="badge badge-warning order-status">
                                            <i class="bi bi-clock"></i>
                                            Bekliyor
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-warning">
                                            <i class="bi bi-clock"></i>
                                            Bekliyor
                                        </span>
                                    </td>
                                    <td>01.10.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>#ORD-2024-005</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Ali Veli</strong>
                                            <br>
                                            <small class="text-muted">ali@email.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Bebek Bezi</strong>
                                            <br>
                                            <small class="text-muted">Adet: 5</small>
                                        </div>
                                    </td>
                                    <td>BabyStore</td>
                                    <td><strong>₺445</strong></td>
                                    <td>
                                        <span class="badge badge-danger order-status">
                                            <i class="bi bi-x-circle"></i>
                                            İptal Edildi
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-danger">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            İade Edildi
                                        </span>
                                    </td>
                                    <td>29.09.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>#ORD-2024-006</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Zeynep Arslan</strong>
                                            <br>
                                            <small class="text-muted">zeynep@email.com</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>Erkek Gömlek</strong>
                                            <br>
                                            <small class="text-muted">Adet: 3</small>
                                        </div>
                                    </td>
                                    <td>FashionHub</td>
                                    <td><strong>₺597</strong></td>
                                    <td>
                                        <span class="badge badge-info order-status">
                                            <i class="bi bi-truck"></i>
                                            Kargoda
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <i class="bi bi-check-circle"></i>
                                            Ödendi
                                        </span>
                                    </td>
                                    <td>30.09.2024</td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Toplam 156 siparişten 1-10 arası gösteriliyor
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


