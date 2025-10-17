<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gelir Raporları - <?= $_SESSION['vendor_store_name'] ?></title>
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
        
        .revenue-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .revenue-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .revenue-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }
        
        .revenue-icon.primary { background: linear-gradient(135deg, var(--vendor-primary) 0%, var(--vendor-dark) 100%); }
        .revenue-icon.orange { background: linear-gradient(135deg, var(--vendor-orange) 0%, #e55a00 100%); }
        .revenue-icon.blue { background: linear-gradient(135deg, var(--vendor-blue) 0%, #0056b3 100%); }
        .revenue-icon.gray { background: linear-gradient(135deg, #6c757d 0%, #495057 100%); }
        
        .revenue-number {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .revenue-label {
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .revenue-change {
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }
        
        .revenue-change.positive {
            color: var(--vendor-primary);
        }
        
        .revenue-change.negative {
            color: #dc3545;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .chart-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
        }
        
        .period-selector {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
            margin-bottom: 2rem;
        }
        
        .period-btn {
            background: transparent;
            border: 2px solid #e9ecef;
            color: #666;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .period-btn:hover, .period-btn.active {
            background: var(--vendor-primary);
            border-color: var(--vendor-primary);
            color: white;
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
        
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #e9ecef;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: #333;
            padding: 1rem 0.75rem;
        }
        
        .table td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-badge.success {
            background: #d4edda;
            color: #155724;
        }
        
        .status-badge.warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-badge.danger {
            background: #f8d7da;
            color: #721c24;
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
                        <a class="nav-link" href="/vendor/orders">
                            <i class="bi bi-cart-check me-2"></i>Siparişler
                        </a>
                        <a class="nav-link active" href="/vendor/revenue">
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
                        <h1 class="page-title">Gelir Raporları</h1>
                        <p class="page-subtitle">Satış performansınızı analiz edin, gelir trendlerini takip edin ve finansal raporlarınızı görüntüleyin.</p>
                    </div>

                    <!-- Period Selector -->
                    <div class="period-selector">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="me-3 fw-bold">Dönem:</span>
                            <button class="period-btn active">Bu Ay</button>
                            <button class="period-btn">Geçen Ay</button>
                            <button class="period-btn">Son 3 Ay</button>
                            <button class="period-btn">Son 6 Ay</button>
                            <button class="period-btn">Bu Yıl</button>
                            <div class="ms-auto">
                                <input type="date" class="form-control d-inline-block" style="width: auto;">
                                <span class="mx-2">-</span>
                                <input type="date" class="form-control d-inline-block" style="width: auto;">
                                <button class="btn-vendor ms-2">
                                    <i class="bi bi-calendar me-1"></i>Özel Dönem
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Revenue Stats -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="revenue-card">
                                <div class="revenue-icon primary">
                                    <i class="bi bi-currency-dollar"></i>
                                </div>
                                <div class="revenue-number">₺45,230</div>
                                <div class="revenue-label">Toplam Gelir</div>
                                <div class="revenue-change positive">
                                    <i class="bi bi-arrow-up me-1"></i>+12.5% (geçen aya göre)
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="revenue-card">
                                <div class="revenue-icon orange">
                                    <i class="bi bi-cart-check"></i>
                                </div>
                                <div class="revenue-number">127</div>
                                <div class="revenue-label">Toplam Sipariş</div>
                                <div class="revenue-change positive">
                                    <i class="bi bi-arrow-up me-1"></i>+8.2% (geçen aya göre)
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="revenue-card">
                                <div class="revenue-icon blue">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <div class="revenue-number">₺356</div>
                                <div class="revenue-label">Ortalama Sipariş Değeri</div>
                                <div class="revenue-change positive">
                                    <i class="bi bi-arrow-up me-1"></i>+4.1% (geçen aya göre)
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="revenue-card">
                                <div class="revenue-icon gray">
                                    <i class="bi bi-percent"></i>
                                </div>
                                <div class="revenue-number">%15.2</div>
                                <div class="revenue-label">Komisyon Oranı</div>
                                <div class="revenue-change negative">
                                    <i class="bi bi-arrow-down me-1"></i>-0.3% (geçen aya göre)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts -->
                    <div class="row mb-4">
                        <div class="col-lg-8">
                            <div class="chart-container">
                                <h5 class="chart-title">Gelir Trendi (Son 30 Gün)</h5>
                                <canvas id="revenueChart" height="100"></canvas>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="chart-container">
                                <h5 class="chart-title">Kategori Bazlı Gelir</h5>
                                <canvas id="categoryRevenueChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top Products -->
                    <div class="chart-container">
                        <h5 class="chart-title">En Çok Satan Ürünler</h5>
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Ürün</th>
                                        <th>Satış Adedi</th>
                                        <th>Gelir</th>
                                        <th>Durum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=40&h=40&fit=crop" 
                                                     alt="Samsung Galaxy S24 Ultra" class="rounded me-3">
                                                <div>
                                                    <div class="fw-bold">Samsung Galaxy S24 Ultra</div>
                                                    <small class="text-muted">SKU: SGS24U256</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-primary">15 adet</span></td>
                                        <td class="fw-bold text-success">₺689,985</td>
                                        <td><span class="status-badge success">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=40&h=40&fit=crop" 
                                                     alt="Nike Air Max 270" class="rounded me-3">
                                                <div>
                                                    <div class="fw-bold">Nike Air Max 270</div>
                                                    <small class="text-muted">SKU: NAM270M</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-primary">12 adet</span></td>
                                        <td class="fw-bold text-success">₺29,988</td>
                                        <td><span class="status-badge success">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?w=40&h=40&fit=crop" 
                                                     alt="Adidas Ultraboost 22" class="rounded me-3">
                                                <div>
                                                    <div class="fw-bold">Adidas Ultraboost 22</div>
                                                    <small class="text-muted">SKU: AUB22W</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-primary">8 adet</span></td>
                                        <td class="fw-bold text-success">₺26,392</td>
                                        <td><span class="status-badge success">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=40&h=40&fit=crop" 
                                                     alt="Sony WH-1000XM5" class="rounded me-3">
                                                <div>
                                                    <div class="fw-bold">Sony WH-1000XM5</div>
                                                    <small class="text-muted">SKU: SW1000XM5</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-primary">5 adet</span></td>
                                        <td class="fw-bold text-success">₺44,995</td>
                                        <td><span class="status-badge warning">Stokta Az</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Export Options -->
                    <div class="chart-container">
                        <h5 class="chart-title">Rapor İndirme</h5>
                        <div class="d-flex gap-2">
                            <button class="btn-vendor">
                                <i class="bi bi-file-excel me-2"></i>Excel İndir
                            </button>
                            <button class="btn-vendor">
                                <i class="bi bi-file-pdf me-2"></i>PDF İndir
                            </button>
                            <button class="btn-vendor">
                                <i class="bi bi-envelope me-2"></i>E-posta Gönder
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['1 Mar', '5 Mar', '10 Mar', '15 Mar', '20 Mar', '25 Mar', '30 Mar'],
                datasets: [{
                    label: 'Günlük Gelir (₺)',
                    data: [1200, 1900, 3000, 5000, 2000, 3000, 4500],
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Category Revenue Chart
        const categoryRevenueCtx = document.getElementById('categoryRevenueChart').getContext('2d');
        new Chart(categoryRevenueCtx, {
            type: 'doughnut',
            data: {
                labels: ['Elektronik', 'Giyim', 'Ayakkabı', 'Aksesuar'],
                datasets: [{
                    data: [45, 25, 20, 10],
                    backgroundColor: ['#28a745', '#fd7e14', '#007bff', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Period selector
        document.querySelectorAll('.period-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.period-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
