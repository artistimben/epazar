<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Boztech Müşteri Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --trendyol-primary: #f27a1a;
            --trendyol-dark: #e55a00;
            --trendyol-light: #fff8f3;
            --trendyol-gray: #f5f5f5;
            --trendyol-border: #e0e0e0;
            --trendyol-text: #333333;
            --trendyol-text-light: #666666;
            --trendyol-success: #00c851;
            --trendyol-warning: #ffbb33;
            --trendyol-danger: #ff4444;
            --trendyol-info: #33b5e5;
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #fafafa;
            margin: 0;
            padding: 0;
            color: var(--trendyol-text);
            line-height: 1.6;
        }
        
        /* Header */
        .header {
            background: #ffffff;
            border-bottom: 1px solid var(--trendyol-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            height: 64px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: 700;
            color: var(--trendyol-primary);
            text-decoration: none;
        }
        
        .logo:hover {
            color: var(--trendyol-dark);
            text-decoration: none;
        }
        
        .logo i {
            margin-right: 8px;
            font-size: 24px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            background: var(--trendyol-light);
            color: var(--trendyol-text);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .user-info:hover {
            background: var(--trendyol-primary);
            color: white;
            text-decoration: none;
        }
        
        /* Layout */
        .layout-container {
            display: flex;
            min-height: calc(100vh - 64px);
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 1px solid var(--trendyol-border);
            position: sticky;
            top: 64px;
            height: calc(100vh - 64px);
            overflow-y: auto;
            padding: 16px 0;
        }
        
        .sidebar-section {
            margin-bottom: 24px;
        }
        
        .sidebar-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--trendyol-text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0 20px 8px;
            margin-bottom: 8px;
        }
        
        .sidebar-item {
            display: block;
            padding: 12px 20px;
            color: var(--trendyol-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            position: relative;
        }
        
        .sidebar-item:hover {
            background: var(--trendyol-light);
            color: var(--trendyol-primary);
            text-decoration: none;
        }
        
        .sidebar-item.active {
            background: var(--trendyol-light);
            color: var(--trendyol-primary);
            border-left-color: var(--trendyol-primary);
            font-weight: 600;
        }
        
        .sidebar-item i {
            width: 20px;
            margin-right: 12px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 24px;
            background: #fafafa;
            min-height: calc(100vh - 64px);
        }
        
        .page-header {
            margin-bottom: 24px;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--trendyol-text);
            margin: 0 0 8px 0;
        }
        
        .page-subtitle {
            font-size: 16px;
            color: var(--trendyol-text-light);
            margin: 0;
        }
        
        /* Cards */
        .card {
            background: #ffffff;
            border: 1px solid var(--trendyol-border);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: all 0.2s ease;
        }
        
        .card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--trendyol-border);
            background: #ffffff;
            border-radius: 12px 12px 0 0;
        }
        
        .card-body {
            padding: 24px;
        }
        
        /* Buttons */
        .btn-trendyol {
            background: var(--trendyol-primary);
            border: 1px solid var(--trendyol-primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-trendyol:hover {
            background: var(--trendyol-dark);
            border-color: var(--trendyol-dark);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(242, 122, 26, 0.3);
        }
        
        .btn-outline-trendyol {
            background: transparent;
            border: 1px solid var(--trendyol-primary);
            color: var(--trendyol-primary);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-outline-trendyol:hover {
            background: var(--trendyol-primary);
            color: white;
            text-decoration: none;
        }
        
        /* Alerts */
        .alert {
            border: none;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #e8f5e8;
            color: #2e7d32;
        }
        
        .alert-danger {
            background: #ffebee;
            color: #c62828;
        }
        
        .alert-warning {
            background: #fff8e1;
            color: #f57c00;
        }
        
        .alert-info {
            background: #e3f2fd;
            color: #1565c0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: fixed;
                top: 64px;
                left: -100%;
                z-index: 999;
                transition: left 0.3s ease;
            }
            
            .sidebar.open {
                left: 0;
            }
            
            .main-content {
                padding: 16px;
            }
            
            .page-title {
                font-size: 24px;
            }
        }
        
        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: var(--trendyol-text);
            padding: 8px;
            border-radius: 4px;
        }
        
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }
        
        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 64px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
    </style>
    @yield('styles')
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <a href="{{ route('customer.dashboard') }}" class="logo">
                <i class="bi bi-person-circle"></i>
                Boztech Müşteri Paneli
            </a>
            <div class="user-menu">
                <a href="{{ route('home') }}" class="user-info">
                    <i class="bi bi-house"></i>
                    <span>Ana Sayfa</span>
                </a>
                <div class="dropdown">
                    <a href="#" class="user-info" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('customer.profile') }}"><i class="bi bi-gear me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('customer.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i>Çıkış Yap
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- Layout Container -->
    <div class="layout-container">
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
        
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Hesabım</div>
                <a href="{{ route('customer.dashboard') }}" class="sidebar-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
                <a href="{{ route('customer.orders') }}" class="sidebar-item {{ request()->routeIs('customer.orders') ? 'active' : '' }}">
                    <i class="bi bi-bag-check"></i>
                    Siparişlerim
                </a>
                <a href="{{ route('customer.profile') }}" class="sidebar-item {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                    <i class="bi bi-person"></i>
                    Profilim
                </a>
                <a href="{{ route('customer.addresses') }}" class="sidebar-item {{ request()->routeIs('customer.addresses') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt"></i>
                    Adreslerim
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Ödeme & Finans</div>
                <a href="{{ route('customer.credit-cards') }}" class="sidebar-item {{ request()->routeIs('customer.credit-cards') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    Kredi Kartlarım
                </a>
                <a href="{{ route('customer.credits') }}" class="sidebar-item {{ request()->routeIs('customer.credits') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    Kredi Bakiyem
                </a>
                <a href="{{ route('customer.coupons') }}" class="sidebar-item {{ request()->routeIs('customer.coupons') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated"></i>
                    Kuponlarım
                </a>
                <a href="{{ route('customer.payment-history') }}" class="sidebar-item {{ request()->routeIs('customer.payment-history') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    Ödeme Geçmişi
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Siparişler</div>
                <a href="{{ route('customer.reorder') }}" class="sidebar-item {{ request()->routeIs('customer.reorder') ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i>
                    Tekrar Sipariş
                </a>
                <a href="{{ route('customer.order-history') }}" class="sidebar-item {{ request()->routeIs('customer.order-history') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    Sipariş Geçmişi
                </a>
                <a href="{{ route('customer.returns') }}" class="sidebar-item {{ request()->routeIs('customer.returns') ? 'active' : '' }}">
                    <i class="bi bi-arrow-return-left"></i>
                    İptal/İade
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Alışveriş</div>
                <a href="{{ route('customer.favorites') }}" class="sidebar-item {{ request()->routeIs('customer.favorites') ? 'active' : '' }}">
                    <i class="bi bi-heart"></i>
                    Favorilerim
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Güvenlik & Hesap</div>
                <a href="{{ route('customer.password') }}" class="sidebar-item {{ request()->routeIs('customer.password') ? 'active' : '' }}">
                    <i class="bi bi-key"></i>
                    Şifre Değiştir
                </a>
                <a href="{{ route('customer.sessions') }}" class="sidebar-item {{ request()->routeIs('customer.sessions') ? 'active' : '' }}">
                    <i class="bi bi-device-hdd"></i>
                    Oturumlarım
                </a>
                <a href="{{ route('customer.activity') }}" class="sidebar-item {{ request()->routeIs('customer.activity') ? 'active' : '' }}">
                    <i class="bi bi-list-check"></i>
                    Hesap Geçmişi
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Puan & Ödül</div>
                <a href="{{ route('customer.elite') }}" class="sidebar-item {{ request()->routeIs('customer.elite') ? 'active' : '' }}">
                    <i class="bi bi-trophy"></i>
                    Elite Üyelik
                </a>
                <a href="{{ route('customer.points-history') }}" class="sidebar-item {{ request()->routeIs('customer.points-history') ? 'active' : '' }}">
                    <i class="bi bi-star"></i>
                    Puan Geçmişi
                </a>
                <a href="{{ route('customer.lottery') }}" class="sidebar-item {{ request()->routeIs('customer.lottery') ? 'active' : '' }}">
                    <i class="bi bi-gift"></i>
                    Çekilişler
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Sosyal</div>
                <a href="{{ route('customer.follows') }}" class="sidebar-item {{ request()->routeIs('customer.follows') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i>
                    Takip Ettiklerim
                </a>
                <a href="{{ route('customer.reviews') }}" class="sidebar-item {{ request()->routeIs('customer.reviews') ? 'active' : '' }}">
                    <i class="bi bi-star"></i>
                    Değerlendirmelerim
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Destek & Bilgi</div>
                <a href="{{ route('customer.notifications') }}" class="sidebar-item {{ request()->routeIs('customer.notifications') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    Bildirimler
                </a>
                <a href="{{ route('customer.announcements') }}" class="sidebar-item {{ request()->routeIs('customer.announcements') ? 'active' : '' }}">
                    <i class="bi bi-megaphone"></i>
                    Duyurular
                </a>
                <a href="{{ route('customer.help') }}" class="sidebar-item {{ request()->routeIs('customer.help') ? 'active' : '' }}">
                    <i class="bi bi-question-circle"></i>
                    Yardım Merkezi
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Analitik</div>
                <a href="{{ route('customer.statistics') }}" class="sidebar-item {{ request()->routeIs('customer.statistics') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i>
                    İstatistiklerim
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <p class="page-subtitle">@yield('page-subtitle', 'Müşteri paneline hoş geldiniz')</p>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Content -->
            @yield('customer_content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) && 
                sidebar.classList.contains('open')) {
                closeSidebar();
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
    </script>
    @yield('scripts')
</body>
</html>