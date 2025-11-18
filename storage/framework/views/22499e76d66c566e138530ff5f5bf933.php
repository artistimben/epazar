<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - Boztech Satıcı Paneli</title>
    
    <!-- Merkezi Tema Sistemi -->
    <?php echo $__env->make('partials.theme-variables', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style id="vendor-theme-override">
        :root {
            --brand-primary: var(--theme-primary);
            --brand-dark: var(--theme-primary);
            --brand-light: var(--theme-primary-light);
            --brand-gray: #f5f5f5;
            --brand-border: #e0e0e0;
            --brand-text: #333333;
            --brand-text-light: #666666;
            --brand-success: var(--theme-success);
            --brand-warning: var(--theme-warning);
            --brand-danger: var(--theme-danger);
            --brand-info: var(--theme-accent);
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #fafafa;
            margin: 0;
            padding: 0;
            color: var(--brand-text);
            line-height: 1.6;
        }
        
        /* Header */
        .header {
            background: #ffffff;
            border-bottom: 1px solid var(--brand-border);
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
        
        .header-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
            margin: 0 24px;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 8px 16px;
            color: var(--brand-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        
        .nav-item:hover {
            background: var(--brand-light);
            color: var(--brand-primary);
            text-decoration: none;
        }
        
        .nav-item.active {
            background: var(--brand-primary);
            color: white;
        }
        
        .nav-item i {
            margin-right: 6px;
            font-size: 16px;
        }
        
        .nav-dropdown {
            position: relative;
        }
        
        .nav-dropdown-toggle {
            display: flex;
            align-items: center;
            padding: 8px 16px;
            color: var(--brand-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .nav-dropdown-toggle:hover {
            background: var(--brand-light);
            color: var(--brand-primary);
        }
        
        .nav-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: white;
            border: 1px solid var(--brand-border);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            min-width: 200px;
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease;
            z-index: 1000;
        }
        
        .nav-dropdown:hover .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .nav-dropdown-item {
            display: block;
            padding: 10px 12px;
            color: var(--brand-text);
            text-decoration: none;
            font-size: 14px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .nav-dropdown-item:hover {
            background: var(--brand-light);
            color: var(--brand-primary);
            text-decoration: none;
        }
        
        .nav-dropdown-item i {
            margin-right: 8px;
            width: 16px;
        }
        
        .nav-section-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--brand-text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 12px 4px;
            margin-top: 4px;
        }
        
        @media (min-width: 769px) {
            .mobile-nav {
                display: none !important;
            }
        }
        
        @media (max-width: 1024px) {
            .header-nav {
                margin: 0 12px;
                gap: 4px;
            }
            
            .nav-item {
                padding: 8px 12px;
                font-size: 13px;
            }
            
            .nav-item span {
                display: none;
            }
            
            .nav-item i {
                margin-right: 0;
            }
        }
        
        @media (max-width: 768px) {
            .header-nav {
                display: none !important;
            }
            
            .mobile-menu-toggle {
                display: block !important;
            }
            
        .mobile-nav {
            position: fixed;
            top: 64px;
            left: 0;
            right: 0;
            background: white;
            border-bottom: 1px solid var(--brand-border);
            padding: 16px;
            z-index: 999;
            display: none !important;
            max-height: calc(100vh - 64px);
            overflow-y: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .mobile-nav.open {
            display: block !important;
        }
            
        .mobile-nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--brand-text);
            text-decoration: none !important;
            font-weight: 400;
            font-size: 14px;
            border-radius: 0;
            margin: 0;
            border-bottom: none !important;
            transition: all 0.15s ease;
        }
        
        .mobile-nav-item:hover,
        .mobile-nav-item.active {
            background: var(--brand-light);
            color: var(--brand-primary);
            text-decoration: none !important;
            font-weight: 500;
        }
        
        .mobile-nav-item i {
            width: 20px;
            opacity: 0.7;
        }
        
        .mobile-nav-item:hover i,
        .mobile-nav-item.active i {
            opacity: 1;
        }
        
        .mobile-nav-section {
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid var(--brand-border);
        }
        
        .mobile-nav-section:first-of-type {
            border-top: none;
            margin-top: 0;
            padding-top: 0;
        }
        
        .mobile-nav-section-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--brand-text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px 8px;
            margin-bottom: 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 15px;
            font-weight: 500;
            color: var(--brand-primary) !important;
            text-decoration: none;
        }
        
        .logo:hover {
            color: var(--brand-dark) !important;
            text-decoration: none;
        }
        
        .logo,
        .logo * {
            color: var(--brand-primary) !important;
        }
        
        .logo:hover,
        .logo:hover * {
            color: var(--brand-dark) !important;
        }
        
        .logo i {
            display: none;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 5px 8px;
            border-radius: 6px;
            background: var(--brand-primary);
            color: white !important;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 12px;
            font-weight: 500;
        }
        
        .user-info:hover {
            background: var(--brand-dark);
            color: white !important;
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        
        .user-info,
        .user-info * {
            color: white !important;
        }
        
        .user-info:hover,
        .user-info:hover * {
            color: white !important;
        }
        
        .user-info i {
            font-size: 14px;
        }
        
        /* Layout */
        .layout-container {
            display: flex;
            min-height: calc(100vh - 64px);
        }
        
        /* Sidebar - Hidden now */
        .sidebar {
            display: none !important;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 24px;
            background: #fafafa;
            min-height: calc(100vh - 64px);
            width: 100%;
        }
        
        .page-header {
            margin-bottom: 24px;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--brand-text);
            margin: 0 0 8px 0;
        }
        
        .page-subtitle {
            font-size: 16px;
            color: var(--brand-text-light);
            margin: 0;
        }
        
        .page-subtitle:empty {
            display: none;
        }
        
        /* Cards */
        .card {
            background: #ffffff;
            border: 1px solid var(--brand-border);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: all 0.2s ease;
        }
        
        .card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--brand-border);
            background: #ffffff;
            border-radius: 12px 12px 0 0;
        }
        
        .card-body {
            padding: 24px;
        }
        
        /* Buttons */
        .btn-brand {
            background: var(--brand-primary);
            border: 1px solid var(--brand-primary);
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
        
        .btn-brand:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(242, 122, 26, 0.3);
        }
        
        .btn-outline-brand {
            background: transparent;
            border: 1px solid var(--brand-primary);
            color: var(--brand-primary);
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
        
        .btn-outline-brand:hover {
            background: var(--brand-primary);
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
            color: var(--brand-text);
            padding: 8px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }
        
        /* Override Bootstrap primary colors to use theme color - MUST BE AFTER BOOTSTRAP */
        body .btn-primary,
        body .btn-primary:hover,
        body .btn-primary:focus,
        body .btn-primary:active,
        body .btn-primary.active,
        body a.btn-primary,
        body a.btn-primary:hover {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            color: white !important;
        }
        
        body .btn-primary:hover {
            background-color: var(--brand-dark) !important;
            border-color: var(--brand-dark) !important;
        }
        
        body .btn-outline-primary,
        body .btn-outline-primary:hover {
            color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
        }
        
        body .btn-outline-primary:hover {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            color: white !important;
        }
        
        /* Override Bootstrap text-primary to use theme color */
        body .text-primary,
        body a.text-primary,
        body .text-primary *,
        body span.text-primary,
        body .text-primary i {
            color: var(--brand-primary) !important;
        }
        
        body .text-info,
        body a.text-info,
        body .text-info * {
            color: var(--brand-primary) !important;
        }
        
        /* Force logo color - highest specificity */
        body .header a.logo,
        body .header a.logo *,
        body .header a.logo i,
        body .header a.logo span,
        body a.logo,
        body a.logo *,
        body a.logo i,
        body a.logo span {
            color: var(--brand-primary) !important;
        }
        
        body .header a.logo:hover,
        body .header a.logo:hover *,
        body a.logo:hover,
        body a.logo:hover * {
            color: var(--brand-dark) !important;
        }
        
        /* Force user info color - highest specificity */
        body .header a.user-info,
        body .header a.user-info *,
        body .header a.user-info i,
        body .header a.user-info span,
        body a.user-info,
        body a.user-info *,
        body a.user-info i,
        body a.user-info span {
            color: var(--brand-text) !important;
        }
        
        body .header a.user-info:hover,
        body .header a.user-info:hover *,
        body a.user-info:hover,
        body a.user-info:hover * {
            color: white !important;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <a href="<?php echo e(route('vendor.dashboard')); ?>" class="logo">
                Satıcı Paneli
            </a>
            
            <!-- Top Navigation Menu -->
            <nav class="header-nav">
                <a href="<?php echo e(route('vendor.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('vendor.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('vendor.products')); ?>" class="nav-item <?php echo e(request()->routeIs('vendor.products*') ? 'active' : ''); ?>">
                    <i class="bi bi-box"></i>
                    <span>Ürünlerim</span>
                </a>
                <a href="<?php echo e(route('vendor.orders.index')); ?>" class="nav-item <?php echo e(request()->routeIs('vendor.orders*') ? 'active' : ''); ?>">
                    <i class="bi bi-cart-check"></i>
                    <span>Siparişler</span>
                </a>
                <a href="<?php echo e(route('vendor.inventory')); ?>" class="nav-item <?php echo e(request()->routeIs('vendor.inventory*') ? 'active' : ''); ?>">
                    <i class="bi bi-boxes"></i>
                    <span>Stok Yönetimi</span>
                </a>
                
                <div class="nav-dropdown">
                    <div class="nav-dropdown-toggle">
                        <i class="bi bi-bar-chart"></i>
                        <span>Satış & Analiz</span>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 12px;"></i>
                    </div>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo e(route('vendor.analytics')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.analytics*') ? 'active' : ''); ?>">
                            <i class="bi bi-graph-up"></i>
                            Analitik & Grafikler
                        </a>
                        <a href="<?php echo e(route('vendor.sales-reports')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.sales-reports*') ? 'active' : ''); ?>">
                            <i class="bi bi-file-earmark-text"></i>
                            Satış Raporları
                        </a>
                        <a href="<?php echo e(route('vendor.performance-analysis')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.performance-analysis*') ? 'active' : ''); ?>">
                            <i class="bi bi-speedometer"></i>
                            Performans Analizi
                        </a>
                        <a href="<?php echo e(route('vendor.excel-reports')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.excel-reports*') ? 'active' : ''); ?>">
                            <i class="bi bi-table"></i>
                            Excel Raporları
                        </a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <div class="nav-dropdown-toggle">
                        <i class="bi bi-headset"></i>
                        <span>Müşteri Hizmetleri</span>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 12px;"></i>
                    </div>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo e(route('vendor.messages')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.messages*') ? 'active' : ''); ?>">
                            <i class="bi bi-chat-dots"></i>
                            Mesajlaşma
                        </a>
                        <a href="<?php echo e(route('vendor.reviews')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.reviews*') ? 'active' : ''); ?>">
                            <i class="bi bi-star"></i>
                            Müşteri Yorumları
                        </a>
                        <a href="<?php echo e(route('vendor.returns.index')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.returns*') ? 'active' : ''); ?>">
                            <i class="bi bi-arrow-return-left"></i>
                            İade & İptal Talepleri
                        </a>
                        <a href="<?php echo e(route('vendor.notifications')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.notifications*') ? 'active' : ''); ?>">
                            <i class="bi bi-bell"></i>
                            Bildirimler
                        </a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <div class="nav-dropdown-toggle">
                        <i class="bi bi-truck"></i>
                        <span>Lojistik & Finans</span>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 12px;"></i>
                    </div>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo e(route('vendor.shipments')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.shipments*') ? 'active' : ''); ?>">
                            <i class="bi bi-truck-flatbed"></i>
                            Kargo Takibi
                        </a>
                        <a href="<?php echo e(route('vendor.finance')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.finance*') ? 'active' : ''); ?>">
                            <i class="bi bi-credit-card"></i>
                            Finans & Ödeme
                        </a>
                        <a href="<?php echo e(route('vendor.revenue-reports')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.revenue-reports*') ? 'active' : ''); ?>">
                            <i class="bi bi-cash-stack"></i>
                            Gelir Raporları
                        </a>
                        <a href="<?php echo e(route('vendor.payment-history')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.payment-history*') ? 'active' : ''); ?>">
                            <i class="bi bi-wallet2"></i>
                            Ödeme Geçmişi
                        </a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <div class="nav-dropdown-toggle">
                        <i class="bi bi-tags"></i>
                        <span>Kampanyalar</span>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 12px;"></i>
                    </div>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo e(route('vendor.campaigns')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.campaigns*') ? 'active' : ''); ?>">
                            <i class="bi bi-tag"></i>
                            Kampanya Yönetimi
                        </a>
                        <a href="<?php echo e(route('vendor.discount-codes')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.discount-codes*') ? 'active' : ''); ?>">
                            <i class="bi bi-percent"></i>
                            İndirim Kodları
                        </a>
                        <a href="<?php echo e(route('vendor.promotions')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.promotions*') ? 'active' : ''); ?>">
                            <i class="bi bi-gift"></i>
                            Promosyonlar
                        </a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <div class="nav-dropdown-toggle">
                        <i class="bi bi-file-earmark-xml"></i>
                        <span>XML İçe Aktarma</span>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 12px;"></i>
                    </div>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo e(route('vendor.xml-import.wizard.start')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.xml-import.wizard*') ? 'active' : ''); ?>">
                            <i class="bi bi-file-earmark-plus"></i>
                            Yeni XML İçe Aktar
                        </a>
                        <a href="<?php echo e(route('vendor.xml-import.index')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.xml-import.index') ? 'active' : ''); ?>">
                            <i class="bi bi-list-ul"></i>
                            XML İçe Aktarma Listesi
                        </a>
                    </div>
                </div>
                
                <div class="nav-dropdown">
                    <div class="nav-dropdown-toggle">
                        <i class="bi bi-gear"></i>
                        <span>Sistem</span>
                        <i class="bi bi-chevron-down ms-1" style="font-size: 12px;"></i>
                    </div>
                    <div class="nav-dropdown-menu">
                        <a href="<?php echo e(route('vendor.api-key')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.api-key*') ? 'active' : ''); ?>">
                            <i class="bi bi-key"></i>
                            API Anahtarı
                        </a>
                        <a href="<?php echo e(route('vendor.settings.localization')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.settings.localization*') ? 'active' : ''); ?>">
                            <i class="bi bi-globe"></i>
                            Dil & Bölge Ayarları
                        </a>
                        <a href="<?php echo e(route('vendor.settings')); ?>" class="nav-dropdown-item <?php echo e(request()->routeIs('vendor.settings') ? 'active' : ''); ?>">
                            <i class="bi bi-sliders"></i>
                            Genel Ayarlar
                        </a>
                    </div>
                </div>
            </nav>
            
            <div class="user-menu">
                <a href="<?php echo e(route('home')); ?>" class="user-info">
                    <i class="bi bi-house"></i>
                    <span>Ana Sayfa</span>
                </a>
                <div class="dropdown">
                    <a href="#" class="user-info" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <span><?php echo e(Auth::user()->vendor->business_name); ?></span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo e(route('vendor.settings.localization')); ?>"><i class="bi bi-gear me-2"></i>Ayarlar</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?php echo e(route('vendor.logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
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
    
    <!-- Mobile Navigation (outside header) -->
    <nav class="mobile-nav" id="mobileNav">
        <a href="<?php echo e(route('vendor.dashboard')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a href="<?php echo e(route('vendor.products')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.products*') ? 'active' : ''); ?>">
            <i class="bi bi-box me-2"></i>Ürünlerim
        </a>
        <a href="<?php echo e(route('vendor.orders.index')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.orders*') ? 'active' : ''); ?>">
            <i class="bi bi-cart-check me-2"></i>Siparişler
        </a>
        <a href="<?php echo e(route('vendor.inventory')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.inventory*') ? 'active' : ''); ?>">
            <i class="bi bi-boxes me-2"></i>Stok Yönetimi
        </a>
        
        <div class="mobile-nav-section">
            <div class="mobile-nav-section-title">Satış & Analiz</div>
            <a href="<?php echo e(route('vendor.analytics')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.analytics*') ? 'active' : ''); ?>">
                <i class="bi bi-graph-up me-2"></i>Analitik & Grafikler
            </a>
            <a href="<?php echo e(route('vendor.sales-reports')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.sales-reports*') ? 'active' : ''); ?>">
                <i class="bi bi-file-earmark-text me-2"></i>Satış Raporları
            </a>
            <a href="<?php echo e(route('vendor.performance-analysis')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.performance-analysis*') ? 'active' : ''); ?>">
                <i class="bi bi-speedometer me-2"></i>Performans Analizi
            </a>
            <a href="<?php echo e(route('vendor.excel-reports')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.excel-reports*') ? 'active' : ''); ?>">
                <i class="bi bi-table me-2"></i>Excel Raporları
            </a>
        </div>
        
        <div class="mobile-nav-section">
            <div class="mobile-nav-section-title">Müşteri Hizmetleri</div>
            <a href="<?php echo e(route('vendor.messages')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.messages*') ? 'active' : ''); ?>">
                <i class="bi bi-chat-dots me-2"></i>Mesajlaşma
            </a>
            <a href="<?php echo e(route('vendor.reviews')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.reviews*') ? 'active' : ''); ?>">
                <i class="bi bi-star me-2"></i>Müşteri Yorumları
            </a>
            <a href="<?php echo e(route('vendor.returns.index')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.returns*') ? 'active' : ''); ?>">
                <i class="bi bi-arrow-return-left me-2"></i>İade & İptal
            </a>
            <a href="<?php echo e(route('vendor.notifications')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.notifications*') ? 'active' : ''); ?>">
                <i class="bi bi-bell me-2"></i>Bildirimler
            </a>
        </div>
        
        <div class="mobile-nav-section">
            <div class="mobile-nav-section-title">Lojistik & Finans</div>
            <a href="<?php echo e(route('vendor.shipments')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.shipments*') ? 'active' : ''); ?>">
                <i class="bi bi-truck-flatbed me-2"></i>Kargo Takibi
            </a>
            <a href="<?php echo e(route('vendor.finance')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.finance*') ? 'active' : ''); ?>">
                <i class="bi bi-credit-card me-2"></i>Finans & Ödeme
            </a>
            <a href="<?php echo e(route('vendor.revenue-reports')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.revenue-reports*') ? 'active' : ''); ?>">
                <i class="bi bi-cash-stack me-2"></i>Gelir Raporları
            </a>
            <a href="<?php echo e(route('vendor.payment-history')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.payment-history*') ? 'active' : ''); ?>">
                <i class="bi bi-wallet2 me-2"></i>Ödeme Geçmişi
            </a>
        </div>
        
        <div class="mobile-nav-section">
            <div class="mobile-nav-section-title">Kampanyalar</div>
            <a href="<?php echo e(route('vendor.campaigns')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.campaigns*') ? 'active' : ''); ?>">
                <i class="bi bi-tag me-2"></i>Kampanya Yönetimi
            </a>
            <a href="<?php echo e(route('vendor.discount-codes')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.discount-codes*') ? 'active' : ''); ?>">
                <i class="bi bi-percent me-2"></i>İndirim Kodları
            </a>
            <a href="<?php echo e(route('vendor.promotions')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.promotions*') ? 'active' : ''); ?>">
                <i class="bi bi-gift me-2"></i>Promosyonlar
            </a>
        </div>
        
        <div class="mobile-nav-section">
            <div class="mobile-nav-section-title">Entegrasyon & Sistem</div>
            <a href="<?php echo e(route('vendor.xml-import.wizard.start')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.xml-import.wizard*') ? 'active' : ''); ?>">
                <i class="bi bi-file-earmark-plus me-2"></i>Yeni XML İçe Aktar
            </a>
            <a href="<?php echo e(route('vendor.xml-import.index')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.xml-import.index') ? 'active' : ''); ?>">
                <i class="bi bi-list-ul me-2"></i>XML İçe Aktarma Listesi
            </a>
            <a href="<?php echo e(route('vendor.api-key')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.api-key*') ? 'active' : ''); ?>">
                <i class="bi bi-key me-2"></i>API Anahtarı
            </a>
            <a href="<?php echo e(route('vendor.settings.localization')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.settings.localization*') ? 'active' : ''); ?>">
                <i class="bi bi-globe me-2"></i>Dil & Bölge
            </a>
            <a href="<?php echo e(route('vendor.settings')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vendor.settings') ? 'active' : ''); ?>">
                <i class="bi bi-sliders me-2"></i>Genel Ayarlar
            </a>
        </div>
    </nav>

    <!-- Layout Container -->
    <div class="layout-container">
        <!-- Main Content -->
        <main class="main-content">
            <!-- Page Header -->
            <?php if (! empty(trim($__env->yieldContent('page-title')))): ?>
                <div class="page-header">
                    <h1 class="page-title"><?php echo $__env->yieldContent('page-title'); ?></h1>
                    <?php if (! empty(trim($__env->yieldContent('page-subtitle')))): ?>
                        <p class="page-subtitle"><?php echo $__env->yieldContent('page-subtitle'); ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php if (! empty(trim($__env->yieldContent('page-subtitle')))): ?>
                    <div class="page-header">
                        <p class="page-subtitle"><?php echo $__env->yieldContent('page-subtitle'); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Alerts -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert" data-auto-dismiss="5000">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo e(session('warning')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('info')): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i><?php echo e(session('info')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Page Content -->
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleMobileNav() {
            const mobileNav = document.getElementById('mobileNav');
            mobileNav.classList.toggle('open');
        }
        
        // Close mobile nav when clicking outside
        document.addEventListener('click', function(event) {
            const mobileNav = document.getElementById('mobileNav');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && 
                !mobileNav.contains(event.target) && 
                !toggle.contains(event.target) && 
                mobileNav.classList.contains('open')) {
                mobileNav.classList.remove('open');
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                const mobileNav = document.getElementById('mobileNav');
                mobileNav.classList.remove('open');
            }
        });
        
        // Auto-dismiss alerts after specified time
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-auto-dismiss]').forEach(function(alert) {
                const timeout = parseInt(alert.getAttribute('data-auto-dismiss'));
                if (timeout > 0) {
                    setTimeout(function() {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }, timeout);
                }
            });
        });
        
        // Force theme colors after page load
        document.addEventListener('DOMContentLoaded', function() {
            const themeColor = getComputedStyle(document.documentElement).getPropertyValue('--theme-primary').trim();
            
            // Override Bootstrap primary buttons
            document.querySelectorAll('.btn-primary').forEach(function(btn) {
                btn.style.setProperty('background-color', themeColor, 'important');
                btn.style.setProperty('border-color', themeColor, 'important');
            });
            
            // Override logo color
            document.querySelectorAll('.logo, .logo *').forEach(function(el) {
                el.style.setProperty('color', themeColor, 'important');
            });
            
            // Override user info links
            document.querySelectorAll('.user-info').forEach(function(el) {
                if (!el.matches(':hover')) {
                    el.style.setProperty('color', '#333333', 'important');
                }
            });
            
            // Override text-primary class
            document.querySelectorAll('.text-primary, .text-primary *').forEach(function(el) {
                el.style.setProperty('color', themeColor, 'important');
            });
            
            // Override btn-outline-primary
            document.querySelectorAll('.btn-outline-primary').forEach(function(btn) {
                btn.style.setProperty('color', themeColor, 'important');
                btn.style.setProperty('border-color', themeColor, 'important');
            });
            
            // Override any blue icons/links in tables
            document.querySelectorAll('a[href*="edit"], a[href*="show"], a[href*="view"], button[onclick*="edit"], button[onclick*="view"]').forEach(function(el) {
                const computedColor = window.getComputedStyle(el).color;
                if (computedColor.includes('rgb(13, 110, 253)') || computedColor.includes('rgb(0, 123, 255)') || computedColor.includes('rgb(25, 135, 84)')) {
                    el.style.setProperty('color', themeColor, 'important');
                }
            });
            
            // Override any blue text in user menu
            document.querySelectorAll('.user-menu a, .user-menu a *').forEach(function(el) {
                const computedColor = window.getComputedStyle(el).color;
                if (computedColor.includes('rgb(13, 110, 253)') || computedColor.includes('rgb(0, 123, 255)')) {
                    if (!el.closest('.user-info:hover')) {
                        el.style.setProperty('color', '#333333', 'important');
                    }
                }
            });
            
            // Override any blue links in header
            document.querySelectorAll('.header a[href*="home"], .header a[href*="dashboard"]').forEach(function(link) {
                if (link.classList.contains('logo') || link.classList.contains('user-info')) {
                    return; // Already handled
                }
                const computedColor = window.getComputedStyle(link).color;
                if (computedColor.includes('rgb(13, 110, 253)') || computedColor.includes('rgb(0, 123, 255)')) {
                    link.style.setProperty('color', themeColor, 'important');
                }
            });
            
            // Override Bootstrap CSS variables
            const style = document.createElement('style');
            style.textContent = `
                .btn-primary,
                .btn-primary:hover,
                .btn-primary:focus,
                .btn-primary:active {
                    background-color: ${themeColor} !important;
                    border-color: ${themeColor} !important;
                }
                .btn-outline-primary {
                    color: ${themeColor} !important;
                    border-color: ${themeColor} !important;
                }
                .btn-outline-primary:hover {
                    background-color: ${themeColor} !important;
                    border-color: ${themeColor} !important;
                }
                .text-primary,
                .text-primary * {
                    color: ${themeColor} !important;
                }
                .logo,
                .logo * {
                    color: ${themeColor} !important;
                }
            `;
            document.head.appendChild(style);
        });
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/vendor/layout.blade.php ENDPATH**/ ?>