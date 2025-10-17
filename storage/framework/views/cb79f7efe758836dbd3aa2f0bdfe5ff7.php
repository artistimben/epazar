<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - Boztech Admin Paneli</title>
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
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed {
            width: 70px;
        }
        
        .sidebar.collapsed .sidebar-title {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-item span {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-item {
            justify-content: center;
            padding: 12px;
        }
        
        .sidebar.collapsed .sidebar-item i {
            margin-right: 0;
            font-size: 18px;
        }
        
        .sidebar-toggle {
            position: absolute;
            top: 20px;
            right: -15px;
            background: var(--trendyol-primary);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }
        
        .sidebar-toggle:hover {
            background: var(--trendyol-dark);
            transform: scale(1.1);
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
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
        }
        
        .sidebar-title:hover {
            color: var(--trendyol-primary);
        }
        
        .sidebar-title i {
            font-size: 10px;
            transition: transform 0.2s ease;
        }
        
        .sidebar-title.collapsed i {
            transform: rotate(-90deg);
        }
        
        .sidebar-submenu {
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .sidebar-submenu.collapsed {
            max-height: 0;
            opacity: 0;
        }
        
        .sidebar-submenu.expanded {
            max-height: 500px;
            opacity: 1;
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
            margin-left: 260px;
            transition: all 0.3s ease;
        }
        
        .main-content.expanded {
            margin-left: 70px;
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
    <?php echo $__env->yieldContent('styles'); ?>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">
                <i class="bi bi-shield-lock"></i>
                Boztech Admin Paneli
            </a>
            <div class="user-menu">
                <a href="<?php echo e(route('home')); ?>" class="user-info">
                    <i class="bi bi-house"></i>
                    <span>Ana Sayfa</span>
                </a>
                <div class="dropdown">
                    <a href="#" class="user-info" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <span><?php echo e(Auth::user()->name ?? 'Admin'); ?></span>
                        <i class="bi bi-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo e(route('admin.settings')); ?>"><i class="bi bi-gear me-2"></i>Ayarlar</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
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

    <!-- Layout Container -->
    <div class="layout-container">
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
        
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="bi bi-chevron-left" id="toggle-icon"></i>
            </button>
            
            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('main-menu')">
                    Ana Menü
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu expanded" id="main-menu">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('admin.homepage')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.homepage') ? 'active' : ''); ?>">
                        <i class="bi bi-house"></i>
                        <span>Ana Sayfa</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('user-management')">
                    Kullanıcı Yönetimi
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu expanded" id="user-management">
                    <a href="<?php echo e(route('admin.users')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.users') ? 'active' : ''); ?>">
                        <i class="bi bi-people"></i>
                        <span>Kullanıcılar</span>
                    </a>
                    <a href="<?php echo e(route('admin.vendors')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.vendors') ? 'active' : ''); ?>">
                        <i class="bi bi-building"></i>
                        <span>Satıcılar</span>
                    </a>
                    <a href="<?php echo e(route('admin.roles.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.roles*') ? 'active' : ''); ?>">
                        <i class="bi bi-shield-check"></i>
                        <span>Rol Yönetimi</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('product-catalog')">
                    Ürün & Katalog
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu collapsed" id="product-catalog">
                    <a href="<?php echo e(route('admin.products')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.products') ? 'active' : ''); ?>">
                        <i class="bi bi-box"></i>
                        <span>Ürünler</span>
                    </a>
                    <a href="<?php echo e(route('admin.categories')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.categories*') ? 'active' : ''); ?>">
                        <i class="bi bi-tags"></i>
                        <span>Kategoriler</span>
                    </a>
                    <a href="<?php echo e(route('admin.inventory.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.inventory*') ? 'active' : ''); ?>">
                        <i class="bi bi-boxes"></i>
                        <span>Stok Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.warehouses.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.warehouses*') ? 'active' : ''); ?>">
                        <i class="bi bi-building"></i>
                        <span>Depo Yönetimi</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('orders-sales')">
                    Sipariş & Satış
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu collapsed" id="orders-sales">
                    <a href="<?php echo e(route('admin.orders')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.orders') ? 'active' : ''); ?>">
                        <i class="bi bi-cart"></i>
                        <span>Siparişler</span>
                    </a>
                    <a href="<?php echo e(route('admin.analytics')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.analytics') ? 'active' : ''); ?>">
                        <i class="bi bi-graph-up"></i>
                        <span>Analitik</span>
                    </a>
                    <a href="#" class="sidebar-item <?php echo e(request()->routeIs('admin.sales-reports*') ? 'active' : ''); ?>">
                        <i class="bi bi-bar-chart"></i>
                        <span>Satış Raporları</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('finance-payment')">
                    Finans & Ödeme
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu collapsed" id="finance-payment">
                    <a href="<?php echo e(route('admin.coupons.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.coupons*') ? 'active' : ''); ?>">
                        <i class="bi bi-ticket-perforated"></i>
                        <span>Kupon Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.commissions.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.commissions*') ? 'active' : ''); ?>">
                        <i class="bi bi-percent"></i>
                        <span>Komisyon Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.financial-reports.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.financial-reports*') ? 'active' : ''); ?>">
                        <i class="bi bi-calculator"></i>
                        <span>Finansal Raporlar</span>
                    </a>
                    <a href="<?php echo e(route('admin.payment-methods.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.payment-methods*') ? 'active' : ''); ?>">
                        <i class="bi bi-credit-card"></i>
                        <span>Ödeme Yöntemleri</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('marketing-promotion')">
                    Pazarlama & Promosyon
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu collapsed" id="marketing-promotion">
                    <a href="<?php echo e(route('admin.campaigns.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.campaigns*') ? 'active' : ''); ?>">
                        <i class="bi bi-megaphone"></i>
                        <span>Kampanya Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.banners.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.banners*') ? 'active' : ''); ?>">
                        <i class="bi bi-image"></i>
                        <span>Banner Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.email-marketing.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.email-marketing*') ? 'active' : ''); ?>">
                        <i class="bi bi-envelope"></i>
                        <span>E-posta Pazarlama</span>
                    </a>
                    <a href="<?php echo e(route('admin.seo.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.seo*') ? 'active' : ''); ?>">
                        <i class="bi bi-search"></i>
                        <span>SEO Yönetimi</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('communication-support')">
                    İletişim & Destek
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu collapsed" id="communication-support">
                    <a href="<?php echo e(route('admin.customer-support.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.customer-support*') ? 'active' : ''); ?>">
                        <i class="bi bi-headset"></i>
                        <span>Müşteri Hizmetleri</span>
                    </a>
                    <a href="<?php echo e(route('admin.messaging.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.messaging*') ? 'active' : ''); ?>">
                        <i class="bi bi-chat-dots"></i>
                        <span>Mesajlaşma</span>
                    </a>
                    <a href="<?php echo e(route('admin.notifications.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.notifications*') ? 'active' : ''); ?>">
                        <i class="bi bi-bell"></i>
                        <span>Bildirim Yönetimi</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('system-maintenance')">
                    Sistem & Bakım
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu collapsed" id="system-maintenance">
                    <a href="<?php echo e(route('admin.logs.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.logs*') ? 'active' : ''); ?>">
                        <i class="bi bi-file-text"></i>
                        <span>Log Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.backup.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.backup*') ? 'active' : ''); ?>">
                        <i class="bi bi-cloud-download"></i>
                        <span>Backup Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.performance.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.performance*') ? 'active' : ''); ?>">
                        <i class="bi bi-speedometer"></i>
                        <span>Performans İzleme</span>
                    </a>
                    <a href="<?php echo e(route('admin.api-keys.index')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.api-keys*') ? 'active' : ''); ?>">
                        <i class="bi bi-key"></i>
                        <span>API Yönetimi</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title" onclick="toggleSubmenu('site-management')">
                    Site Yönetimi
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="sidebar-submenu collapsed" id="site-management">
                    <a href="<?php echo e(route('admin.site-management')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.site-management*') ? 'active' : ''); ?>">
                        <i class="bi bi-globe"></i>
                        <span>Site Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.footer-management')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.footer-management*') ? 'active' : ''); ?>">
                        <i class="bi bi-layout-text-sidebar-reverse"></i>
                        <span>Footer Yönetimi</span>
                    </a>
                    <a href="<?php echo e(route('admin.settings')); ?>" class="sidebar-item <?php echo e(request()->routeIs('admin.settings') ? 'active' : ''); ?>">
                        <i class="bi bi-gear"></i>
                        <span>Ayarlar</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                <p class="page-subtitle"><?php echo $__env->yieldContent('page-subtitle', 'Admin paneline hoş geldiniz'); ?></p>
            </div>

            <!-- Alerts -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            const toggleIcon = document.getElementById('toggle-icon');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            
            // Change icon
            if (sidebar.classList.contains('collapsed')) {
                toggleIcon.className = 'bi bi-chevron-right';
            } else {
                toggleIcon.className = 'bi bi-chevron-left';
            }
        }
        
        function toggleSubmenu(submenuId) {
            const submenu = document.getElementById(submenuId);
            const title = submenu.previousElementSibling;
            const icon = title.querySelector('i');
            
            if (submenu.classList.contains('collapsed')) {
                // Expand
                submenu.classList.remove('collapsed');
                submenu.classList.add('expanded');
                title.classList.remove('collapsed');
                icon.style.transform = 'rotate(0deg)';
            } else {
                // Collapse
                submenu.classList.remove('expanded');
                submenu.classList.add('collapsed');
                title.classList.add('collapsed');
                icon.style.transform = 'rotate(-90deg)';
            }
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
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/admin/layout.blade.php ENDPATH**/ ?>