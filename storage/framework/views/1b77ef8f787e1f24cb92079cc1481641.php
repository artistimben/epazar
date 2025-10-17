

<?php $__env->startSection('title', 'Ana Sayfa - Boztech Epazar'); ?>

<?php $__env->startSection('description', 'Boztech Epazar - Türkiye\'nin en büyük B2B e-ticaret platformu. Binlerce satıcı, milyonlarca ürün ile işletmenizi büyütün.'); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        :root {
            --alibaba-orange: #FF6A00;
            --alibaba-dark-orange: #E55A00;
            --alibaba-blue: #1890FF;
            --alibaba-dark-blue: #096DD9;
            --alibaba-gray: #F5F5F5;
            --alibaba-dark-gray: #262626;
            --alibaba-text: #333333;
            --alibaba-light-gray: #FAFAFA;
            --alibaba-border: #E8E8E8;
            
            /* Yeni renk paleti */
            --primary-purple: #8B5CF6;
            --primary-orange: #F97316;
            --primary-blue: #3B82F6;
            --primary-green: #10B981;
            --primary-pink: #EC4899;
            --dark-bg: #1F2937;
            --light-bg: #F9FAFB;
            --border-color: #E5E7EB;
            --text-primary: #111827;
            --text-secondary: #6B7280;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--alibaba-light-gray);
            color: var(--alibaba-text);
            margin: 0;
            padding: 0;
        }
        
        /* Top Utility Bar */
        .top-utility-bar {
            background-color: #2D2D2D;
            color: #B0B0B0;
            padding: 8px 0;
            font-size: 12px;
        }
        
        .utility-links, .utility-right {
            display: flex;
            align-items: center;
            gap: 8px;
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
            border-bottom: 1px solid #E8E8E8;
            padding: 15px 0;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
        }
        
        .logo {
            text-decoration: none;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logo i {
            font-size: 32px;
            color: var(--primary-purple);
        }
        
        .logo-text {
            font-size: 32px;
            font-weight: 700;
            color: #333333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            letter-spacing: -1px;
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
        }
        
        .search-form {
            width: 100%;
            max-width: 600px;
        }
        
        .search-input-group {
            position: relative;
            display: flex;
        }
        
        .search-input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #E0E0E0;
            border-radius: 8px 0 0 8px;
            font-size: 14px;
            outline: none;
            background-color: #F8F8F8;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: #FF6A00;
            background-color: white;
        }
        
        .search-btn {
            background: #FF6A00;
            border: 1px solid #FF6A00;
            border-radius: 0 8px 8px 0;
            color: white;
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .search-btn:hover {
            background: #E55A00;
            border-color: var(--primary-orange);
        }
        
        /* User Actions */
        .user-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 24px;
        }
        
        .action-item {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: color 0.3s ease;
            flex-direction: column;
            padding: 8px 4px;
            position: relative;
        }
        
        .account-item {
            flex-direction: row;
            padding: 8px 12px;
            background: #F8F8F8;
            border-radius: 8px;
            border: 1px solid #E0E0E0;
        }
        
        .action-item:hover {
            color: #FF6A00;
        }
        
        .action-item i {
            font-size: 20px;
            color: #333333;
            transition: color 0.3s ease;
        }
        
        .action-item:hover i {
            color: #FF6A00;
        }
        
        .action-text {
            display: flex;
            flex-direction: column;
        }
        
        .action-label {
            font-size: 12px;
            color: var(--text-secondary);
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
        }
        
        .account-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            min-width: 280px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            margin-top: 8px;
        }
        
        .account-dropdown::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 20px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid white;
        }
        
        .account-item:hover .account-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-section {
            padding: 12px 0;
        }
        
        .premium-banner {
            background: linear-gradient(135deg, #FF6A00, #FF8C42);
            color: white;
            padding: 8px 16px;
            margin: -12px -1px 12px -1px;
            border-radius: 8px 8px 0 0;
            font-size: 12px;
            font-weight: 600;
        }
        
        .premium-benefit {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #F8F9FA;
            margin: 0 -1px;
            font-size: 13px;
            color: #333;
        }
        
        .premium-benefit i {
            color: #FF6A00;
            font-size: 16px;
        }
        
        .dropdown-divider {
            height: 1px;
            background: #E0E0E0;
            margin: 8px 0;
        }
        
        .dropdown-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }
        
        .dropdown-link:hover {
            background: #F8F9FA;
            color: #FF6A00;
        }
        
        .dropdown-link i {
            font-size: 16px;
            color: #666;
            width: 16px;
        }
        
        .dropdown-link:hover i {
            color: #FF6A00;
        }
        
        .logout-link {
            color: #DC3545 !important;
        }
        
        .logout-link:hover {
            background: #FFF5F5;
            color: #DC3545 !important;
        }
        
        .vendor-login {
            color: #FF6A00 !important;
        }
        
        .vendor-login:hover {
            background: #FFF8F5;
            color: #FF6A00 !important;
        }
        
        .location-link, .account-link {
            font-size: 12px;
            color: var(--primary-purple);
            text-decoration: none;
        }
        
        .account-links {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--primary-orange);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        
        /* Top Menu Strip */
        .top-menu-strip {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 15px 0;
        }
        
        .menu-items {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .menu-item:hover {
            transform: translateY(-2px);
        }
        
        .menu-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            background: linear-gradient(135deg, #8B5CF6, #EC4899);
        }
        
        .menu-text {
            font-size: 11px;
            color: var(--text-primary);
            text-align: center;
            font-weight: 500;
        }
        
        .menu-badge {
            font-size: 8px;
            color: white;
            padding: 2px 6px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        /* Subcategory Modal Styles */
        .subcategory-modal {
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }
        
        .subcategory-grid::-webkit-scrollbar {
            width: 6px;
        }
        
        .subcategory-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .subcategory-grid::-webkit-scrollbar-thumb {
            background: var(--primary-purple);
            border-radius: 10px;
        }
        
        .subcategory-grid::-webkit-scrollbar-thumb:hover {
            background: #7c3aed;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .utility-links, .utility-right {
                display: none;
            }
            
            .user-actions {
                gap: 10px;
            }
            
            .location-text, .account-text {
                display: none;
            }
            
            .menu-items {
                overflow-x: auto;
                gap: 15px;
            }
            
            .menu-item {
                min-width: 60px;
            }
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%) !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: none;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        
        .product-card {
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--alibaba-border);
            border-radius: 8px;
            background: white;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
            font-size: 0.85rem;
        }
        
        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
            border-color: var(--alibaba-orange);
        }
        
        .card-img-top-container {
            position: relative;
            overflow: hidden;
            height: 234px;
            background: #f8f9fa;
        }
        
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        
        .product-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .card-img-top-container a:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 0.75rem;
        }
        
        .card-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--alibaba-text);
            margin-bottom: 0.25rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .card-text {
            font-size: 0.75rem;
            color: #666;
            line-height: 1.3;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-height: calc(1.3em * 3);
        }
        
        .price {
            font-size: 1rem;
            font-weight: 700;
            color: var(--alibaba-orange);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border: none;
            border-radius: 4px;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--alibaba-dark-orange) 0%, #CC4A00 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.3);
        }
        
        .btn-outline-success {
            border-color: #52C41A;
            color: #52C41A;
            border-radius: 4px;
            font-weight: 600;
            padding: 0.3rem 0.6rem;
            font-size: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .btn-outline-success:hover {
            background-color: #52C41A;
            border-color: #52C41A;
            transform: translateY(-2px);
        }
        
        .rating {
            margin-bottom: 0.5rem;
            font-size: 0.75rem;
        }
        
        .rating .bi-star-fill {
            color: #FFD700;
            font-size: 0.75rem;
        }
        
        /* Banner Styles */
        .banner-card {
            transition: all 0.3s ease;
        }
        
        .banner-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }
        
        .promo-button:hover {
            border-color: #dc3545 !important;
            transform: scale(1.02);
        }
        
        .category-item:hover {
            border-color: #1976d2 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(25, 118, 210, 0.2);
        }
        
        .product-banner-card:hover {
            border-color: #dc3545 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.2);
        }

        /* Additional Banner Styles */
        .product-banner-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            border-color: #28a745 !important;
        }

        .product-banner-item:hover .bi-trophy,
        .product-banner-item:hover .bi-star,
        .product-banner-item:hover .bi-heart,
        .product-banner-item:hover .bi-gem {
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }

        .product-banner-item:hover .bi-tag,
        .product-banner-item:hover .bi-percent,
        .product-banner-item:hover .bi-fire,
        .product-banner-item:hover .bi-lightning {
            transform: scale(1.1);
            transition: transform 0.3s ease;
        }

        
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--alibaba-text);
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border-radius: 2px;
        }
        
        .footer {
            background: transparent;
            color: white;
            padding: 0;
        }
        
        .footer h5 {
            color: var(--alibaba-orange);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .container {
            max-width: 1400px;
        }
        
        
            @media (max-width: 768px) {
                .section-title {
                    font-size: 1.5rem;
                }
            }
            
            /* Vendor Cards */
            .vendor-card {
                border: 1px solid var(--border-color);
                transition: all 0.3s ease;
            }
            
            .vendor-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            }
            
            .vendor-logo-img {
                width: 60px;
                height: 60px;
                object-fit: cover;
                border-radius: 50%;
            }
            
            .vendor-logo-placeholder {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                background: var(--light-bg);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto;
            }
            
            .vendor-name {
                font-weight: 600;
                color: var(--text-primary);
                margin-bottom: 8px;
            }
            
        .vendor-description {
            font-size: 12px;
            line-height: 1.4;
        }
        
        /* Subcategory Children Scrollbar */
        .subcategory-children::-webkit-scrollbar {
            width: 6px;
        }
        
        .subcategory-children::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .subcategory-children::-webkit-scrollbar-thumb {
            background: var(--primary-purple);
            border-radius: 10px;
        }
        
        .subcategory-children::-webkit-scrollbar-thumb:hover {
            background: var(--primary-orange);
        }
        
        /* Mega menu positioning fix */
        .mega-menu-subcategories {
            position: relative;
        }
        
        .mega-menu-subcategory-wrapper:hover .subcategory-children {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Favorite Products Banner Styles */
        .favorite-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }
        
        .brand-logo-circle:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3) !important;
        }
        
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            transform: translateY(-50%) scale(1.1);
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Top Utility Bar -->
    <div class="top-utility-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="utility-links">
                        <a href="#" class="utility-link">İndirim Kuponlarım</a>
                        <span class="divider">|</span>
                        <a href="#" class="utility-link">Ticaret'te Satış Yap</a>
                        <span class="divider">|</span>
                        <a href="#" class="utility-link">Hakkımızda</a>
                        <span class="divider">|</span>
                        <a href="#" class="utility-link">Yardım & Destek</a>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <div class="utility-right">
                        <a href="#" class="utility-link premium">Ticaret Premium</a>
                        <span class="divider">|</span>
                        <a href="#" class="utility-link">Müşteri Hizmetleri</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-lg-2 col-md-3">
                    <div class="logo-section">
                        <a href="/" class="logo">
                            <i class="bi bi-shop-window"></i>
                            <span class="logo-text"><?php echo e(\App\Models\Setting::get('site_name', 'Boztech Epazar')); ?></span>
                        </a>
                    </div>
                </div>
                
                <!-- Search Bar -->
                <div class="col-lg-6 col-md-5">
                    <div class="search-section">
                        <form class="search-form">
                            <div class="search-input-group">
                                <input type="text" class="search-input" placeholder="Aradığınız ürün, kategori veya markayı yazınız">
                                <button type="submit" class="search-btn">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- User Actions -->
                <div class="col-lg-4 col-md-4">
                    <div class="user-actions">
                        <!-- Location -->
                        <div class="action-item location-item">
                            <i class="bi bi-geo-alt"></i>
                            <div class="location-text">
                                <span class="location-label">Teslimat Adresi</span>
                                <a href="#" class="location-link">Adres Ekle</a>
                            </div>
                        </div>
                        
                        <!-- Account -->
                        <div class="action-item account-item">
                            <i class="bi bi-person-circle"></i>
                            <div class="account-text">
                                <span class="account-label">Hesabım</span>
                                <div class="account-links">
                                    <a href="/register" class="account-link">Üye Ol</a>
                                    <span class="divider">|</span>
                                    <a href="/login" class="account-link">Giriş Yap</a>
                                    <span class="divider">|</span>
                                    <a href="/satici/login" class="account-link" style="color: #fd7e14;">Satıcı Girişi</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cart -->
                        <a href="<?php echo e(route('sepet.index')); ?>" class="action-item cart-item" style="position: relative; text-decoration: none; color: inherit;">
                            <i class="bi bi-cart3"></i>
                            <span class="cart-badge" id="cartCount"><?php echo e(session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0); ?></span>
                            <div class="cart-text">
                                <span class="cart-label">Sepetim</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Category Navigation with Mega Menu -->
    <nav class="category-nav" style="background: white; border-bottom: 1px solid var(--border-color); padding: 12px 0;">
        <div class="container">
            <div class="category-nav-content" style="display: flex; align-items: center; gap: 20px;">
                <!-- All Categories Button -->
                <div class="all-categories" style="position: relative;">
                    <button class="all-categories-btn" id="allCategoriesBtn" style="background: var(--primary-purple); color: white; border: none; padding: 10px 20px; border-radius: 6px; display: flex; align-items: center; gap: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                        <i class="bi bi-list" style="font-size: 1.2rem;"></i>
                        <span>Tüm kategoriler</span>
                        <i class="bi bi-chevron-down" style="font-size: 0.8rem; margin-left: 4px;"></i>
                    </button>
                    
                    <!-- Mega Menu -->
                    <div class="mega-menu" id="megaMenu" style="display: none; position: absolute; top: 100%; left: 0; width: 950px; background: white; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 1000; margin-top: 8px;">
                        <div class="mega-menu-content" style="display: flex; min-height: 400px;">
                            <!-- Left Side - Categories List -->
                            <div class="mega-menu-left" style="width: 280px; border-right: 1px solid var(--border-color); padding: 20px; background: #f8f9fa;">
                                <h3 class="mega-menu-title" style="font-size: 1.1rem; font-weight: 700; margin-bottom: 15px; color: var(--text-primary);">Kategoriler</h3>
                                <ul class="mega-menu-categories" style="list-style: none; padding: 0; margin: 0;">
                                    <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="mega-menu-category <?php echo e($index === 0 ? 'active' : ''); ?>" data-category-id="<?php echo e($category->id); ?>" style="padding: 12px 15px; margin-bottom: 5px; border-radius: 6px; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 40px; height: 40px; border-radius: 6px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($category->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($category->name . 'dark'), 0, 6)); ?>); flex-shrink: 0;">
                                            <?php if($category->image && file_exists(public_path('storage/categories/' . $category->image))): ?>
                                                <img src="<?php echo e($category->image_url); ?>" alt="<?php echo e($category->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                            <?php else: ?>
                                                <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($category->name)); ?>&size=128&background=<?php echo e(substr(md5($category->name), 0, 6)); ?>&color=fff&bold=true&format=svg" alt="<?php echo e($category->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                            <?php endif; ?>
                                        </div>
                                        <span class="mega-menu-category-name" style="font-size: 0.9rem; font-weight: 500;"><?php echo e($category->name); ?></span>
                                        <?php if($category->children && $category->children->count() > 0): ?>
                                        <i class="bi bi-chevron-right ms-auto" style="font-size: 0.8rem;"></i>
                                        <?php endif; ?>
                                    </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                            
                            <!-- Right Side - Subcategories -->
                            <div class="mega-menu-right" style="flex: 1; padding: 20px; overflow-y: auto; overflow-x: visible; max-height: 500px; position: relative;">
                                <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="mega-menu-subcategories <?php echo e($index === 0 ? 'active' : ''); ?>" id="subcategories-<?php echo e($category->id); ?>" style="<?php echo e($index !== 0 ? 'display: none;' : ''); ?>">
                                    <h4 style="font-size: 1rem; font-weight: 700; margin-bottom: 15px; color: var(--primary-purple);"><?php echo e($category->name); ?></h4>
                                    <?php if($category->children && $category->children->count() > 0): ?>
                                    <div class="row g-3">
                                        <?php $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-6">
                                            <div class="mega-menu-subcategory-wrapper" style="position: relative;">
                                                <a href="<?php echo e(route('categories.show', $child->slug)); ?>" class="mega-menu-subcategory" style="display: block; padding: 12px; border: 1px solid #e9ecef; border-radius: 8px; text-decoration: none; transition: all 0.3s ease;">
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($child->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($child->name . 'light'), 0, 6)); ?>); border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                            <?php if($child->image && file_exists(public_path('storage/categories/' . $child->image))): ?>
                                                                <img src="<?php echo e($child->image_url); ?>" alt="<?php echo e($child->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                            <?php else: ?>
                                                                <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($child->name)); ?>&size=128&background=<?php echo e(substr(md5($child->name), 0, 6)); ?>&color=fff&bold=true&format=svg" alt="<?php echo e($child->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                            <?php endif; ?>
                                                        </div>
                                                        <div style="flex: 1;">
                                                            <span class="mega-menu-subcategory-name" style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary); display: block;"><?php echo e($child->name); ?></span>
                                                            <?php if($child->children && $child->children->count() > 0): ?>
                                                            <span class="mega-menu-subcategory-count" style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo e($child->children->count()); ?> alt kategori</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php if($child->children && $child->children->count() > 0): ?>
                                                        <i class="bi bi-chevron-right" style="font-size: 0.8rem; color: var(--primary-purple);"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                </a>
                                                <?php if($child->children && $child->children->count() > 0): ?>
                                                <div class="subcategory-children" style="display: none; position: absolute; left: 100%; top: 0; margin-left: 10px; background: white; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; min-width: 280px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); z-index: 1001; max-height: 400px; overflow-y: auto;">
                                                    <h6 style="font-size: 0.9rem; font-weight: 700; color: var(--primary-purple); margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid #f0f0f0;"><?php echo e($child->name); ?></h6>
                                                    <?php $__currentLoopData = $child->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grandChild): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <a href="<?php echo e(route('categories.show', $grandChild->slug)); ?>" class="grandchild-link" style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; margin-bottom: 4px; font-size: 0.8rem; color: var(--text-primary); text-decoration: none; border-radius: 6px; transition: all 0.3s ease; background: #f8f9fa;">
                                                        <div style="width: 32px; height: 32px; border-radius: 6px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($grandChild->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($grandChild->name . 'bg'), 0, 6)); ?>); flex-shrink: 0;">
                                                            <?php if($grandChild->image && file_exists(public_path('storage/categories/' . $grandChild->image))): ?>
                                                                <img src="<?php echo e($grandChild->image_url); ?>" alt="<?php echo e($grandChild->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                            <?php else: ?>
                                                                <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(substr($grandChild->name, 0, 2))); ?>&size=64&background=<?php echo e(substr(md5($grandChild->name), 0, 6)); ?>&color=fff&bold=true&format=svg&font-size=0.4" alt="<?php echo e($grandChild->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                            <?php endif; ?>
                                                        </div>
                                                        <span><?php echo e($grandChild->name); ?></span>
                                                    </a>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="text-muted mt-2">Bu kategoride henüz alt kategori bulunmuyor</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Dynamic Top Menu -->
                <?php if(isset($topMenuItems) && $topMenuItems->count() > 0): ?>
                <div class="menu-items" style="display: flex; align-items: center; justify-content: space-evenly; flex: 1;">
                    <?php $__currentLoopData = $topMenuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="menu-item-wrapper" style="position: relative;">
                        <a href="<?php echo e($menuItem->category ? route('categories.show', $menuItem->category->slug) : '#'); ?>" class="menu-item" data-menu-id="<?php echo e($menuItem->id); ?>" style="display: flex; align-items: center; gap: 6px; text-decoration: none; color: var(--text-primary); font-size: 0.9rem; transition: all 0.3s ease;">
                            <?php if($menuItem->icon_image): ?>
                            <img src="<?php echo e(asset('storage/' . $menuItem->icon_image)); ?>" style="width: 24px; height: 24px; object-fit: cover; border-radius: 4px;" alt="<?php echo e($menuItem->title); ?>">
                            <?php elseif($menuItem->icon): ?>
                            <i class="bi <?php echo e($menuItem->icon); ?>" style="font-size: 1rem;"></i>
                            <?php endif; ?>
                            <span class="menu-text"><?php echo e($menuItem->title); ?></span>
                            <?php if($menuItem->badge_text): ?>
                            <span class="menu-badge" style="background-color: <?php echo e($menuItem->badge_color ?? '#FF6A00'); ?>; color: white; padding: 2px 6px; border-radius: 10px; font-size: 0.7rem; font-weight: 600;">
                                <?php echo e($menuItem->badge_text); ?>

                            </span>
                            <?php endif; ?>
                        </a>
                        
                        <?php if($menuItem->category && $menuItem->category->children && $menuItem->category->children->count() > 0): ?>
                        <!-- Subcategory Modal -->
                        <div class="subcategory-modal" id="modal-<?php echo e($menuItem->id); ?>" style="display: none; position: absolute; top: 100%; left: 50%; transform: translateX(-50%); margin-top: 10px; background: white; border: 1px solid var(--border-color); border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 1000; min-width: 600px; max-width: 800px; padding: 25px;">
                            <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0;">
                                <h5 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin: 0;"><?php echo e($menuItem->category->name); ?></h5>
                            </div>
                            <div class="subcategory-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; max-height: 450px; overflow-y: auto; padding-right: 10px;">
                                <?php $__currentLoopData = $menuItem->category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('categories.show', $subCategory->slug)); ?>" class="subcategory-item" style="display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 15px; border: 1px solid #e9ecef; border-radius: 10px; text-decoration: none; transition: all 0.3s ease; background: #fafbfc;">
                                    <div style="width: 70px; height: 70px; border-radius: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, <?php echo e('#' . substr(md5($subCategory->name), 0, 6)); ?>, <?php echo e('#' . substr(md5($subCategory->name . 'bg'), 0, 6)); ?>); flex-shrink: 0;">
                                        <?php if($subCategory->image && file_exists(public_path('storage/categories/' . $subCategory->image))): ?>
                                            <img src="<?php echo e($subCategory->image_url); ?>" alt="<?php echo e($subCategory->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php else: ?>
                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($subCategory->name)); ?>&size=128&background=<?php echo e(substr(md5($subCategory->name), 0, 6)); ?>&color=fff&bold=true&format=svg" alt="<?php echo e($subCategory->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                        <?php endif; ?>
                                    </div>
                                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary); text-align: center; line-height: 1.3;"><?php echo e($subCategory->name); ?></span>
                                    <?php if($subCategory->children && $subCategory->children->count() > 0): ?>
                                    <span style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo e($subCategory->children->count()); ?> kategori</span>
                                    <?php endif; ?>
                                </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f0f0f0; text-align: center;">
                                <a href="<?php echo e(route('categories.show', $menuItem->category->slug)); ?>" style="color: var(--primary-purple); font-weight: 600; text-decoration: none; font-size: 0.9rem;">
                                    Tüm <?php echo e($menuItem->category->name); ?> Kategorilerini Gör <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>


        <!-- Featured Products -->
    <section class="py-3" style="background: white;">
        <div class="container">
            <div class="featured-products-frame" style="background: white; border: 2px solid #e9ecef; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 1rem;">
                <h4 class="featured-products-title" style="font-size: 1.2rem; font-weight: 600; color: #333; margin-bottom: 1rem; margin-top: 0;">Öne Çıkan Ürünler</h4>
                <div class="row g-3">
                    <?php if($featuredProducts->count() > 0): ?>
                        <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-6 col-6">
                        <div class="card product-card h-100">
                            <div class="card-img-top-container">
                                <a href="/urun/<?php echo e($product->slug); ?>" class="d-block">
                                    <img src="<?php echo e($product->main_image ?? 'https://via.placeholder.com/300x300?text=Ürün+Resmi'); ?>" 
                                         alt="<?php echo e($product->name); ?>" 
                                         class="card-img-top">
                                </a>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo e($product->name); ?></h5>
                                <p class="card-text text-muted"><?php echo e(Str::limit($product->description, 100)); ?></p>
                                <div class="rating mb-2">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    <?php endfor; ?>
                                    <span class="ms-2 text-muted">(4.5)</span>
                                </div>
                                <div class="price mb-3">
                                    <?php if($product->compare_price && $product->compare_price < $product->price): ?>
                                        <div style="text-decoration: line-through; color: #999; font-size: 0.9rem; margin-bottom: 0.25rem;">
                                            <?php echo e(number_format($product->price, 0, ',', '.')); ?> ₺
                                        </div>
                                        <div style="color: #dc3545; font-size: 1.2rem; font-weight: 700;">
                                            <?php echo e(number_format($product->compare_price, 0, ',', '.')); ?> ₺
                                        </div>
                                    <?php else: ?>
                                        <div style="color: var(--alibaba-orange); font-size: 1.2rem; font-weight: 700;">
                                            <?php echo e(number_format($product->price, 0, ',', '.')); ?> ₺
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mt-auto">
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-outline-success add-to-cart" data-product-id="<?php echo e($product->id); ?>">
Sepete Ekle
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <!-- Eğer veritabanında ürün yoksa, örnek ürünler göster -->
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
                            <h4 class="mt-3 text-muted">Henüz ürün bulunmuyor</h4>
                            <p class="text-muted">Admin panelinden ürün ekleyerek başlayabilirsiniz.</p>
                            <a href="/admin/products" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Ürün Ekle
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Product Banners -->
    <section class="py-2" style="background: white;">
        <div class="container">
            <div class="row g-3">
                <!-- Çok Satılanlar Banner -->
                <div class="col-lg-3 col-md-6">
                    <div class="banner-card" style="background: white; border-radius: 12px; padding: 0.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: 100%;">
                        <h4 class="banner-title" style="font-size: 1rem; font-weight: 700; color: #28a745; margin-bottom: 0.75rem; text-align: center;">Çok Satılanlar</h4>
                        
                        <!-- Products Grid -->
                        <div class="row g-2">
                            <?php if(isset($bestSellers) && count($bestSellers) > 0): ?>
                                <?php $__currentLoopData = $bestSellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="<?php echo e($product->main_image ?? 'https://via.placeholder.com/50x50?text=Ürün'); ?>"
                                                 alt="<?php echo e($product->name); ?>"
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem; line-height: 1.2; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; min-height: 2em;">
                                            <?php echo e($product->name); ?>

                                        </h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #28a745;">
                                            <?php echo e(number_format($product->price, 2, ',', '.')); ?>₺
                                        </div>
                                        <div style="font-size: 0.6rem; color: #666; margin-top: 0.1rem;">
                                            <?php echo e($product->sale_count); ?> satış
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <!-- Fallback ürünler -->
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100&h=100&fit=crop" alt="En Çok Satan" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">En Çok Satan</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #28a745;">150₺</div>
                                        <div style="font-size: 0.6rem; color: #666; margin-top: 0.1rem;">125 satış</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=100&h=100&fit=crop" alt="Popüler Ürün" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Popüler Ürün</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #28a745;">89₺</div>
                                        <div style="font-size: 0.6rem; color: #666; margin-top: 0.1rem;">98 satış</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100&h=100&fit=crop" alt="Favori Ürün" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Favori Ürün</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #28a745;">250₺</div>
                                        <div style="font-size: 0.6rem; color: #666; margin-top: 0.1rem;">87 satış</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #f8f9fa;">
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1560343090-f0409e92791a?w=100&h=100&fit=crop" alt="Özel Ürün" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Özel Ürün</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #28a745;">320₺</div>
                                        <div style="font-size: 0.6rem; color: #666; margin-top: 0.1rem;">76 satış</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- İndirimdeki Ürünler Banner -->
                <div class="col-lg-3 col-md-6">
                    <div class="banner-card" style="background: white; border-radius: 12px; padding: 0.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: 100%;">
                        <h4 class="banner-title" style="font-size: 1rem; font-weight: 700; color: #dc3545; margin-bottom: 0.75rem; text-align: center;">İndirimdeki Ürünler</h4>
                        
                        <!-- Products Grid -->
                        <div class="row g-2">
                            <?php if(isset($discountedProducts) && count($discountedProducts) > 0): ?>
                                <?php $__currentLoopData = $discountedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $discount = $product->price > 0 ? round((($product->price - $product->compare_price) / $product->price) * 100) : 0;
                                ?>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff5f5; position: relative;">
                                        <?php if($discount > 0): ?>
                                        <div style="position: absolute; top: 0.3rem; right: 0.3rem; background: #dc3545; color: white; padding: 0.1rem 0.3rem; border-radius: 8px; font-size: 0.5rem; font-weight: 700;">
                                            -<?php echo e($discount); ?>%
                                        </div>
                                        <?php endif; ?>
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="<?php echo e($product->main_image ?? 'https://via.placeholder.com/50x50?text=Ürün'); ?>"
                                                 alt="<?php echo e($product->name); ?>"
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem; line-height: 1.2; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; min-height: 2em;">
                                            <?php echo e($product->name); ?>

                                        </h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #dc3545;">
                                            <?php echo e(number_format($product->compare_price, 2, ',', '.')); ?>₺
                                        </div>
                                        <div style="font-size: 0.6rem; color: #666; text-decoration: line-through;">
                                            <?php echo e(number_format($product->price, 2, ',', '.')); ?>₺
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <!-- Fallback ürünler -->
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff5f5; position: relative;">
                                        <div style="position: absolute; top: 0.3rem; right: 0.3rem; background: #dc3545; color: white; padding: 0.1rem 0.3rem; border-radius: 8px; font-size: 0.5rem; font-weight: 700;">
                                            -50%
                                        </div>
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=100&h=100&fit=crop" alt="Süper İndirim" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Süper İndirim</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #dc3545;">75₺</div>
                                        <div style="font-size: 0.6rem; color: #666; text-decoration: line-through;">150₺</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff5f5; position: relative;">
                                        <div style="position: absolute; top: 0.3rem; right: 0.3rem; background: #dc3545; color: white; padding: 0.1rem 0.3rem; border-radius: 8px; font-size: 0.5rem; font-weight: 700;">
                                            -30%
                                        </div>
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100&h=100&fit=crop" alt="Fırsat Ürün" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Fırsat Ürün</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #dc3545;">140₺</div>
                                        <div style="font-size: 0.6rem; color: #666; text-decoration: line-through;">200₺</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff5f5; position: relative;">
                                        <div style="position: absolute; top: 0.3rem; right: 0.3rem; background: #dc3545; color: white; padding: 0.1rem 0.3rem; border-radius: 8px; font-size: 0.5rem; font-weight: 700;">
                                            -25%
                                        </div>
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=100&h=100&fit=crop" alt="Ateşli Fırsat" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Ateşli Fırsat</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #dc3545;">180₺</div>
                                        <div style="font-size: 0.6rem; color: #666; text-decoration: line-through;">240₺</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff5f5; position: relative;">
                                        <div style="position: absolute; top: 0.3rem; right: 0.3rem; background: #dc3545; color: white; padding: 0.1rem 0.3rem; border-radius: 8px; font-size: 0.5rem; font-weight: 700;">
                                            -40%
                                        </div>
                                        <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                            <img src="https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=100&h=100&fit=crop" alt="Şimşek İndirim" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Şimşek İndirim</h6>
                                        <div style="font-size: 0.75rem; font-weight: 700; color: #dc3545;">120₺</div>
                                        <div style="font-size: 0.6rem; color: #666; text-decoration: line-through;">200₺</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Tüm Kategoriler Banner -->
                <div class="col-lg-3 col-md-6">
                    <div class="banner-card" style="background: white; border-radius: 12px; padding: 0.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: 100%;">
                        <h4 class="banner-title" style="font-size: 1rem; font-weight: 700; color: #1976d2; margin-bottom: 0.75rem; text-align: center;">Tüm Kategoriler</h4>
                        
                        <!-- Random Products Grid -->
                        <div class="row g-2">
                            <?php if(isset($randomProducts) && count($randomProducts) > 0): ?>
                                <?php $__currentLoopData = $randomProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-6">
                                        <div class="category-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease;">
                                            <div style="width: 70px; height: 70px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: #f8f9fa;">
                                                <img src="<?php echo e($product->main_image ?? 'https://via.placeholder.com/70x70?text=Ürün'); ?>"
                                                     alt="<?php echo e($product->name); ?>"
                                                     style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <span style="font-size: 0.6rem; font-weight: 500; color: #333; display: block; line-height: 1.2;">
                                                <?php echo e(Str::limit($product->name, 15)); ?>

                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <!-- Fallback kategoriler -->
                                <div class="col-6">
                                    <div class="category-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease;">
                                        <div style="width: 70px; height: 70px; background: #e3f2fd; border-radius: 6px; margin: 0 auto 0.3rem; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-house" style="font-size: 2rem; color: #1976d2;"></i>
                                        </div>
                                        <span style="font-size: 0.65rem; font-weight: 500; color: #333;">Ev & Yaşam</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="category-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease;">
                                        <div style="width: 70px; height: 70px; background: #ffebee; border-radius: 6px; margin: 0 auto 0.3rem; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-paint-bucket" style="font-size: 2rem; color: #d32f2f;"></i>
                                        </div>
                                        <span style="font-size: 0.65rem; font-weight: 500; color: #333;">Giyim</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="category-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease;">
                                        <div style="width: 70px; height: 70px; background: #f3e5f5; border-radius: 6px; margin: 0 auto 0.3rem; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-laptop" style="font-size: 2rem; color: #7b1fa2;"></i>
                                        </div>
                                        <span style="font-size: 0.65rem; font-weight: 500; color: #333;">Elektronik</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="category-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease;">
                                        <div style="width: 70px; height: 70px; background: #e8f5e8; border-radius: 6px; margin: 0 auto 0.3rem; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-trophy" style="font-size: 2rem; color: #388e3c;"></i>
                                        </div>
                                        <span style="font-size: 0.65rem; font-weight: 500; color: #333;">Spor</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Yeni Ürünler Banner -->
                <div class="col-lg-3 col-md-6">
                    <div class="banner-card" style="background: white; border-radius: 12px; padding: 0.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); height: 100%;">
                        <h4 class="banner-title" style="font-size: 1rem; font-weight: 700; color: #ff6b00; margin-bottom: 0.75rem; text-align: center;">Yeni Ürünler</h4>
                        
                        <!-- Products Grid -->
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff8f0;">
                                    <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100&h=100&fit=crop" alt="Yeni Ürün 1" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Yeni Ürün 1</h6>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: #ff6b00;">299₺</div>
                                    <div style="font-size: 0.6rem; color: #ff6b00; margin-top: 0.1rem;">YENİ!</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff8f0;">
                                    <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100&h=100&fit=crop" alt="Yeni Ürün 2" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Yeni Ürün 2</h6>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: #ff6b00;">199₺</div>
                                    <div style="font-size: 0.6rem; color: #ff6b00; margin-top: 0.1rem;">YENİ!</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff8f0;">
                                    <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                        <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=100&h=100&fit=crop" alt="Yeni Ürün 3" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Yeni Ürün 3</h6>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: #ff6b00;">399₺</div>
                                    <div style="font-size: 0.6rem; color: #ff6b00; margin-top: 0.1rem;">YENİ!</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="product-banner-item" style="text-align: center; padding: 0.5rem; border: 1px solid #e9ecef; border-radius: 6px; transition: all 0.3s ease; background: #fff8f0;">
                                    <div style="width: 50px; height: 50px; border-radius: 6px; margin: 0 auto 0.3rem; overflow: hidden; background: white;">
                                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100&h=100&fit=crop" alt="Yeni Ürün 4" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <h6 style="font-size: 0.65rem; font-weight: 600; color: #333; margin-bottom: 0.2rem;">Yeni Ürün 4</h6>
                                    <div style="font-size: 0.75rem; font-weight: 700; color: #ff6b00;">149₺</div>
                                    <div style="font-size: 0.6rem; color: #ff6b00; margin-top: 0.1rem;">YENİ!</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- En Çok Favorilenen Ürünler Banner -->
    <section class="py-4" style="background: white;">
        <div class="container">
            <div class="row g-4">
                <!-- Sol Taraf - Büyük Banner -->
                <div class="col-lg-5">
                    <div class="favorite-banner" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 2rem; height: 100%; min-height: 450px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                        <!-- Dekoratif Kalp -->
                        <div style="position: absolute; right: -50px; top: 50%; transform: translateY(-50%); width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <div style="font-size: 8rem; color: rgba(255,255,255,0.2);">❤</div>
                        </div>
                        
                        <!-- İçerik -->
                        <div style="position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <h2 style="color: white; font-size: 2rem; font-weight: 700; margin-bottom: 1rem; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                    En Çok Favorilenen Ürünler
                                    <i class="bi bi-chevron-right" style="font-size: 1.5rem;"></i>
                                </h2>
                                <p style="color: rgba(255,255,255,0.95); font-size: 1.1rem; margin-bottom: 2rem; max-width: 350px;">
                                    Müşterilerimizin en çok beğendiği ve favori listelerine eklediği ürünler
                                </p>
                            </div>
                            
                            <!-- Model Görselleri Placeholder -->
                            <div style="display: flex; gap: 1rem; align-items: flex-end;">
                                <div style="width: 140px; height: 180px; background: rgba(255,255,255,0.2); border-radius: 15px; backdrop-filter: blur(10px); display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.3);">
                                    <i class="bi bi-person" style="font-size: 4rem; color: rgba(255,255,255,0.6);"></i>
                                </div>
                                <div style="width: 140px; height: 200px; background: rgba(255,255,255,0.25); border-radius: 15px; backdrop-filter: blur(10px); display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.3);">
                                    <i class="bi bi-person" style="font-size: 4rem; color: rgba(255,255,255,0.6);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sağ Taraf - Ürün Carousel -->
                <div class="col-lg-7">
                    <div id="favoriteProductsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                        <div class="carousel-inner" style="border-radius: 15px; overflow: hidden;">
                            <?php if(isset($featuredProducts) && $featuredProducts->count() > 0): ?>
                                <?php
                                    $chunks = $featuredProducts->chunk(3);
                                ?>
                                <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>">
                                    <div class="row g-3 p-3" style="background: #f8f9fa;">
                                        <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-4">
                                            <div class="favorite-product-card" style="background: white; border-radius: 12px; padding: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%; transition: all 0.3s ease; position: relative;">
                                                <div style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                                                    <i class="bi bi-heart-fill" style="color: #e91e63; font-size: 1.2rem;"></i>
                                                </div>
                                                <span class="badge" style="position: absolute; top: 10px; left: 10px; background: #667eea; color: white; font-size: 0.7rem; padding: 0.3rem 0.6rem; border-radius: 8px;">ÜCRETSİZ KARGO</span>
                                                <div style="width: 100%; height: 150px; border-radius: 10px; overflow: hidden; margin-bottom: 1rem; background: #f8f9fa;">
                                                    <img src="<?php echo e($product->main_image ?? 'https://via.placeholder.com/200x200?text=Ürün'); ?>" 
                                                         alt="<?php echo e($product->name); ?>" 
                                                         style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <h6 style="font-size: 0.85rem; font-weight: 600; color: #333; margin-bottom: 0.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.5em;">
                                                    <?php echo e($product->name); ?>

                                                </h6>
                                                <div class="d-flex align-items-center gap-1 mb-2">
                                                    <?php for($i = 0; $i < 5; $i++): ?>
                                                        <i class="bi bi-star-fill" style="color: #ffc107; font-size: 0.7rem;"></i>
                                                    <?php endfor; ?>
                                                    <span style="font-size: 0.75rem; color: #666;">(<?php echo e(rand(300, 900)); ?>)</span>
                                                </div>
                                                <div style="font-size: 1.1rem; font-weight: 700; color: #667eea; margin-bottom: 0.5rem;">
                                                    <?php echo e(number_format($product->price, 0, ',', '.')); ?> TL
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="carousel-item active">
                                    <div class="row g-3 p-3" style="background: #f8f9fa;">
                                        <?php for($i = 0; $i < 3; $i++): ?>
                                        <div class="col-md-4">
                                            <div class="favorite-product-card" style="background: white; border-radius: 12px; padding: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%; position: relative;">
                                                <div style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                                                    <i class="bi bi-heart-fill" style="color: #e91e63; font-size: 1.2rem;"></i>
                                                </div>
                                                <span class="badge" style="position: absolute; top: 10px; left: 10px; background: #667eea; color: white; font-size: 0.7rem; padding: 0.3rem 0.6rem; border-radius: 8px;">ÜCRETSİZ KARGO</span>
                                                <div style="width: 100%; height: 150px; border-radius: 10px; overflow: hidden; margin-bottom: 1rem; background: #f8f9fa;">
                                                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300&h=300&fit=crop" alt="Örnek Ürün" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <h6 style="font-size: 0.85rem; font-weight: 600; color: #333; margin-bottom: 0.5rem; min-height: 2.5em;">
                                                    Örnek Favori Ürün <?php echo e($i + 1); ?>

                                                </h6>
                                                <div class="d-flex align-items-center gap-1 mb-2">
                                                    <?php for($j = 0; $j < 5; $j++): ?>
                                                        <i class="bi bi-star-fill" style="color: #ffc107; font-size: 0.7rem;"></i>
                                                    <?php endfor; ?>
                                                    <span style="font-size: 0.75rem; color: #666;">(521)</span>
                                                </div>
                                                <div style="font-size: 1.1rem; font-weight: 700; color: #667eea;">
                                                    <?php echo e(number_format(rand(2000, 3000), 0, ',', '.')); ?> TL
                                                </div>
                                            </div>
                                        </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Carousel Controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#favoriteProductsCarousel" data-bs-slide="prev" style="width: 50px; height: 50px; background: white; border-radius: 50%; top: 50%; transform: translateY(-50%); opacity: 1; box-shadow: 0 4px 15px rgba(0,0,0,0.15); left: -25px;">
                            <i class="bi bi-chevron-left" style="color: #667eea; font-size: 1.5rem; font-weight: 700;"></i>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#favoriteProductsCarousel" data-bs-slide="next" style="width: 50px; height: 50px; background: white; border-radius: 50%; top: 50%; transform: translateY(-50%); opacity: 1; box-shadow: 0 4px 15px rgba(0,0,0,0.15); right: -25px;">
                            <i class="bi bi-chevron-right" style="color: #667eea; font-size: 1.5rem; font-weight: 700;"></i>
                        </button>
                    </div>
                    
                    <!-- Marka Logoları -->
                    <div class="brand-logos mt-4" style="background: white; border-radius: 15px; padding: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                        <div class="row g-3 align-items-center">
                            <div class="col text-center">
                                <div class="brand-logo-circle" style="width: 80px; height: 80px; border-radius: 50%; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto; transition: all 0.3s ease; cursor: pointer;">
                                    <i class="bi bi-star-fill" style="font-size: 2rem; color: #667eea;"></i>
                                </div>
                            </div>
                            <div class="col text-center">
                                <div class="brand-logo-circle" style="width: 80px; height: 80px; border-radius: 50%; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto; transition: all 0.3s ease; cursor: pointer;">
                                    <i class="bi bi-award-fill" style="font-size: 2rem; color: #764ba2;"></i>
                                </div>
                            </div>
                            <div class="col text-center">
                                <div class="brand-logo-circle" style="width: 80px; height: 80px; border-radius: 50%; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto; transition: all 0.3s ease; cursor: pointer;">
                                    <i class="bi bi-gem" style="font-size: 2rem; color: #e91e63;"></i>
                                </div>
                            </div>
                            <div class="col text-center">
                                <div class="brand-logo-circle" style="width: 80px; height: 80px; border-radius: 50%; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto; transition: all 0.3s ease; cursor: pointer;">
                                    <i class="bi bi-lightning-fill" style="font-size: 2rem; color: #ff9800;"></i>
                                </div>
                            </div>
                            <div class="col text-center">
                                <div class="brand-logo-circle" style="width: 80px; height: 80px; border-radius: 50%; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto; transition: all 0.3s ease; cursor: pointer;">
                                    <i class="bi bi-shield-fill-check" style="font-size: 2rem; color: #4caf50;"></i>
                                </div>
                            </div>
                            <div class="col text-center">
                                <button type="button" class="brand-logo-circle" style="width: 80px; height: 80px; border-radius: 50%; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto; transition: all 0.3s ease; cursor: pointer; border: none;">
                                    <i class="bi bi-arrow-right" style="font-size: 1.5rem; color: #667eea;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Vendors Section -->
    <?php if($topVendors->count() > 0): ?>
    <section class="py-3" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Öne Çıkan Satıcılar</h2>
            <div class="row g-4">
                <?php $__currentLoopData = $topVendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="card vendor-card h-100 text-center">
                        <div class="card-body">
                            <div class="vendor-logo mb-3">
                                <?php if($vendor->logo): ?>
                                    <img src="<?php echo e($vendor->logo); ?>" alt="<?php echo e($vendor->business_name); ?>" class="vendor-logo-img">
                                <?php else: ?>
                                    <div class="vendor-logo-placeholder">
                                        <i class="bi bi-building fs-1 text-primary"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h6 class="vendor-name"><?php echo e($vendor->business_name); ?></h6>
                            <p class="vendor-description text-muted small"><?php echo e(Str::limit($vendor->description, 50)); ?></p>
                            <div class="vendor-rating mb-2">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star-fill text-warning"></i>
                                <?php endfor; ?>
                                <span class="ms-1 text-muted small">(4.8)</span>
                            </div>
                            <a href="/satici/<?php echo e($vendor->slug ?? $vendor->id); ?>" class="btn btn-outline-primary btn-sm">
                                Mağazayı Ziyaret Et
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script>
        // ===================================
        // Mega Menu Functionality
        // ===================================
        document.addEventListener('DOMContentLoaded', function() {
            const allCategoriesBtn = document.getElementById('allCategoriesBtn');
            const allCategoriesContainer = document.querySelector('.all-categories');
            const megaMenu = document.getElementById('megaMenu');
            const megaMenuCategories = document.querySelectorAll('.mega-menu-category');
            
            let isMouseOverMenu = false;
            let isMouseOverButton = false;
            
            // Show mega menu on button hover
            allCategoriesBtn.addEventListener('mouseenter', function(e) {
                isMouseOverButton = true;
                megaMenu.style.display = 'block';
            });
            
            allCategoriesBtn.addEventListener('mouseleave', function(e) {
                isMouseOverButton = false;
                // Biraz bekle, belki kullanıcı mega menüye geçiyor
                setTimeout(function() {
                    if (!isMouseOverMenu && !isMouseOverButton) {
                        megaMenu.style.display = 'none';
                    }
                }, 100);
            });
            
            // Mega menünün üzerine gelince açık tut
            megaMenu.addEventListener('mouseenter', function(e) {
                isMouseOverMenu = true;
                megaMenu.style.display = 'block';
            });
            
            megaMenu.addEventListener('mouseleave', function(e) {
                isMouseOverMenu = false;
                // Biraz bekle, belki kullanıcı butona geri dönüyor
                setTimeout(function() {
                    if (!isMouseOverMenu && !isMouseOverButton) {
                        megaMenu.style.display = 'none';
                    }
                }, 100);
            });
            
            // Close mega menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!megaMenu.contains(e.target) && !allCategoriesBtn.contains(e.target)) {
                    megaMenu.style.display = 'none';
                    isMouseOverMenu = false;
                    isMouseOverButton = false;
                }
            });
            
            // Handle category hover/click - show subcategories
            megaMenuCategories.forEach(function(category) {
                category.addEventListener('mouseenter', function() {
                    const categoryId = this.getAttribute('data-category-id');
                    
                    // Remove active class from all categories
                    megaMenuCategories.forEach(cat => cat.classList.remove('active'));
                    
                    // Add active class to current category
                    this.classList.add('active');
                    
                    // Hide all subcategories
                    const allSubcategories = document.querySelectorAll('.mega-menu-subcategories');
                    allSubcategories.forEach(sub => {
                        sub.style.display = 'none';
                        sub.classList.remove('active');
                    });
                    
                    // Show current subcategories
                    const currentSubcategories = document.getElementById('subcategories-' + categoryId);
                    if (currentSubcategories) {
                        currentSubcategories.style.display = 'block';
                        currentSubcategories.classList.add('active');
                    }
                });
            });
            
            // Add hover effect styles
            megaMenuCategories.forEach(function(category) {
                category.addEventListener('mouseenter', function() {
                    this.style.background = 'white';
                    this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
                });
                
                category.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('active')) {
                        this.style.background = '';
                        this.style.boxShadow = '';
                    }
                });
            });
            
            // Add hover effect for subcategories and show their children
            const subcategoryWrappers = document.querySelectorAll('.mega-menu-subcategory-wrapper');
            subcategoryWrappers.forEach(function(wrapper) {
                const link = wrapper.querySelector('.mega-menu-subcategory');
                const childrenContainer = wrapper.querySelector('.subcategory-children');
                let hideTimeout;
                
                if (!link) return;
                
                // Hover on subcategory link
                link.addEventListener('mouseenter', function() {
                    // Clear any pending hide timeout
                    if (hideTimeout) {
                        clearTimeout(hideTimeout);
                    }
                    
                    this.style.borderColor = 'var(--primary-purple)';
                    this.style.background = '#f8f5ff';
                    this.style.transform = 'translateX(5px)';
                    this.style.boxShadow = '0 2px 8px rgba(139, 92, 246, 0.2)';
                    
                    // Show children if they exist
                    if (childrenContainer) {
                        childrenContainer.style.display = 'block';
                    }
                });
                
                link.addEventListener('mouseleave', function(e) {
                    const wrapper = this.closest('.mega-menu-subcategory-wrapper');
                    const childrenContainer = wrapper ? wrapper.querySelector('.subcategory-children') : null;
                    
                    // Check if mouse is moving to children container
                    const isMovingToChildren = childrenContainer && (childrenContainer.contains(e.relatedTarget) || childrenContainer === e.relatedTarget);
                    
                    if (!isMovingToChildren) {
                        this.style.borderColor = '#e9ecef';
                        this.style.background = '';
                        this.style.transform = '';
                        this.style.boxShadow = '';
                        
                        // Hide children with a delay
                        hideTimeout = setTimeout(function() {
                            if (childrenContainer) {
                                childrenContainer.style.display = 'none';
                            }
                        }, 200);
                    }
                });
                
                // Keep children visible when hovering over them
                if (childrenContainer) {
                    childrenContainer.addEventListener('mouseenter', function() {
                        if (hideTimeout) {
                            clearTimeout(hideTimeout);
                        }
                        this.style.display = 'block';
                        
                        // Keep parent link styled
                        link.style.borderColor = 'var(--primary-purple)';
                        link.style.background = '#f8f5ff';
                        link.style.boxShadow = '0 2px 8px rgba(139, 92, 246, 0.2)';
                    });
                    
                    childrenContainer.addEventListener('mouseleave', function(e) {
                        // Check if mouse is moving back to the parent link
                        const isMovingToLink = link.contains(e.relatedTarget) || link === e.relatedTarget;
                        
                        if (!isMovingToLink) {
                            link.style.borderColor = '#e9ecef';
                            link.style.background = '';
                            link.style.transform = '';
                            link.style.boxShadow = '';
                            
                            hideTimeout = setTimeout(() => {
                                this.style.display = 'none';
                            }, 200);
                        }
                    });
                }
            });
            
            // Add hover effect for grandchild links
            const grandchildLinks = document.querySelectorAll('.grandchild-link');
            grandchildLinks.forEach(function(link) {
                link.addEventListener('mouseenter', function() {
                    this.style.background = 'var(--primary-purple)';
                    this.style.color = 'white';
                    this.style.transform = 'translateX(5px)';
                    this.style.boxShadow = '0 2px 8px rgba(139, 92, 246, 0.3)';
                });
                
                link.addEventListener('mouseleave', function() {
                    this.style.background = '#f8f9fa';
                    this.style.color = 'var(--text-primary)';
                    this.style.transform = '';
                    this.style.boxShadow = '';
                });
            });
            
            // Add hover effect and modal functionality for menu items
            const menuItems = document.querySelectorAll('.menu-item');
            let activeModal = null;
            let modalTimeout = null;
            
            menuItems.forEach(function(item) {
                const wrapper = item.closest('.menu-item-wrapper');
                const modal = wrapper ? wrapper.querySelector('.subcategory-modal') : null;
                
                item.addEventListener('mouseenter', function() {
                    this.style.color = 'var(--primary-purple)';
                    this.style.transform = 'translateY(-2px)';
                    
                    // Clear any pending hide timeout
                    if (modalTimeout) {
                        clearTimeout(modalTimeout);
                        modalTimeout = null;
                    }
                    
                    // Show modal if it exists
                    if (modal) {
                        // Hide any other active modal
                        if (activeModal && activeModal !== modal) {
                            activeModal.style.display = 'none';
                        }
                        
                        modal.style.display = 'block';
                        activeModal = modal;
                    }
                });
                
                item.addEventListener('mouseleave', function(e) {
                    // Check if mouse is moving to the modal
                    const isMovingToModal = modal && (modal.contains(e.relatedTarget) || modal === e.relatedTarget);
                    
                    if (!isMovingToModal) {
                        this.style.color = 'var(--text-primary)';
                        this.style.transform = '';
                        
                        if (modal) {
                            modalTimeout = setTimeout(() => {
                                modal.style.display = 'none';
                                if (activeModal === modal) {
                                    activeModal = null;
                                }
                            }, 200);
                        }
                    } else {
                        this.style.color = 'var(--text-primary)';
                        this.style.transform = '';
                    }
                });
                
                // Keep modal open when hovering over it
                if (modal) {
                    modal.addEventListener('mouseenter', function() {
                        if (modalTimeout) {
                            clearTimeout(modalTimeout);
                            modalTimeout = null;
                        }
                        this.style.display = 'block';
                        item.style.color = 'var(--primary-purple)';
                    });
                    
                    modal.addEventListener('mouseleave', function(e) {
                        // Check if mouse is moving back to the menu item
                        const isMovingToItem = item.contains(e.relatedTarget) || item === e.relatedTarget;
                        
                        if (!isMovingToItem) {
                            item.style.color = 'var(--text-primary)';
                            
                            modalTimeout = setTimeout(() => {
                                this.style.display = 'none';
                                if (activeModal === this) {
                                    activeModal = null;
                                }
                            }, 200);
                        }
                    });
                    
                    // Add hover effects for subcategory items
                    const subItems = modal.querySelectorAll('.subcategory-item');
                    subItems.forEach(function(subItem) {
                        subItem.addEventListener('mouseenter', function() {
                            this.style.transform = 'translateY(-5px)';
                            this.style.boxShadow = '0 4px 15px rgba(139, 92, 246, 0.2)';
                            this.style.borderColor = 'var(--primary-purple)';
                            this.style.background = '#f8f5ff';
                        });
                        
                        subItem.addEventListener('mouseleave', function() {
                            this.style.transform = '';
                            this.style.boxShadow = '';
                            this.style.borderColor = '#e9ecef';
                            this.style.background = '#fafbfc';
                        });
                    });
                }
            });
        });
        
        // ===================================
        // Add to cart functionality
        // ===================================
        document.addEventListener('click', function(e) {
            if (e.target.matches('button.add-to-cart') || e.target.closest('button.add-to-cart')) {
                e.preventDefault();
                const button = e.target.matches('button.add-to-cart') ? e.target : e.target.closest('button.add-to-cart');
                const productId = button.dataset.productId;
                
                // Add to cart via AJAX
                fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update cart count
                        const cartCount = document.querySelector('#cartCount');
                        if (cartCount) {
                            cartCount.textContent = data.cart_count;
                        }
                        
                        // Show success message
                        showNotification('Ürün sepete eklendi!', 'success');
                    } else {
                        showNotification('Hata: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Bir hata oluştu', 'error');
                });
            }
        });

        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
            notification.style.cssText = `
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            `;
            notification.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/welcome.blade.php ENDPATH**/ ?>