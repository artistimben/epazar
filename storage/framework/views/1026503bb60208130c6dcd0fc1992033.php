<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="page-title"><?php echo $__env->yieldContent('title', 'Boztech Epazar'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Türkiye\'nin en büyük B2B e-ticaret platformu. Binlerce satıcı, milyonlarca ürün ile işletmenizi büyütün.'); ?>">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <!-- Cache Control -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- Merkezi Tema Sistemi -->
    <?php echo $__env->make('partials.theme-variables', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* Global Body Styles */
        html, body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--alibaba-light-gray);
            color: var(--alibaba-text);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            height: 100%;
        }
        
        body {
            position: relative;
        }
        
        /* SPA Loading Animation */
        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-purple), var(--theme-primary));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
            z-index: 9999;
        }
        
        #page-loader.loading {
            animation: loadingBar 1s ease-in-out infinite;
        }
        
        @keyframes loadingBar {
            0% { transform: scaleX(0); }
            50% { transform: scaleX(0.7); }
            100% { transform: scaleX(1); }
        }
        
        #main-content {
            min-height: calc(100vh + 500px);
            transition: opacity 0.2s ease;
        }
        
        #main-content.loading {
            opacity: 0.5;
            pointer-events: none;
        }
        
        /* Sticky Header Wrapper */
        .sticky-header-wrapper {
            position: sticky;
            top: 0;
            z-index: 10000;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s ease;
            overflow: visible !important;
            width: 100%;
        }
        
        .sticky-header-wrapper.scrolled {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        /* Top Utility Bar */
        .top-utility-bar {
            background-color: var(--alibaba-dark-gray);
            color: #B0B0B0;
            padding: 0;
            height: 24px;
            display: flex;
            align-items: center;
            font-size: 11px;
            line-height: 1.2;
        }
        
        .utility-links, .utility-right {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .utility-link {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .utility-link:hover {
            color: var(--primary-orange);
        }
        
        .utility-link.premium {
            color: var(--primary-orange);
            font-weight: 600;
        }
        
        .divider {
            color: #6B7280;
        }
        
        /* Main Header */
        .main-header {
            background: white;
            border-bottom: none;
            padding: 0;
            height: 50px;
            display: flex;
            align-items: center;
            overflow: visible !important;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            height: 100%;
        }
        
        .logo {
            text-decoration: none;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
            height: 100%;
        }
        
        .logo i {
            font-size: 20px;
            color: var(--primary-purple);
        }
        
        .logo-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            letter-spacing: -1px;
            line-height: 1;
        }
        
        .logo-tagline {
            font-size: 12px;
            color: var(--text-secondary);
            margin-left: 4px;
        }
        
        /* Search Section */
        .search-section {
            display: flex;
            justify-content: center;
            height: 32px;
            border-radius: 6px;
        }
        
        .search-form {
            width: 100%;
            max-width: 600px;
            height: 100%;
        }
        
        .search-input-group {
            position: relative;
            display: flex;
            height: 100%;
        }
        
        .search-input {
            flex: 1;
            padding: 0 10px;
            height: 100%;
            border: 1px solid #E0E0E0;
            border-radius: 6px 0 0 6px;
            font-size: 0.9rem;
            outline: none;
            background-color: #F8F8F8;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: var(--theme-primary);
            background-color: white;
        }
        
        .search-btn {
            background: var(--theme-primary);
            border: none;
            border-radius: 0 6px 6px 0;
            color: white;
            padding: 0 12px;
            height: 100%;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .search-btn:hover {
            background: var(--theme-primary);
            opacity: 0.9;
        }
        
        /* Header Actions */
        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 20px;
            height: 100%;
            overflow: visible !important;
        }
        
        .action-item {
            display: flex;
            align-items: center;
            gap: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-direction: column;
            padding: 0 3px;
            position: relative;
            justify-content: center;
            height: 100%;
            font-size: 0.75rem;
        }
        
        .action-item:hover {
            color: var(--theme-primary);
        }
        
        .action-item i {
            font-size: 16px;
            color: #333333;
            transition: color 0.3s ease;
        }
        
        .action-item:hover i {
            color: var(--theme-primary);
        }
        
        .action-text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }
        
        .action-label {
            font-size: 0.7rem;
            color: var(--text-secondary);
        }
        
        .sub-text {
            font-size: 0.65rem;
        }
        
        .user-name {
            font-size: 11px;
            color: #666;
            font-weight: 500;
        }
        
        .dropdown-arrow {
            font-size: 10px;
            color: #666;
            margin-left: 4px;
        }
        
        /* Account Dropdown */
        .account-item {
            position: relative;
            overflow: visible !important;
        }
        
        .account-dropdown {
            position: fixed;
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            min-width: 300px;
            z-index: 100000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
            overflow: visible;
            pointer-events: none;
        }
        
        .account-dropdown.show {
            pointer-events: auto;
        }
        
        .account-dropdown::before {
            display: none;
        }
        
        /* Elite Banner */
        .elite-banner {
            background: linear-gradient(135deg, #8B5CF6 0%, #6366F1 100%);
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
        }
        
        .elite-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        /* Login Section */
        .login-section {
            padding: 20px;
            border-bottom: 1px solid #F3F4F6;
        }
        
        .login-title {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 12px;
        }
        
        .login-buttons {
            display: flex;
            gap: 8px;
        }
        
        .login-btn, .register-btn {
            flex: 1;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        
        .login-btn {
            background: linear-gradient(135deg, #8B5CF6, #6366F1);
            color: white;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);
        }
        
        .register-btn {
            background: #F3F4F6;
            color: #374151;
        }
        
        .register-btn:hover {
            background: #E5E7EB;
            color: #111827;
        }
        
        /* Dropdown Sections */
        .dropdown-section {
            padding: 8px 0;
        }
        
        .dropdown-section-title {
            padding: 8px 20px;
            font-size: 11px;
            font-weight: 600;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .dropdown-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .dropdown-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--primary-purple);
            transform: scaleY(0);
            transition: transform 0.2s ease;
        }
        
        .dropdown-link:hover {
            background: #F9FAFB;
            color: #8B5CF6;
            padding-left: 24px;
        }
        
        .dropdown-link:hover::before {
            transform: scaleY(1);
        }
        
        .dropdown-link i {
            font-size: 18px;
            color: #9CA3AF;
            width: 20px;
            transition: color 0.2s ease;
        }
        
        .dropdown-link:hover i {
            color: #8B5CF6;
        }
        
        .vendor-login-link {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
            margin: 8px 12px;
            border-radius: 8px;
            border: 1px solid #FCD34D;
        }
        
        .vendor-login-link:hover {
            background: linear-gradient(135deg, #FDE68A 0%, #FCD34D 100%);
            padding-left: 24px;
        }
        
        .vendor-login-link i {
            color: #F59E0B;
        }
        
        .vendor-login-link:hover i {
            color: #D97706;
        }
        
        .location-link, .account-link {
            font-size: 12px;
            color: var(--primary-purple);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .location-link:hover, .account-link:hover {
            color: var(--primary-orange);
        }
        
        .account-links {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        /* Location, Account, Cart Text Styles */
        .location-text, .account-text, .cart-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .location-label, .account-label, .cart-label {
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 500;
            white-space: nowrap;
        }
        
        .cart-item {
            flex-direction: row !important;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #E5E7EB;
            background: #F9FAFB;
        }
        
        .cart-item i {
            font-size: 22px;
            color: var(--primary-purple);
        }
        
        .cart-item:hover {
            background: #F3F4F6;
            border-color: var(--primary-purple);
        }
        
        .cart-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: var(--primary-orange);
            color: white;
            border-radius: 50%;
            min-width: 16px;
            height: 16px;
            font-size: 0.65rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1px 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* ===========================
           FOOTER STYLES
           =========================== */
        .footer-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem 0;
            margin-top: 3rem;
        }

        .footer-brand-title {
            color: white;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .footer-brand-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .footer-copyright {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            margin-bottom: 0;
        }

        .footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 2rem;
        }
        
        .footer-section-title {
            color: #ff6b35;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-links a:hover {
            color: #ff6b35;
            transform: translateX(5px);
        }

        /* Social Links Grid */
        .social-links-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .social-link-grid {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 1.25rem;
            transition: all 0.3s ease;
        }

        .social-link-grid:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* App Download Buttons */
        .app-download-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .app-download-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .app-download-btn i {
            font-size: 1.75rem;
        }

        .app-download-text {
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .app-download-title {
            font-size: 0.65rem;
            opacity: 0.8;
            text-transform: uppercase;
        }

        .app-download-subtitle {
            font-size: 0.75rem;
            font-weight: 600;
        }

        .app-download-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Support Box */
        .support-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
        }

        .support-title {
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .support-btn {
            background: white;
            color: #667eea;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .support-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .support-or {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            margin: 1rem 0 0.5rem;
        }

        .support-call {
            color: white;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .support-phone {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            display: block;
            margin-bottom: 1rem;
        }

        .support-phone:hover {
            color: #ff6b35;
        }

        .whatsapp-btn {
            background: #25d366;
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .whatsapp-btn:hover {
            background: #20ba5a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);
        }

        .support-ethics {
            color: white;
            font-size: 0.85rem;
            text-decoration: underline;
            display: inline-block;
            margin-top: 0.5rem;
        }

        .support-ethics:hover {
            color: #ff6b35;
        }

        @media (max-width: 768px) {
            .footer {
                padding: 2rem 0 1.5rem;
            }

            .footer-section-title {
                font-size: 0.9rem;
            }

            .social-links-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .support-box {
                padding: 1.5rem;
            }
        }
    </style>
    
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <!-- Loading Bar -->
    <div id="page-loader"></div>
    
    <!-- Sabit Header + Kategori Navigasyonu -->
    <div class="sticky-header-wrapper">
        <?php echo $__env->make('partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('partials.category-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    
    <!-- Dinamik İçerik Alanı -->
    <div id="main-content">
    <?php echo $__env->yieldContent('content'); ?>
    </div>
    
    <!-- Account Dropdown - Body sonunda (Portal style) -->
    <?php
        $adminUser = session('admin_user');
        $isAdmin = !empty($adminUser);
        $isCustomer = Auth::guard('customer')->check();
        $isVendor = Auth::guard('vendor')->check();
        $isWeb = Auth::guard('web')->check();
        
        $loggedInUser = null;
        if ($isAdmin) {
            $loggedInUser = (object) $adminUser;
        } elseif ($isCustomer) {
            $loggedInUser = Auth::guard('customer')->user();
        } elseif ($isVendor) {
            $loggedInUser = Auth::guard('vendor')->user();
        } elseif ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor') {
            $loggedInUser = Auth::user();
        } elseif ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'customer') {
            $loggedInUser = Auth::user();
        }
    ?>
    
    <div id="accountDropdownPortal" class="account-dropdown">
        <!-- Invisible bridge area for smooth mouse transition -->
        <div style="height: 8px; width: 100%; position: absolute; top: -8px; left: 0;"></div>
        
        <?php if($loggedInUser): ?>
            <!-- Logged In User Menu -->
            <div class="elite-banner" style="background: linear-gradient(135deg, var(--theme-primary) 0%, var(--theme-primary-dark) 100%);">
                <div style="display: flex; align-items: center; gap: 10px; color: white;">
                    <span style="font-size: 1.5rem;">
                        <?php if($isCustomer || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'customer')): ?>
                            👤
                        <?php elseif($isVendor || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor')): ?>
                            🏪
                        <?php elseif($isAdmin): ?>
                            👑
                        <?php endif; ?>
                    </span>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 600; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">
                            <?php if($isCustomer || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'customer')): ?>
                                MÜŞTERİ PANELİ
                            <?php elseif($isVendor || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor')): ?>
                                SATICI PANELİ
                            <?php elseif($isAdmin): ?>
                                ADMİN PANELİ
                            <?php endif; ?>
                        </div>
                        <div style="font-size: 1rem; font-weight: 700; margin-top: 2px;"><?php echo e($loggedInUser->name); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="dropdown-section">
                <div class="dropdown-section-title">Hesabım</div>
                <?php if($isCustomer || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'customer')): ?>
                    <a href="<?php echo e(route('customer.dashboard')); ?>" class="dropdown-link"><i class="bi bi-speedometer2"></i> <span>Müşteri Paneli</span></a>
                    <a href="<?php echo e(route('customer.orders')); ?>" class="dropdown-link"><i class="bi bi-box-seam"></i> <span>Siparişlerim</span></a>
                    <a href="<?php echo e(route('customer.favorites')); ?>" class="dropdown-link"><i class="bi bi-heart"></i> <span>Favorilerim</span></a>
                    <a href="<?php echo e(route('customer.addresses')); ?>" class="dropdown-link"><i class="bi bi-geo-alt"></i> <span>Adreslerim</span></a>
                    <a href="<?php echo e(route('customer.profile')); ?>" class="dropdown-link"><i class="bi bi-person-circle"></i> <span>Profilim</span></a>
                <?php elseif($isVendor || ($isWeb && isset(Auth::user()->role) && Auth::user()->role === 'vendor')): ?>
                    <a href="<?php echo e(route('vendor.dashboard')); ?>" class="dropdown-link"><i class="bi bi-speedometer2"></i> <span>Satıcı Paneli</span></a>
                    <a href="<?php echo e(route('vendor.products')); ?>" class="dropdown-link"><i class="bi bi-box-seam"></i> <span>Ürünlerim</span></a>
                    <a href="<?php echo e(route('vendor.orders.index')); ?>" class="dropdown-link"><i class="bi bi-cart-check"></i> <span>Siparişlerim</span></a>
                    <a href="#" class="dropdown-link"><i class="bi bi-person-circle"></i> <span>Profilim</span></a>
                <?php elseif($isAdmin): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" target="_blank" class="dropdown-link"><i class="bi bi-speedometer2"></i> <span>Admin Paneli</span></a>
                    <a href="<?php echo e(route('admin.settings')); ?>" target="_blank" class="dropdown-link"><i class="bi bi-gear"></i> <span>Ayarlar</span></a>
                <?php endif; ?>
            </div>
            
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin: 0;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="dropdown-link" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; color: var(--theme-danger);">
                    <i class="bi bi-box-arrow-right"></i> <span>Çıkış Yap</span>
                </button>
            </form>
        <?php else: ?>
            <!-- Guest Menu -->
            <div class="login-section">
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary">Giriş Yap</a>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-secondary">Üye Ol</a>
            </div>
            
            <div class="dropdown-section">
                <div class="dropdown-section-title">Hızlı Linkler</div>
                <a href="#" class="dropdown-link"><i class="bi bi-box-seam"></i> <span>Sipariş Takibi</span></a>
                <a href="#" class="dropdown-link"><i class="bi bi-heart"></i> <span>Favorilerim</span></a>
                <a href="#" class="dropdown-link"><i class="bi bi-question-circle"></i> <span>Yardım</span></a>
            </div>
            
            <a href="<?php echo e(route('vendor.login')); ?>" class="vendor-login-link">Satıcı Girişi <i class="bi bi-arrow-right"></i></a>
        <?php endif; ?>
    </div>
    
    <!-- Sabit Footer -->
    <?php echo $__env->make('layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SPA Navigation Script -->
    <script>
        (function() {
            const mainContent = document.getElementById('main-content');
            const pageLoader = document.getElementById('page-loader');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            
            // Sayfa geçişlerini yakala
            function interceptLinks() {
                document.addEventListener('click', function(e) {
                    const link = e.target.closest('a');
                    
                    // Eğer link yoksa veya external link ise, normal davran
                    if (!link) return;
                    if (link.hostname !== window.location.hostname) return;
                    if (link.target === '_blank') return;
                    if (link.hasAttribute('data-no-ajax')) return;
                    if (link.classList.contains('no-ajax')) return;
                    
                    // Admin, vendor, auth sayfalarını SPA dışında tut
                    const href = link.getAttribute('href');
                    if (!href || href === '#') return;
                    // SPA dışında tutulacak rotalar
                    const spaExcludedPaths = ['/admin/', '/vendor/', '/satici/', '/satici', '/login', '/register', '/musteri/'];
                    if (spaExcludedPaths.some(path => href.includes(path))) return;
                    
                    // AJAX ile yükle
                    e.preventDefault();
                    loadPage(href);
                });
            }
            
            // Sayfa yükleme fonksiyonu
            function loadPage(url) {
                // Loading göster
                pageLoader.classList.add('loading');
                mainContent.classList.add('loading');
                
                // AJAX request
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.text())
                .then(html => {
                    // HTML'i parse et
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Sadece content kısmını al
                    const newContent = doc.querySelector('#main-content, [data-spa-content], main, .content');
                    
                    if (newContent) {
                        mainContent.innerHTML = newContent.innerHTML;
                    } else {
                        // Fallback - tüm body içeriğini al ama header/footer hariç
                        const bodyContent = doc.querySelector('body').innerHTML;
                        mainContent.innerHTML = bodyContent;
                    }
                    
                    // Sayfa-spesifik styles'ları yükle
                    const oldPageStyles = document.querySelectorAll('style[data-page-style]');
                    oldPageStyles.forEach(style => style.remove());
                    
                    const newStyles = doc.querySelectorAll('style');
                    newStyles.forEach(style => {
                        const clonedStyle = document.createElement('style');
                        clonedStyle.textContent = style.textContent;
                        clonedStyle.setAttribute('data-page-style', 'true');
                        document.head.appendChild(clonedStyle);
                    });
                    
                    // Sayfa başlığını güncelle
                    const newTitle = doc.querySelector('title');
                    if (newTitle) {
                        document.title = newTitle.textContent;
                    }
                    
                    // URL'i güncelle (history API)
                    window.history.pushState({url: url}, '', url);
                    
                    // Sayfayı en üste kaydır
                    window.scrollTo({top: 0, behavior: 'smooth'});
                    
                    // Event listener'ları yeniden ekle
                    reinitializeScripts();
                    
                    // Dispatch custom event for SPA navigation
                    document.dispatchEvent(new CustomEvent('spa:loaded'));
                    
                    // Cart badge'i güncelle
                    updateCartBadge();
                })
                .catch(error => {
                    console.error('Sayfa yükleme hatası:', error);
                    // Hata durumunda normal yükleme yap
                    window.location.href = url;
                })
                .finally(() => {
                    // Loading gizle
                    pageLoader.classList.remove('loading');
                    mainContent.classList.remove('loading');
                });
            }
            
            // Geri/İleri butonları
            window.addEventListener('popstate', function(e) {
                if (e.state && e.state.url) {
                    loadPage(e.state.url);
                } else {
                    loadPage(window.location.href);
                }
            });
            
            // Script'leri yeniden başlat
            function reinitializeScripts() {
                // Bootstrap tooltip/popover yeniden başlat
                const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                tooltips.forEach(el => new bootstrap.Tooltip(el));
                
                const popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
                popovers.forEach(el => new bootstrap.Popover(el));
                
                // Carousel'leri yeniden başlat
                const carousels = document.querySelectorAll('.carousel');
                carousels.forEach(el => new bootstrap.Carousel(el));
                
                // Yeni eklenen script'leri çalıştır
                const scripts = mainContent.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    const newScript = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(attr => 
                        newScript.setAttribute(attr.name, attr.value)
                    );
                    newScript.textContent = oldScript.textContent;
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
            }
            
            // Cart badge güncelleme
            function updateCartBadge() {
                fetch('/cart/count', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    const badge = document.querySelector('.cart-badge');
                    const cartText = document.querySelector('.cart-count-text');
                    if (badge && data.count !== undefined) {
                        badge.textContent = data.count;
                        badge.style.display = data.count > 0 ? 'block' : 'none';
                    }
                    if (cartText && data.count !== undefined) {
                        cartText.textContent = data.count + ' Ürün';
                    }
                })
                .catch(error => console.error('Cart count hatası:', error));
            }
            
            // Sayfa yüklendiğinde başlat
            document.addEventListener('DOMContentLoaded', function() {
                interceptLinks();
                
                // İlk URL'i history'e ekle
                window.history.replaceState({url: window.location.href}, '', window.location.href);
            });
        })();
    </script>
    
    <!-- Category Navigation JavaScript -->
    <script>
        // Global variables to store event handlers
        let categoryNavInitialized = false;
        let categoryNavHandlers = [];
        
        // Mega Menu JavaScript
        function initializeCategoryNav() {
            console.log('🔧 initializeCategoryNav() called');
            
            // Clear previous handlers
            if (categoryNavInitialized) {
                console.log('🧹 Cleaning up previous handlers');
                categoryNavHandlers.forEach(handler => {
                    handler.element.removeEventListener(handler.event, handler.callback);
                });
                categoryNavHandlers = [];
            }
            
            const allCategoriesBtn = document.getElementById('allCategoriesBtn');
            const megaMenu = document.getElementById('megaMenu');
            const megaMenuCategories = document.querySelectorAll('.mega-menu-category');
            
            console.log('📊 Elements found:', {
                allCategoriesBtn: !!allCategoriesBtn,
                megaMenu: !!megaMenu,
                megaMenuCategories: megaMenuCategories.length,
                menuItems: document.querySelectorAll('.menu-item-dropdown').length
            });
            
            let isMouseOverMenu = false;
            let isMouseOverButton = false;
            
            if (!allCategoriesBtn || !megaMenu) {
                console.error('❌ Category nav elements not found!');
                return;
            }
            
            // Helper to add event listener and track it
            function addTrackedListener(element, event, callback) {
                element.addEventListener(event, callback);
                categoryNavHandlers.push({ element, event, callback });
            }
            
            // Position dropdown menus on hover
            const menuDropdowns = document.querySelectorAll('.menu-item-dropdown');
            console.log('🎯 Found ' + menuDropdowns.length + ' menu item dropdowns');
            
            menuDropdowns.forEach((dropdown, index) => {
                const menuCard = dropdown.querySelector('.menu-card');
                const categoryDropdown = dropdown.querySelector('.category-dropdown');
                
                if (!menuCard || !categoryDropdown) {
                    console.log('⚠️ Missing elements in dropdown ' + index);
                    return;
                }
                
                console.log('✅ Setting up dropdown ' + index);
                
                let dropdownTimeout;
                
                const mouseEnterHandler = function() {
                    clearTimeout(dropdownTimeout);
                    const rect = menuCard.getBoundingClientRect();
                    categoryDropdown.style.top = (rect.bottom + 8) + 'px';
                    categoryDropdown.style.left = rect.left + 'px';
                    categoryDropdown.classList.add('show');
                };
                
                const mouseLeaveHandler = function() {
                    dropdownTimeout = setTimeout(() => {
                        if (!categoryDropdown.matches(':hover')) {
                            categoryDropdown.classList.remove('show');
                        }
                    }, 100);
                };
                
                const dropdownEnterHandler = function() {
                    clearTimeout(dropdownTimeout);
                };
                
                const dropdownLeaveHandler = function() {
                    categoryDropdown.classList.remove('show');
                };
                
                addTrackedListener(menuCard, 'mouseenter', mouseEnterHandler);
                addTrackedListener(menuCard, 'mouseleave', mouseLeaveHandler);
                addTrackedListener(categoryDropdown, 'mouseenter', dropdownEnterHandler);
                addTrackedListener(categoryDropdown, 'mouseleave', dropdownLeaveHandler);
            });
            
            // Show mega menu on button hover
            const btnEnterHandler = function(e) {
                isMouseOverButton = true;
                
                // Position mega menu dynamically
                const btnRect = allCategoriesBtn.getBoundingClientRect();
                megaMenu.style.top = (btnRect.bottom + 8) + 'px';
                megaMenu.style.left = btnRect.left + 'px';
                
                megaMenu.classList.add('show');
            };
            
            const btnLeaveHandler = function(e) {
                isMouseOverButton = false;
                setTimeout(function() {
                    if (!isMouseOverMenu) {
                        megaMenu.classList.remove('show');
                    }
                }, 100);
            };
            
            addTrackedListener(allCategoriesBtn, 'mouseenter', btnEnterHandler);
            addTrackedListener(allCategoriesBtn, 'mouseleave', btnLeaveHandler);
            
            // Keep mega menu open when hovering over it
            const menuEnterHandler = function(e) {
                isMouseOverMenu = true;
                
                // Re-position if needed
                const btnRect = allCategoriesBtn.getBoundingClientRect();
                megaMenu.style.top = (btnRect.bottom + 8) + 'px';
                megaMenu.style.left = btnRect.left + 'px';
                
                megaMenu.classList.add('show');
            };
            
            const menuLeaveHandler = function(e) {
                isMouseOverMenu = false;
                setTimeout(function() {
                    if (!isMouseOverButton) {
                        megaMenu.classList.remove('show');
                    }
                }, 100);
            };
            
            addTrackedListener(megaMenu, 'mouseenter', menuEnterHandler);
            addTrackedListener(megaMenu, 'mouseleave', menuLeaveHandler);
            
            // Close mega menu when clicking outside
            const clickOutsideHandler = function(e) {
                if (!allCategoriesBtn.contains(e.target) && !megaMenu.contains(e.target)) {
                    megaMenu.classList.remove('show');
                    isMouseOverMenu = false;
                    isMouseOverButton = false;
                }
            };
            
            addTrackedListener(document, 'click', clickOutsideHandler);
            
            // Category hover to show subcategories
            megaMenuCategories.forEach(function(category) {
                const categoryHoverHandler = function() {
                    const categoryId = this.getAttribute('data-category-id');
                    
                    // Remove active class from all categories
                    megaMenuCategories.forEach(cat => cat.classList.remove('active'));
                    
                    // Add active class to current category
                    this.classList.add('active');
                    
                    // Hide all subcategories
                    const allSubcategories = document.querySelectorAll('.mega-menu-subcategories');
                    allSubcategories.forEach(sub => {
                        sub.classList.remove('active');
                    });
                    
                    // Show current subcategories
                    const currentSubcategories = document.getElementById('subcategories-' + categoryId);
                    if (currentSubcategories) {
                        currentSubcategories.classList.add('active');
                    }
                };
                
                addTrackedListener(category, 'mouseenter', categoryHoverHandler);
            });
            
            categoryNavInitialized = true;
            console.log('✅ Category navigation initialized successfully');
        }
        
        // Initialize immediately (script is at bottom, DOM is ready)
        console.log('🚀 Script loaded, readyState:', document.readyState);
        initializeCategoryNav();
        
        // Also listen for DOMContentLoaded as fallback
        document.addEventListener('DOMContentLoaded', function() {
            console.log('📄 DOMContentLoaded fired');
            initializeCategoryNav();
        });
        
        // Re-initialize on SPA navigation
        document.addEventListener('spa:loaded', function() {
            console.log('🔄 SPA loaded event received');
            initializeCategoryNav();
        });
    </script>
    
    <!-- Account Dropdown Positioning Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const accountTrigger = document.getElementById('accountTrigger');
            const accountDropdown = document.getElementById('accountDropdownPortal');
            
            if (accountTrigger && accountDropdown) {
                let hideTimeout;
                
                function showDropdown() {
                    const rect = accountTrigger.getBoundingClientRect();
                    accountDropdown.style.top = (rect.bottom + 4) + 'px';
                    accountDropdown.style.right = (window.innerWidth - rect.right) + 'px';
                    accountDropdown.style.opacity = '1';
                    accountDropdown.style.visibility = 'visible';
                    accountDropdown.style.transform = 'translateY(0)';
                    accountDropdown.classList.add('show');
                }
                
                function hideDropdown() {
                    accountDropdown.style.opacity = '0';
                    accountDropdown.style.visibility = 'hidden';
                    accountDropdown.style.transform = 'translateY(-10px)';
                    accountDropdown.classList.remove('show');
                }
                
                // Show dropdown on trigger hover
                accountTrigger.addEventListener('mouseenter', function() {
                    clearTimeout(hideTimeout);
                    showDropdown();
                });
                
                // Hide dropdown when leaving trigger
                accountTrigger.addEventListener('mouseleave', function() {
                    hideTimeout = setTimeout(function() {
                        if (!accountDropdown.matches(':hover')) {
                            hideDropdown();
                        }
                    }, 300);
                });
                
                // Keep dropdown open when hovering over it
                accountDropdown.addEventListener('mouseenter', function() {
                    clearTimeout(hideTimeout);
                });
                
                // Hide dropdown when leaving it
                accountDropdown.addEventListener('mouseleave', function() {
                    hideTimeout = setTimeout(function() {
                        hideDropdown();
                    }, 200);
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!accountTrigger.contains(e.target) && !accountDropdown.contains(e.target)) {
                        hideDropdown();
                    }
                });
            }
        });
    </script>
    
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/layouts/app.blade.php ENDPATH**/ ?>