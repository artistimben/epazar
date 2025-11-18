@extends('layouts.app')

@section('title', 'Ürünler - Ticaret Marketplace')

@section('description', 'Binlerce ürün arasından ihtiyacınız olanı bulun. Kaliteli ürünler, uygun fiyatlar.')

@section('styles')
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
            background-color: var(--dark-bg);
            color: white;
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
            border-bottom: 1px solid var(--border-color);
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
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-purple);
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
            border: 2px solid var(--primary-purple);
            border-radius: 25px 0 0 25px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }
        
        .search-input:focus {
            border-color: var(--primary-orange);
        }
        
        .search-btn {
            background: var(--primary-purple);
            border: 2px solid var(--primary-purple);
            border-radius: 0 25px 25px 0;
            color: white;
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .search-btn:hover {
            background: var(--primary-orange);
            border-color: var(--primary-orange);
        }
        
        /* User Actions */
        .user-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 20px;
        }
        
        .action-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .action-item:hover {
            color: var(--primary-purple);
        }
        
        .action-item i {
            font-size: 20px;
            color: var(--primary-purple);
        }
        
        .location-text, .account-text, .cart-text {
            display: flex;
            flex-direction: column;
        }
        
        .location-label, .account-label, .cart-label {
            font-size: 12px;
            color: var(--text-secondary);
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
        
        /* Category Navigation */
        .category-nav {
            background: var(--light-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 12px 0;
        }
        
        .category-nav-content {
            display: flex;
            align-items: center;
            gap: 30px;
        }
        
        .all-categories-btn {
            background: var(--primary-purple);
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .all-categories-btn:hover {
            background: var(--primary-orange);
        }
        
        .new-badge {
            background: var(--primary-orange);
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 4px;
        }
        
        .main-categories {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .category-link {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .category-link:hover {
            color: var(--primary-purple);
        }
        
        .category-link i {
            font-size: 16px;
        }
        
        .special-categories {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-left: auto;
        }
        
        .special-link {
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.3s ease;
        }
        
        .special-link:hover {
            color: var(--primary-purple);
        }
        
        /* Promotional Strip */
        .promotional-strip {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 15px 0;
        }
        
        .promo-items {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        
        .promo-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .promo-item:hover {
            transform: translateY(-2px);
        }
        
        .promo-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }
        
        .food-icon { background: linear-gradient(135deg, #FF6B6B, #FF8E53); }
        .plus-icon { background: linear-gradient(135deg, #8B5CF6, #EC4899); }
        .wedding-icon { background: linear-gradient(135deg, #F59E0B, #EF4444); }
        .art-icon { background: linear-gradient(135deg, #10B981, #3B82F6); }
        .discount-icon { background: linear-gradient(135deg, #8B5CF6, #3B82F6); }
        .recommend-icon { background: linear-gradient(135deg, #06B6D4, #3B82F6); }
        .gift-icon { background: linear-gradient(135deg, #F97316, #EF4444); }
        .coupon-icon { background: linear-gradient(135deg, #8B5CF6, #EC4899); }
        .credit-icon { background: linear-gradient(135deg, #10B981, #059669); }
        .new-icon { background: linear-gradient(135deg, #84CC16, #10B981); }
        
        .promo-text {
            font-size: 11px;
            color: var(--text-primary);
            text-align: center;
            font-weight: 500;
        }
        
        .promo-price {
            font-size: 10px;
            color: var(--primary-orange);
            font-weight: 600;
        }
        
        .discover-badge {
            background: var(--primary-orange);
            color: white;
            font-size: 8px;
            padding: 2px 4px;
            border-radius: 8px;
        }
        
        /* Mega Menu */
        .mega-menu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid var(--border-color);
            border-top: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            z-index: 10050;
            display: none;
            padding: 30px 0;
        }
        
        .mega-menu.show {
            display: block;
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .mega-menu-content {
            display: flex;
            gap: 40px;
        }
        
        .mega-menu-left {
            width: 300px;
            border-right: 1px solid var(--border-color);
            padding-right: 30px;
        }
        
        .mega-menu-right {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        
        .mega-menu-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-purple);
        }
        
        .mega-menu-categories {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mega-menu-category {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mega-menu-category:hover {
            background: #f8f9fa;
            padding-left: 8px;
        }
        
        .mega-menu-category.active {
            background: var(--primary-purple);
            color: white;
            padding-left: 12px;
            border-radius: 8px;
        }
        
        .mega-menu-category-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--primary-purple);
        }
        
        .mega-menu-category.active .mega-menu-category-icon {
            color: white;
        }
        
        .mega-menu-category-name {
            font-weight: 500;
            font-size: 14px;
        }
        
        .mega-menu-subcategories {
            display: none;
        }
        
        .mega-menu-subcategories.active {
            display: block;
        }
        
        .mega-menu-subcategory {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: var(--text-primary);
        }
        
        .mega-menu-subcategory:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .mega-menu-subcategory-image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            border: 3px solid #f0f0f0;
            transition: border-color 0.3s ease;
        }
        
        .mega-menu-subcategory:hover .mega-menu-subcategory-image {
            border-color: var(--primary-purple);
        }
        
        .mega-menu-subcategory-name {
            font-size: 12px;
            font-weight: 500;
            line-height: 1.3;
        }
        
        .mega-menu-subcategory-count {
            font-size: 10px;
            color: var(--text-secondary);
            margin-top: 4px;
        }
        
        .trending-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--primary-orange);
            color: white;
            font-size: 8px;
            padding: 2px 4px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .all-categories {
            position: relative;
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
            
            .main-categories {
                display: none;
            }
            
            .promo-items {
                overflow-x: auto;
                gap: 15px;
            }
            
            .promo-item {
                min-width: 60px;
            }
            
            .mega-menu {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 10050;
                background: white;
                overflow-y: auto;
            }
            
            .mega-menu-content {
                flex-direction: column;
                gap: 20px;
            }
            
            .mega-menu-left {
                width: 100%;
                border-right: none;
                padding-right: 0;
            }
            
            .mega-menu-right {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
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
        
        .breadcrumb-section {
            background: white;
            border-bottom: 1px solid var(--alibaba-border);
        }
        
        .breadcrumb {
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: var(--alibaba-orange);
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            text-decoration: underline;
        }
        
        .breadcrumb-item.active {
            color: var(--alibaba-text);
        }
        
        .sidebar-card {
            background: white;
            border: 1px solid var(--alibaba-border);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .sidebar-card .card-header {
            background: var(--alibaba-gray);
            border-bottom: 1px solid var(--alibaba-border);
            font-weight: 600;
            color: var(--alibaba-text);
        }
        
        .sidebar-card .list-unstyled li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .sidebar-card .list-unstyled li:last-child {
            border-bottom: none;
        }
        
        .sidebar-card .list-unstyled a {
            color: var(--alibaba-text);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .sidebar-card .list-unstyled a:hover {
            color: var(--alibaba-orange);
        }
        
        .sidebar-card .list-unstyled a {
            transition: all 0.3s ease;
            padding: 0.5rem;
            border-radius: 6px;
        }
        
        .sidebar-card .list-unstyled a:hover {
            background-color: var(--alibaba-light-gray);
            transform: translateX(5px);
        }
        
        .sidebar-card .badge {
            font-size: 0.75rem;
        }
        
        /* Accordion Custom Styles */
        .accordion-button {
            background-color: var(--alibaba-light-gray);
            border: none;
            padding: 1rem 1.25rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: var(--alibaba-orange);
            color: white;
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 106, 0, 0.25);
        }
        
        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23FF6A00'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            transition: transform 0.3s ease;
        }
        
        .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }
        
        .accordion-body {
            background-color: white;
            border-top: 1px solid var(--alibaba-border);
        }
        
        .accordion-item {
            border: 1px solid var(--alibaba-border);
            margin-bottom: 0.5rem;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .accordion-item:last-child {
            margin-bottom: 0;
        }
        
        .accordion-body a:hover {
            color: var(--alibaba-orange) !important;
        }
        
        .accordion-body a:hover i {
            color: var(--alibaba-orange) !important;
        }
        
        .product-card {
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--alibaba-border);
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-color: var(--alibaba-orange);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            transition: transform 0.3s ease;
        }
        
        .card-img-top-container a:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--alibaba-text);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .card-text {
            font-size: 0.875rem;
            color: #666;
            line-height: 1.4;
        }
        
        .price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--alibaba-orange);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--alibaba-orange) 0%, var(--alibaba-dark-orange) 100%);
            border: none;
            border-radius: 6px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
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
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-success:hover {
            background-color: #52C41A;
            border-color: #52C41A;
            transform: translateY(-2px);
        }
        
        .rating {
            margin-bottom: 0.75rem;
        }
        
        .rating .bi-star-fill {
            color: #FFD700;
        }
        
        .pagination .page-link {
            color: var(--alibaba-orange);
            border-color: var(--alibaba-border);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--alibaba-orange);
            border-color: var(--alibaba-orange);
        }
        
        .pagination .page-link:hover {
            color: var(--alibaba-dark-orange);
            background-color: var(--alibaba-gray);
            border-color: var(--alibaba-border);
        }
        
        .footer {
            background: var(--alibaba-dark-gray);
            color: white;
            padding: 3rem 0 2rem;
        }
        
        .footer h5 {
            color: var(--alibaba-orange);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .container {
            max-width: 1200px;
        }
    </style>
@endsection

@section('content')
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
                            <span class="logo-text">{{ \App\Models\Setting::get('site_name', 'Boztech Epazar') }}</span>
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
                                    <a href="#" class="account-link">Üye Ol</a>
                                    <span class="divider">|</span>
                                    <a href="#" class="account-link">Giriş Yap</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cart -->
                        <div class="action-item cart-item" style="position: relative;">
                            <i class="bi bi-cart3"></i>
                            <span class="cart-badge">0</span>
                            <div class="cart-text">
                                <span class="cart-label">Sepetim</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Category Navigation -->
    <nav class="category-nav">
        <div class="container">
            <div class="category-nav-content">
                <!-- All Categories -->
                <div class="all-categories">
                    <button class="all-categories-btn" id="allCategoriesBtn">
                        <i class="bi bi-list"></i>
                        <span>TÜM KATEGORİLER</span>
                        <span class="new-badge">Yeni</span>
                    </button>
                    
                    <!-- Mega Menu -->
                    <div class="mega-menu" id="megaMenu">
                        <div class="container">
                            <div class="mega-menu-content">
                                <!-- Left Side - Categories List -->
                                <div class="mega-menu-left">
                                    <h3 class="mega-menu-title">Kategoriler</h3>
                                    <ul class="mega-menu-categories">
                                        <li class="mega-menu-category active" data-category="kadin">
                                            <i class="bi bi-person-dress mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Kadın</span>
                                        </li>
                                        <li class="mega-menu-category" data-category="erkek">
                                            <i class="bi bi-person mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Erkek</span>
                                        </li>
                                        <li class="mega-menu-category" data-category="anne-cocuk">
                                            <i class="bi bi-baby-carriage mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Anne & Çocuk</span>
                                        </li>
                                        <li class="mega-menu-category" data-category="ev-mobilya">
                                            <i class="bi bi-house mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Ev & Mobilya</span>
                                        </li>
                                        <li class="mega-menu-category" data-category="elektronik">
                                            <i class="bi bi-laptop mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Elektronik</span>
                                        </li>
                                        <li class="mega-menu-category" data-category="supermarket">
                                            <i class="bi bi-cart3 mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Süpermarket</span>
                                        </li>
                                        <li class="mega-menu-category" data-category="kozmetik">
                                            <i class="bi bi-palette mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Kozmetik</span>
                                        </li>
                                        <li class="mega-menu-category" data-category="spor">
                                            <i class="bi bi-trophy mega-menu-category-icon"></i>
                                            <span class="mega-menu-category-name">Spor & Outdoor</span>
                                        </li>
                                    </ul>
                                </div>
                                
                                <!-- Right Side - Subcategories -->
                                <div class="mega-menu-right">
                                    <!-- Kadın Kategorisi -->
                                    <div class="mega-menu-subcategories active" id="subcategories-kadin">
                                        <a href="/category/kadin/giyim" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=200&h=200&fit=crop" alt="Kadın Giyim" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Kadın Giyim</span>
                                            <span class="mega-menu-subcategory-count">12,000 ürün</span>
                                        </a>
                                        <a href="/category/kadin/ayakkabi" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=200&h=200&fit=crop" alt="Kadın Ayakkabı" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Kadın Ayakkabı</span>
                                            <span class="mega-menu-subcategory-count">4,000 ürün</span>
                                        </a>
                                        <a href="/category/kadin/canta" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=200&h=200&fit=crop" alt="Kadın Çanta" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Kadın Çanta</span>
                                            <span class="mega-menu-subcategory-count">3,500 ürün</span>
                                        </a>
                                        <a href="/category/kadin/aksesuar" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=200&h=200&fit=crop" alt="Kadın Aksesuar" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Kadın Aksesuar</span>
                                            <span class="mega-menu-subcategory-count">3,000 ürün</span>
                                        </a>
                                        <a href="/category/kadin/ic-giyim" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1571945153237-4929e783af4a?w=200&h=200&fit=crop" alt="İç Giyim" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">İç Giyim & Pijama</span>
                                            <span class="mega-menu-subcategory-count">1,500 ürün</span>
                                        </a>
                                        <a href="/category/kadin/kozmetik" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=200&h=200&fit=crop" alt="Kadın Kozmetik" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Kadın Kozmetik</span>
                                            <span class="mega-menu-subcategory-count">2,000 ürün</span>
                                        </a>
                                    </div>
                                    
                                    <!-- Elektronik Kategorisi -->
                                    <div class="mega-menu-subcategories" id="subcategories-elektronik">
                                        <a href="/category/elektronik/telefon" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=200&h=200&fit=crop" alt="Telefon" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Telefon</span>
                                            <span class="mega-menu-subcategory-count">4,000 ürün</span>
                                            <span class="trending-badge">🔥</span>
                                        </a>
                                        <a href="/category/elektronik/bilgisayar-tablet" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=200&h=200&fit=crop" alt="Bilgisayar & Tablet" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Bilgisayar & Tablet</span>
                                            <span class="mega-menu-subcategory-count">3,000 ürün</span>
                                        </a>
                                        <a href="/category/elektronik/tv-goruntu-ses" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&h=200&fit=crop" alt="TV & Görüntü & Ses" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">TV & Görüntü & Ses</span>
                                            <span class="mega-menu-subcategory-count">3,000 ürün</span>
                                        </a>
                                        <a href="/category/elektronik/kucuk-ev-aletleri" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=200&h=200&fit=crop" alt="Küçük Ev Aletleri" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Küçük Ev Aletleri</span>
                                            <span class="mega-menu-subcategory-count">3,000 ürün</span>
                                        </a>
                                        <a href="/category/elektronik/foto-kamera" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=200&h=200&fit=crop" alt="Foto & Kamera" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Foto & Kamera</span>
                                            <span class="mega-menu-subcategory-count">2,000 ürün</span>
                                        </a>
                                        <a href="/category/elektronik/gaming" class="mega-menu-subcategory">
                                            <img src="https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?w=200&h=200&fit=crop" alt="Gaming" class="mega-menu-subcategory-image">
                                            <span class="mega-menu-subcategory-name">Gaming</span>
                                            <span class="mega-menu-subcategory-count">2,000 ürün</span>
                                            <span class="trending-badge">🔥</span>
                                        </a>
                                    </div>
                                    
                                    <!-- Diğer kategoriler için placeholder -->
                                    <div class="mega-menu-subcategories" id="subcategories-erkek">
                                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">
                                            <i class="bi bi-person" style="font-size: 48px; margin-bottom: 16px;"></i>
                                            <p>Erkek kategorisi yakında...</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mega-menu-subcategories" id="subcategories-anne-cocuk">
                                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">
                                            <i class="bi bi-baby-carriage" style="font-size: 48px; margin-bottom: 16px;"></i>
                                            <p>Anne & Çocuk kategorisi yakında...</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mega-menu-subcategories" id="subcategories-ev-mobilya">
                                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">
                                            <i class="bi bi-house" style="font-size: 48px; margin-bottom: 16px;"></i>
                                            <p>Ev & Mobilya kategorisi yakında...</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mega-menu-subcategories" id="subcategories-supermarket">
                                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">
                                            <i class="bi bi-cart3" style="font-size: 48px; margin-bottom: 16px;"></i>
                                            <p>Süpermarket kategorisi yakında...</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mega-menu-subcategories" id="subcategories-kozmetik">
                                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">
                                            <i class="bi bi-palette" style="font-size: 48px; margin-bottom: 16px;"></i>
                                            <p>Kozmetik kategorisi yakında...</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mega-menu-subcategories" id="subcategories-spor">
                                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary);">
                                            <i class="bi bi-trophy" style="font-size: 48px; margin-bottom: 16px;"></i>
                                            <p>Spor & Outdoor kategorisi yakında...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Main Categories -->
                <div class="main-categories">
                    <a href="/category/kadin" class="category-link">
                        <i class="bi bi-person-dress"></i>
                        <span>Kadın</span>
                    </a>
                    <a href="/category/erkek" class="category-link">
                        <i class="bi bi-person"></i>
                        <span>Erkek</span>
                    </a>
                    <a href="/category/anne-cocuk" class="category-link">
                        <i class="bi bi-baby-carriage"></i>
                        <span>Anne & Çocuk</span>
                    </a>
                    <a href="/category/ev-mobilya" class="category-link">
                        <i class="bi bi-house"></i>
                        <span>Ev & Mobilya</span>
                    </a>
                    <a href="/category/elektronik" class="category-link">
                        <i class="bi bi-laptop"></i>
                        <span>Elektronik</span>
                    </a>
                    <a href="/category/supermarket" class="category-link">
                        <i class="bi bi-cart3"></i>
                        <span>Süpermarket</span>
                    </a>
                    <a href="/category/kozmetik" class="category-link">
                        <i class="bi bi-palette"></i>
                        <span>Kozmetik</span>
                    </a>
                    <a href="/category/spor" class="category-link">
                        <i class="bi bi-trophy"></i>
                        <span>Spor & Outdoor</span>
                    </a>
                </div>
                
                <!-- Special Categories -->
                <div class="special-categories">
                    <a href="#" class="special-link">
                        <span>Çok Satanlar</span>
                        <span class="new-badge">Yeni</span>
                    </a>
                    <a href="#" class="special-link">
                        <span>Flaş Ürünler</span>
                        <span class="new-badge">Yeni</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Promotional Strip -->
    <div class="promotional-strip">
        <div class="container">
            <div class="promo-items">
                <div class="promo-item">
                    <div class="promo-icon food-icon">
                        <i class="bi bi-egg-fried"></i>
                    </div>
                    <span class="promo-text">Yemek</span>
                    <span class="new-badge">Yeni</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon plus-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <span class="promo-text">Ticaret Plus</span>
                    <span class="promo-price">55 TL!</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon wedding-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <span class="promo-text">Evlilik Desteği</span>
                    <span class="discover-badge">Keşfet</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon art-icon">
                        <i class="bi bi-palette2"></i>
                    </div>
                    <span class="promo-text">Sanat Eserleri</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon discount-icon">
                        <i class="bi bi-percent"></i>
                    </div>
                    <span class="promo-text">İyi Fiyatlı</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon recommend-icon">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <span class="promo-text">Sen De Al!</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon gift-icon">
                        <i class="bi bi-gift"></i>
                    </div>
                    <span class="promo-text">Avantajlı</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon coupon-icon">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>
                    <span class="promo-text">İndirim Kuponları</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon credit-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <span class="promo-text">Krediler</span>
                </div>
                <div class="promo-item">
                    <div class="promo-icon new-icon">
                        <i class="bi bi-bell"></i>
                    </div>
                    <span class="promo-text">Yeni Gelenler</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    <section class="breadcrumb-section bg-light py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Ana Sayfa</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ürünler</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="sidebar-card">
                        <div class="card-header">
                            <h5><i class="bi bi-list-ul me-2"></i>Kategoriler</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="accordion" id="categoryAccordion">
                                <?php 
                                $categories = [
                                    [
                                        'name' => 'Kadın', 
                                        'icon' => 'bi-person-badge', 
                                        'products' => 25000, 
                                        'slug' => 'kadin',
                                        'subcategories' => [
                                            ['name' => 'Giyim', 'products' => 12000, 'slug' => 'giyim'],
                                            ['name' => 'Ayakkabı', 'products' => 4000, 'slug' => 'ayakkabi'],
                                            ['name' => 'Çanta', 'products' => 3500, 'slug' => 'canta'],
                                            ['name' => 'Aksesuar', 'products' => 3000, 'slug' => 'aksesuar'],
                                            ['name' => 'İç Giyim & Pijama', 'products' => 1500, 'slug' => 'ic-giyim-pijama'],
                                            ['name' => 'Kozmetik', 'products' => 2000, 'slug' => 'kozmetik'],
                                            ['name' => 'Spor & Outdoor', 'products' => 1000, 'slug' => 'spor-outdoor']
                                        ]
                                    ],
                                    [
                                        'name' => 'Erkek', 
                                        'icon' => 'bi-person', 
                                        'products' => 18000, 
                                        'slug' => 'erkek',
                                        'subcategories' => [
                                            ['name' => 'Giyim', 'products' => 8000, 'slug' => 'giyim'],
                                            ['name' => 'Ayakkabı', 'products' => 4000, 'slug' => 'ayakkabi'],
                                            ['name' => 'Aksesuar', 'products' => 3000, 'slug' => 'aksesuar'],
                                            ['name' => 'Kişisel Bakım', 'products' => 2000, 'slug' => 'kisisel-bakim'],
                                            ['name' => 'Spor & Outdoor', 'products' => 1000, 'slug' => 'spor-outdoor']
                                        ]
                                    ],
                                    [
                                        'name' => 'Anne & Çocuk', 
                                        'icon' => 'bi-baby-carriage', 
                                        'products' => 12000, 
                                        'slug' => 'anne-cocuk',
                                        'subcategories' => [
                                            ['name' => 'Bebek', 'products' => 4000, 'slug' => 'bebek'],
                                            ['name' => 'Kız Çocuk', 'products' => 3500, 'slug' => 'kiz-cocuk'],
                                            ['name' => 'Erkek Çocuk', 'products' => 3000, 'slug' => 'erkek-cocuk'],
                                            ['name' => 'Bebek Bakım', 'products' => 2000, 'slug' => 'bebek-bakim'],
                                            ['name' => 'Oyuncak', 'products' => 1500, 'slug' => 'oyuncak'],
                                            ['name' => 'Beslenme Emzirme', 'products' => 1000, 'slug' => 'beslenme-emzirme']
                                        ]
                                    ],
                                    [
                                        'name' => 'Ev & Mobilya', 
                                        'icon' => 'bi-house', 
                                        'products' => 15000, 
                                        'slug' => 'ev-mobilya',
                                        'subcategories' => [
                                            ['name' => 'Sofra & Mutfak', 'products' => 2000, 'slug' => 'sofra-mutfak'],
                                            ['name' => 'Ev Gereçleri', 'products' => 1500, 'slug' => 'ev-gerecleri'],
                                            ['name' => 'Ev Tekstili', 'products' => 2000, 'slug' => 'ev-tekstili'],
                                            ['name' => 'Ev Dekorasyon', 'products' => 1500, 'slug' => 'ev-dekorasyon'],
                                            ['name' => 'Aydınlatma', 'products' => 1000, 'slug' => 'aydinlatma'],
                                            ['name' => 'Mobilya', 'products' => 3000, 'slug' => 'mobilya'],
                                            ['name' => 'Hobi', 'products' => 1000, 'slug' => 'hobi'],
                                            ['name' => 'Spor & Outdoor', 'products' => 800, 'slug' => 'spor-outdoor'],
                                            ['name' => 'Kitap', 'products' => 1200, 'slug' => 'kitap'],
                                            ['name' => 'Kırtasiye', 'products' => 1000, 'slug' => 'kirtasiye'],
                                            ['name' => 'Otomobil & Motosiklet', 'products' => 800, 'slug' => 'otomobil-motosiklet'],
                                            ['name' => 'Yapı Market', 'products' => 1200, 'slug' => 'yapi-market']
                                        ]
                                    ],
                                    [
                                        'name' => 'Elektronik', 
                                        'icon' => 'bi-laptop', 
                                        'products' => 20000, 
                                        'slug' => 'elektronik',
                                        'subcategories' => [
                                            ['name' => 'Küçük Ev Aletleri', 'products' => 3000, 'slug' => 'kucuk-ev-aletleri'],
                                            ['name' => 'Telefon', 'products' => 4000, 'slug' => 'telefon'],
                                            ['name' => 'Foto & Kamera', 'products' => 2000, 'slug' => 'foto-kamera'],
                                            ['name' => 'TV & Görüntü & Ses', 'products' => 3000, 'slug' => 'tv-goruntu-ses'],
                                            ['name' => 'Beyaz Eşya', 'products' => 2000, 'slug' => 'beyaz-esya'],
                                            ['name' => 'Dijital Kod & Ürünler', 'products' => 1000, 'slug' => 'dijital-kod-urunler'],
                                            ['name' => 'Bilgisayar & Tablet', 'products' => 3000, 'slug' => 'bilgisayar-tablet'],
                                            ['name' => 'Kişisel Bakım Aletleri', 'products' => 2000, 'slug' => 'kisisel-bakim-aletleri'],
                                            ['name' => 'Gaming', 'products' => 2000, 'slug' => 'gaming'],
                                            ['name' => 'Elektrikli Bisiklet', 'products' => 1000, 'slug' => 'elektrikli-bisiklet']
                                        ]
                                    ],
                                    [
                                        'name' => 'Süpermarket', 
                                        'icon' => 'bi-cart3', 
                                        'products' => 10000, 
                                        'slug' => 'supermarket',
                                        'subcategories' => [
                                            ['name' => 'Ev & Temizlik', 'products' => 2000, 'slug' => 'ev-temizlik'],
                                            ['name' => 'Kişisel Bakım', 'products' => 2000, 'slug' => 'kisisel-bakim'],
                                            ['name' => 'Bebek Bakım', 'products' => 1500, 'slug' => 'bebek-bakim'],
                                            ['name' => 'Gıda ve İçecek', 'products' => 2500, 'slug' => 'gida-icecek'],
                                            ['name' => 'Atıştırmalık', 'products' => 1000, 'slug' => 'atistirmalik'],
                                            ['name' => 'Petshop', 'products' => 1000, 'slug' => 'petshop']
                                        ]
                                    ],
                                    [
                                        'name' => 'Kozmetik', 
                                        'icon' => 'bi-heart', 
                                        'products' => 8000, 
                                        'slug' => 'kozmetik',
                                        'subcategories' => [
                                            ['name' => 'Makyaj', 'products' => 2000, 'slug' => 'makyaj'],
                                            ['name' => 'Cilt Bakımı', 'products' => 2000, 'slug' => 'cilt-bakimi'],
                                            ['name' => 'Saç Bakımı', 'products' => 1500, 'slug' => 'sac-bakimi'],
                                            ['name' => 'Kişisel Bakım', 'products' => 1500, 'slug' => 'kisisel-bakim'],
                                            ['name' => 'Parfüm & Deodorant', 'products' => 1000, 'slug' => 'parfum-deodorant']
                                        ]
                                    ],
                                    [
                                        'name' => 'Ayakkabı & Çanta', 
                                        'icon' => 'bi-bag', 
                                        'products' => 6000, 
                                        'slug' => 'ayakkabi-canta',
                                        'subcategories' => [
                                            ['name' => 'Kadın Ayakkabı', 'products' => 2000, 'slug' => 'kadin-ayakkabi'],
                                            ['name' => 'Erkek Ayakkabı', 'products' => 1500, 'slug' => 'erkek-ayakkabi'],
                                            ['name' => 'Çocuk Ayakkabı', 'products' => 1000, 'slug' => 'cocuk-ayakkabi'],
                                            ['name' => 'Kadın Çanta', 'products' => 1000, 'slug' => 'kadin-canta'],
                                            ['name' => 'Erkek Çanta', 'products' => 500, 'slug' => 'erkek-canta']
                                        ]
                                    ],
                                    [
                                        'name' => 'Spor & Outdoor', 
                                        'icon' => 'bi-bicycle', 
                                        'products' => 5000, 
                                        'slug' => 'spor-outdoor',
                                        'subcategories' => [
                                            ['name' => 'Spor Üst Giyim', 'products' => 1000, 'slug' => 'spor-ust-giyim'],
                                            ['name' => 'Spor Alt Giyim', 'products' => 1000, 'slug' => 'spor-alt-giyim'],
                                            ['name' => 'Spor Ayakkabı', 'products' => 1000, 'slug' => 'spor-ayakkabi'],
                                            ['name' => 'Evde Spor Aletleri', 'products' => 1000, 'slug' => 'evde-spor-aletleri'],
                                            ['name' => 'Spor Malzemeleri', 'products' => 1000, 'slug' => 'spor-malzemeleri']
                                        ]
                                    ],
                                    [
                                        'name' => 'Kitap & Kırtasiye', 
                                        'icon' => 'bi-book', 
                                        'products' => 4000, 
                                        'slug' => 'kitap-kirtasiye',
                                        'subcategories' => [
                                            ['name' => 'Parti Malzemeleri', 'products' => 500, 'slug' => 'parti-malzemeleri'],
                                            ['name' => 'Hobi Malzemeleri', 'products' => 500, 'slug' => 'hobi-malzemeleri'],
                                            ['name' => 'Müzik Aletleri', 'products' => 500, 'slug' => 'muzik-aletleri'],
                                            ['name' => 'Hediyelik Ürünler', 'products' => 500, 'slug' => 'hediyelik-urunler'],
                                            ['name' => 'Kırtasiye', 'products' => 1000, 'slug' => 'kirtasiye'],
                                            ['name' => 'Kalem', 'products' => 1000, 'slug' => 'kalem']
                                        ]
                                    ]
                                ];
                                
                                foreach ($categories as $index => $category): 
                                ?>
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header" id="heading<?= $index ?>">
                                        <button class="accordion-button collapsed fw-bold text-primary" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#collapse<?= $index ?>" 
                                                aria-expanded="false" 
                                                aria-controls="collapse<?= $index ?>">
                                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                                <span>
                                                    <i class="<?= $category['icon'] ?> me-2"></i>
                                                    <?= $category['name'] ?>
                                                </span>
                                                <span class="badge bg-primary ms-2"><?= number_format($category['products']) ?></span>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse<?= $index ?>" 
                                         class="accordion-collapse collapse" 
                                         aria-labelledby="heading<?= $index ?>" 
                                         data-bs-parent="#categoryAccordion">
                                        <div class="accordion-body pt-0">
                                            <ul class="list-unstyled">
                                                <?php foreach ($category['subcategories'] as $subcategory): ?>
                                                <li class="mb-2">
                                                    <a href="/category/<?= $category['slug'] ?>/<?= $subcategory['slug'] ?>" 
                                                       class="text-decoration-none text-dark small d-flex align-items-center justify-content-between">
                                                        <span>
                                                            <i class="bi bi-chevron-right me-2 text-muted" style="font-size: 0.7rem;"></i>
                                                            <?= $subcategory['name'] ?>
                                                        </span>
                                                        <span class="badge bg-secondary" style="font-size: 0.65rem;"><?= number_format($subcategory['products']) ?></span>
                                                    </a>
                                                </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                        <div class="row g-4">
                            <?php 
                            $products = [
                                [
                                    'id' => 1,
                                    'name' => 'iPhone 15 Pro Max 256GB',
                                    'description' => 'Apple iPhone 15 Pro Max 256GB Titanium, en yeni A17 Pro çip ile güçlendirilmiş.',
                                    'price' => 89999,
                                    'compare_price' => 99999,
                                    'rating' => 4.9,
                                    'vendor' => 'TechStore Pro',
                                    'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 2,
                                    'name' => 'Samsung Galaxy S24 Ultra 512GB',
                                    'description' => 'Samsung Galaxy S24 Ultra 512GB, S Pen ile birlikte gelen premium Android telefon.',
                                    'price' => 79999,
                                    'compare_price' => 89999,
                                    'rating' => 4.8,
                                    'vendor' => 'TechStore Pro',
                                    'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 3,
                                    'name' => 'MacBook Pro 14" M3 Pro',
                                    'description' => 'Apple MacBook Pro 14" M3 Pro çip, 18GB RAM, 512GB SSD.',
                                    'price' => 129999,
                                    'compare_price' => 139999,
                                    'rating' => 4.9,
                                    'vendor' => 'TechStore Pro',
                                    'image' => 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 4,
                                    'name' => 'Zara Kadın Kış Mont',
                                    'description' => 'Zara kadın kış mont, su geçirmez kumaş, şık tasarım.',
                                    'price' => 1299,
                                    'compare_price' => 1599,
                                    'rating' => 4.5,
                                    'vendor' => 'Fashion World',
                                    'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 5,
                                    'name' => 'Nike Air Max 270 Erkek',
                                    'description' => 'Nike Air Max 270 erkek spor ayakkabı, maksimum konfor.',
                                    'price' => 2499,
                                    'compare_price' => 2999,
                                    'rating' => 4.7,
                                    'vendor' => 'Fashion World',
                                    'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 6,
                                    'name' => 'IKEA HEMNES Yatak Odası Takımı',
                                    'description' => 'IKEA HEMNES yatak odası takımı, çam ağacı, 3 parça.',
                                    'price' => 8999,
                                    'compare_price' => 10999,
                                    'rating' => 4.6,
                                    'vendor' => 'Home & Living Center',
                                    'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 7,
                                    'name' => 'Philips Hue Akıllı Ampul Seti',
                                    'description' => 'Philips Hue akıllı ampul seti, 3 adet, 16 milyon renk.',
                                    'price' => 1299,
                                    'compare_price' => 1599,
                                    'rating' => 4.8,
                                    'vendor' => 'Home & Living Center',
                                    'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 8,
                                    'name' => 'Sony WH-1000XM5 Kulaklık',
                                    'description' => 'Sony WH-1000XM5, aktif gürültü engelleme özellikli premium kulaklık.',
                                    'price' => 12999,
                                    'compare_price' => 14999,
                                    'rating' => 4.8,
                                    'vendor' => 'TechStore Pro',
                                    'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 9,
                                    'name' => 'PlayStation 5 Console',
                                    'description' => 'Sony PlayStation 5, 825GB SSD ile gelen yeni nesil oyun konsolu.',
                                    'price' => 19999,
                                    'compare_price' => 22999,
                                    'rating' => 4.8,
                                    'vendor' => 'TechStore Pro',
                                    'image' => 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 10,
                                    'name' => 'Levi\'s 501 Erkek Jean',
                                    'description' => 'Levi\'s 501 erkek jean, klasik kesim, dayanıklı kumaş.',
                                    'price' => 799,
                                    'compare_price' => 999,
                                    'rating' => 4.8,
                                    'vendor' => 'Fashion World',
                                    'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 11,
                                    'name' => 'KitchenAid Stand Mikser',
                                    'description' => 'KitchenAid stand mikser, 4.8L kapasite, 10 hız.',
                                    'price' => 4599,
                                    'compare_price' => 5299,
                                    'rating' => 4.9,
                                    'vendor' => 'Home & Living Center',
                                    'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600&h=600&fit=crop'
                                ],
                                [
                                    'id' => 12,
                                    'name' => 'Dyson V15 Detect Süpürge',
                                    'description' => 'Dyson V15 Detect kablosuz süpürge, lazer teknolojisi.',
                                    'price' => 6999,
                                    'compare_price' => 7999,
                                    'rating' => 4.7,
                                    'vendor' => 'Home & Living Center',
                                    'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&h=600&fit=crop'
                                ]
                            ];
                            
                            foreach ($products as $product): 
                            ?>
                            <div class="col-lg-3 col-md-6">
                                <div class="card product-card h-100">
                                    <div class="card-img-top-container">
                                        <a href="/urun/<?= $product['slug'] ?? createSlug($product['name']) ?>-<?= $product['id'] ?>" class="d-block">
                                            <img src="<?= $product['image'] ?>" 
                                                 alt="<?= $product['name'] ?>" 
                                                 class="card-img-top">
                                        </a>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?= $product['name'] ?></h5>
                                        <p class="card-text text-muted"><?= $product['description'] ?></p>
                                        <div class="rating mb-2">
                                            <?php for($j = 1; $j <= 5; $j++): ?>
                                                <i class="bi bi-star-fill text-warning"></i>
                                            <?php endfor; ?>
                                            <span class="ms-2 text-muted">(<?= $product['rating'] ?>)</span>
                                        </div>
                                        <div class="price mb-3">
                                            <?php 
                                                // Fiyatı TL'ye çevir
                                                $productCurrency = $product['currency'] ?? 'TRY';
                                                if ($productCurrency !== 'TRY') {
                                                    $displayPrice = \App\Helpers\CurrencyHelper::convert($product['price'], $productCurrency, 'TRY');
                                                    $displayComparePrice = !empty($product['compare_price']) ? \App\Helpers\CurrencyHelper::convert($product['compare_price'], $productCurrency, 'TRY') : 0;
                                                } else {
                                                    $displayPrice = $product['price'];
                                                    $displayComparePrice = $product['compare_price'] ?? 0;
                                                }
                                                $currencySymbol = '₺';
                                            ?>
                                            <strong style="color: #ff6b35; font-size: 1.3rem;"><?= number_format($displayPrice, 2, ',', '.') ?> <?= $currencySymbol ?></strong>
                                            <?php if ($displayComparePrice > $displayPrice): ?>
                                                <small class="text-muted text-decoration-line-through ms-2"><?= number_format($displayComparePrice, 2, ',', '.') ?> <?= $currencySymbol ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <div class="vendor-info mb-3">
                                            <small class="text-muted">Satıcı: <?= $product['vendor'] ?></small>
                                        </div>
                                        <div class="mt-auto">
                                            <div class="d-grid gap-2">
                                                <a href="/urun/<?= $product['slug'] ?? createSlug($product['name']) ?>-<?= $product['id'] ?>" class="btn btn-primary">
                                                    <i class="bi bi-eye me-2"></i>Detayları Gör
                                                </a>
                                                <button class="btn btn-outline-success add-to-cart" data-product-id="<?= $product['id'] ?>">
                                                    <i class="bi bi-cart-plus me-2"></i>Sepete Ekle
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                    <!-- Pagination -->
                    <nav aria-label="Page navigation" class="mt-5">
                        <ul class="pagination justify-content-center">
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
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Ticaret Marketplace</h5>
                    <p>Türkiye'nin en büyük B2B e-ticaret platformu.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2024 Ticaret Marketplace. Tüm hakları saklıdır.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add to cart functionality - Sadece bu sayfada tanımlı değilse ekle
        if (!window.cartEventListenerAdded) {
            window.cartEventListenerAdded = true;
            
            document.addEventListener('click', function(e) {
                if (e.target.matches('button.add-to-cart') || e.target.closest('button.add-to-cart')) {
                    e.preventDefault();
                    e.stopPropagation(); // Diğer event listener'ları durdur
                    
                    const button = e.target.matches('button.add-to-cart') ? e.target : e.target.closest('button.add-to-cart');
                    
                    // Buton zaten disabled ise işlemi durdur
                    if (button.disabled || button.dataset.processing === 'true') {
                        return;
                    }
                    
                    const productId = button.dataset.productId;
                    
                    // Disable button temporarily
                    button.disabled = true;
                    button.dataset.processing = 'true';
                    const originalText = button.innerHTML;
                    button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Ekleniyor...';
                    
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
                            // Update cart count - multiple selectors to ensure we find it
                            const cartCount = document.querySelector('#cartCount');
                            const cartBadge = document.querySelector('.cart-badge');
                            const cartCountElement = cartCount || cartBadge;
                            
                            if (cartCountElement && data.cart_count !== undefined) {
                                cartCountElement.textContent = data.cart_count;
                                cartCountElement.style.display = data.cart_count > 0 ? 'block' : 'none';
                            }
                            
                            // Also update any other cart count elements
                            const allCartCounts = document.querySelectorAll('[id="cartCount"], .cart-badge, [data-cart-count]');
                            allCartCounts.forEach(element => {
                                element.textContent = data.cart_count || 0;
                                if (element.style) {
                                    element.style.display = (data.cart_count > 0) ? 'block' : 'none';
                                }
                            });
                            
                            // Show success message
                            showNotification('Ürün sepete eklendi!', 'success');
                            
                            // Reset button with success state
                            button.innerHTML = '<i class="bi bi-check-circle me-2"></i>Sepete Eklendi';
                            button.classList.remove('btn-outline-success');
                            button.classList.add('btn-success');
                            setTimeout(() => {
                                button.innerHTML = originalText;
                                button.classList.remove('btn-success');
                                button.classList.add('btn-outline-success');
                                button.disabled = false;
                                button.dataset.processing = 'false';
                            }, 2000);
                        } else {
                            showNotification('Hata: ' + data.message, 'error');
                            button.innerHTML = originalText;
                            button.disabled = false;
                            button.dataset.processing = 'false';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('Bir hata oluştu', 'error');
                        button.innerHTML = originalText;
                        button.disabled = false;
                        button.dataset.processing = 'false';
                    });
                }
            });
        }

        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
            notification.style.cssText = `
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                animation: slideIn 0.3s ease;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Mega Menu JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            const allCategoriesBtn = document.getElementById('allCategoriesBtn');
            const megaMenu = document.getElementById('megaMenu');
            const categoryItems = document.querySelectorAll('.mega-menu-category');
            const subcategorySections = document.querySelectorAll('.mega-menu-subcategories');
            
            let menuTimeout;
            
            // Show mega menu on hover
            allCategoriesBtn.addEventListener('mouseenter', function() {
                clearTimeout(menuTimeout);
                megaMenu.classList.add('show');
            });
            
            // Hide mega menu when leaving
            allCategoriesBtn.addEventListener('mouseleave', function() {
                menuTimeout = setTimeout(() => {
                    megaMenu.classList.remove('show');
                }, 100);
            });
            
            // Keep menu open when hovering over it
            megaMenu.addEventListener('mouseenter', function() {
                clearTimeout(menuTimeout);
            });
            
            megaMenu.addEventListener('mouseleave', function() {
                menuTimeout = setTimeout(() => {
                    megaMenu.classList.remove('show');
                }, 100);
            });
            
            // Category switching
            categoryItems.forEach(item => {
                item.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    
                    // Remove active class from all categories
                    categoryItems.forEach(cat => cat.classList.remove('active'));
                    
                    // Add active class to clicked category
                    this.classList.add('active');
                    
                    // Hide all subcategory sections
                    subcategorySections.forEach(section => {
                        section.classList.remove('active');
                    });
                    
                    // Show selected subcategory section
                    const targetSection = document.getElementById(`subcategories-${category}`);
                    if (targetSection) {
                        targetSection.classList.add('active');
                    }
                });
                
                // Also switch on hover
                item.addEventListener('mouseenter', function() {
                    const category = this.getAttribute('data-category');
                    
                    // Remove active class from all categories
                    categoryItems.forEach(cat => cat.classList.remove('active'));
                    
                    // Add active class to hovered category
                    this.classList.add('active');
                    
                    // Hide all subcategory sections
                    subcategorySections.forEach(section => {
                        section.classList.remove('active');
                    });
                    
                    // Show selected subcategory section
                    const targetSection = document.getElementById(`subcategories-${category}`);
                    if (targetSection) {
                        targetSection.classList.add('active');
                    }
                });
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!allCategoriesBtn.contains(e.target) && !megaMenu.contains(e.target)) {
                    megaMenu.classList.remove('show');
                }
            });
        });
    </script>

    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
@endsection
