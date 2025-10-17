<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Yönetimi - Ticaret Admin</title>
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
        
        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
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
                    <p class="mb-0 opacity-75">Ürün Yönetimi</p>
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
                    <a class="nav-link active" href="/admin/products">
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
                            <i class="bi bi-box"></i>
                        </div>
                        <div class="stats-number">100</div>
                        <div class="stats-label">Toplam Ürün</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon orange">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stats-number">85</div>
                        <div class="stats-label">Aktif Ürün</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon blue">
                            <i class="bi bi-eye"></i>
                        </div>
                        <div class="stats-number">2,450</div>
                        <div class="stats-label">Görüntülenme</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon green">
                            <i class="bi bi-cart-plus"></i>
                        </div>
                        <div class="stats-number">156</div>
                        <div class="stats-label">Satış</div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Ürün Yönetimi</h4>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>
                                Yeni Ürün
                            </button>
                            <button class="btn btn-outline-primary">
                                <i class="bi bi-download me-1"></i>
                                Excel İndir
                            </button>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" class="search-box" placeholder="Ürün ara...">
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Kategoriler</option>
                                <option>Kadın</option>
                                <option>Erkek</option>
                                <option>Elektronik</option>
                                <option>Ev & Mobilya</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Durumlar</option>
                                <option>Aktif</option>
                                <option>Pasif</option>
                                <option>Stokta Yok</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="filter-select">
                                <option>Tüm Satıcılar</option>
                                <option>TechStore</option>
                                <option>FashionHub</option>
                                <option>HomeDecor</option>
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

            <!-- Products Table -->
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Kategori</th>
                                    <th>Satıcı</th>
                                    <th>Fiyat</th>
                                    <th>Stok</th>
                                    <th>Durum</th>
                                    <th>Görüntülenme</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=200&h=200&fit=crop" alt="iPhone 15 Pro" class="product-image me-3">
                                            <div>
                                                <strong>iPhone 15 Pro</strong>
                                                <br>
                                                <small class="text-muted">Apple iPhone 15 Pro 128GB</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Elektronik > Telefon</td>
                                    <td>TechStore</td>
                                    <td><strong>₺45,999</strong></td>
                                    <td>25</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>450</td>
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
                                            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=200&h=200&fit=crop" alt="Kadın Elbise" class="product-image me-3">
                                            <div>
                                                <strong>Kadın Elbise</strong>
                                                <br>
                                                <small class="text-muted">Yazlık Kadın Elbise</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Kadın > Giyim</td>
                                    <td>FashionHub</td>
                                    <td><strong>₺299</strong></td>
                                    <td>50</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>320</td>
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
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=200&h=200&fit=crop" alt="Erkek Gömlek" class="product-image me-3">
                                            <div>
                                                <strong>Erkek Gömlek</strong>
                                                <br>
                                                <small class="text-muted">Klasik Erkek Gömlek</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Erkek > Giyim</td>
                                    <td>FashionHub</td>
                                    <td><strong>₺199</strong></td>
                                    <td>0</td>
                                    <td><span class="badge badge-danger">Stokta Yok</span></td>
                                    <td>180</td>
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
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=200&h=200&fit=crop" alt="Samsung Galaxy S24" class="product-image me-3">
                                            <div>
                                                <strong>Samsung Galaxy S24</strong>
                                                <br>
                                                <small class="text-muted">Samsung Galaxy S24 256GB</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Elektronik > Telefon</td>
                                    <td>TechStore</td>
                                    <td><strong>₺38,999</strong></td>
                                    <td>15</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>380</td>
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
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=200&h=200&fit=crop" alt="Koltuk Takımı" class="product-image me-3">
                                            <div>
                                                <strong>Koltuk Takımı</strong>
                                                <br>
                                                <small class="text-muted">3+2+1 Koltuk Takımı</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Ev & Mobilya > Oturma</td>
                                    <td>HomeDecor</td>
                                    <td><strong>₺12,999</strong></td>
                                    <td>8</td>
                                    <td><span class="badge badge-warning">Az Stok</span></td>
                                    <td>220</td>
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
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=200&h=200&fit=crop" alt="Bebek Bezi" class="product-image me-3">
                                            <div>
                                                <strong>Bebek Bezi</strong>
                                                <br>
                                                <small class="text-muted">4 Numara Bebek Bezi</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Anne & Çocuk > Bebek</td>
                                    <td>BabyStore</td>
                                    <td><strong>₺89</strong></td>
                                    <td>100</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>150</td>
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
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Toplam 100 üründen 1-10 arası gösteriliyor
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


