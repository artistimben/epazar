<?php $__env->startSection('title', 'Ana Sayfa - Boztech Epazar'); ?>

<?php $__env->startSection('description', 'Boztech Epazar - Türkiye\'nin en büyük B2B e-ticaret platformu. Binlerce satıcı, milyonlarca ürün ile işletmenizi büyütün.'); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        /* Ana Sayfa Özel Stilleri */
        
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
        
        /* Footer Styles */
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
    <!-- Ana Sayfa İçeriği -->

    <!-- Featured Products - Modern Design -->
    <style>
        .modern-product-card {
            position: relative;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f0f0f0;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .modern-product-card:hover {
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
            transform: translateY(-4px);
            border-color: #ff6b35;
        }
        .product-image-wrapper {
            position: relative;
            width: 100%;
            padding-top: 100%;
            overflow: hidden;
            background: #f8f9fa;
        }
        .product-image-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .modern-product-card:hover .product-image-wrapper img {
            transform: scale(1.08);
        }
        .product-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: var(--theme-primary);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .product-discount-badge {
            background: var(--theme-warning);
        }
        .product-actions {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            z-index: 2;
        }
        .action-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            font-size: 0.8rem;
        }
        .action-btn:hover {
            background: #ff6b35;
            color: white;
            transform: scale(1.1);
        }
        .action-btn.active {
            background: #ff6b35;
            color: white;
        }
        .product-info {
            padding: 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .product-category {
            color: #999;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 4px;
            font-weight: 500;
        }
        .product-title {
            font-size: 0.8rem;
            font-weight: 600;
            color: #2d3436;
            margin-bottom: 6px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.1em;
        }
        .product-title:hover {
            color: #ff6b35;
        }
        .product-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 8px;
            font-size: 0.7rem;
        }
        .product-rating .stars {
            color: #ffc107;
            display: flex;
            gap: 1px;
        }
        .product-rating .count {
            color: #999;
            font-size: 0.65rem;
        }
        .product-price-section {
            margin-top: auto;
        }
        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ff6b35;
            margin-bottom: 3px;
        }
        .product-old-price {
            font-size: 0.75rem;
            color: #999;
            text-decoration: line-through;
            margin-right: 6px;
        }
        .product-discount {
            display: inline-block;
            background: #fff3e0;
            color: #f57c00;
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 0.65rem;
            font-weight: 600;
        }
        .product-cart-btn {
            width: 100%;
            padding: 8px;
            background: var(--theme-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .product-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.4);
        }
        .product-quick-view {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            opacity: 0;
            transition: all 0.3s ease;
            background: white;
            padding: 6px 12px;
            border-radius: 16px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #667eea;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            white-space: nowrap;
            z-index: 3;
        }
        .modern-product-card:hover .product-quick-view {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        .free-shipping-badge {
            background: #10b981;
            color: white;
            font-size: 0.6rem;
            padding: 3px 8px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 4px;
            font-weight: 600;
        }
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding: 0 0.5rem;
        }
        .section-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2d3436;
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1;
            margin: 0;
        }
        .section-title::before {
            content: '';
            width: 3px;
            height: 22px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 3px;
        }
        .section-title i {
            font-size: 1rem;
            line-height: 1;
        }
        .view-all-btn {
            padding: 6px 16px;
            background: white;
            border: 2px solid #667eea;
            color: #667eea;
            border-radius: 16px;
            font-weight: 600;
            font-size: 0.75rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            line-height: 1;
        }
        .view-all-btn:hover {
            background: #667eea;
            color: white;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .section-title {
                font-size: 1.1rem;
            }
            .section-title::before {
                height: 20px;
                width: 3px;
            }
            .section-title i {
                font-size: 0.9rem;
            }
            .view-all-btn {
                padding: 5px 12px;
                font-size: 0.7rem;
            }
            .section-header {
                margin-bottom: 0.6rem;
                padding: 0.6rem 0.5rem 0.4rem 0.5rem;
            }
            .product-title {
                font-size: 0.75rem;
            }
            .product-price {
                font-size: 1rem;
            }
            .product-cart-btn {
                padding: 7px;
                font-size: 0.7rem;
            }
            .product-quick-view {
                display: none;
            }
            .action-btn {
                width: 28px;
                height: 28px;
                font-size: 0.75rem;
            }
        }
        
        @media (max-width: 576px) {
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
                margin-bottom: 0.6rem;
                padding: 0.5rem 0.5rem 0.4rem 0.5rem;
            }
            .section-title {
                font-size: 1rem;
            }
            .section-title::before {
                height: 18px;
                width: 3px;
            }
            .section-title i {
                font-size: 0.85rem;
            }
            .view-all-btn {
                padding: 4px 12px;
                font-size: 0.7rem;
            }
            .product-category {
                font-size: 0.6rem;
            }
            .product-info {
                padding: 10px;
            }
            .product-price {
                font-size: 0.95rem;
            }
            .free-shipping-badge {
                font-size: 0.55rem;
                padding: 2px 6px;
            }
            .product-cart-btn {
                padding: 6px;
                font-size: 0.65rem;
            }
        }
    </style>

    <section class="py-3" style="background: #f8f9fa;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-stars" style="color: #667eea;"></i>
                    En Son Eklenenler
                </h2>
                <a href="/urunler" class="view-all-btn">
                    Tümünü Gör <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            
            <div class="row g-4">
                <?php if($featuredProducts->count() > 0): ?>
                    <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="modern-product-card">
                            <?php
                                // Fiyat hesaplamaları
                                $productCurrency = $product->currency ?? 'TRY';
                                if ($productCurrency !== 'TRY') {
                                    $displayPrice = \App\Helpers\CurrencyHelper::convert($product->price, $productCurrency, 'TRY');
                                    $comparePrice = $product->compare_price ? \App\Helpers\CurrencyHelper::convert($product->compare_price, $productCurrency, 'TRY') : null;
                                } else {
                                    $displayPrice = $product->price;
                                    $comparePrice = $product->compare_price;
                                }
                                
                                $hasDiscount = $comparePrice && $comparePrice > $displayPrice;
                                $discountPercent = $hasDiscount ? round((($comparePrice - $displayPrice) / $comparePrice) * 100) : 0;
                                
                                $imageUrl = 'https://via.placeholder.com/400x400?text=Ürün';
                                if ($product->main_image) {
                                    $imageUrl = str_starts_with($product->main_image, 'http') 
                                        ? $product->main_image 
                                        : asset('storage/' . $product->main_image);
                                }
                            ?>
                            
                            <div class="product-image-wrapper">
                                <a href="/urun/<?php echo e($product->slug); ?>">
                                    <img src="<?php echo e($imageUrl); ?>" 
                                         alt="<?php echo e($product->name); ?>"
                                         loading="lazy"
                                         onerror="this.src='https://via.placeholder.com/400x400?text=Ürün'">
                                </a>
                                
                                <?php if($hasDiscount): ?>
                                    <span class="product-badge product-discount-badge">
                                        %<?php echo e($discountPercent); ?> İNDİRİM
                                    </span>
                                <?php else: ?>
                                    <span class="product-badge">
                                        YENİ
                                    </span>
                                <?php endif; ?>
                                
                                <div class="product-actions">
                                    <button class="action-btn wishlist-btn" data-product-id="<?php echo e($product->id); ?>" title="Favorilere Ekle">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                    <button class="action-btn" onclick="window.location.href='/urun/<?php echo e($product->slug); ?>'" title="Hızlı Görünüm">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                
                                <div class="product-quick-view">
                                    <i class="bi bi-lightning-fill me-1"></i> Hızlı İncele
                                </div>
                            </div>
                            
                            <div class="product-info">
                                <div class="product-category">
                                    <?php echo e($product->category->name ?? 'Genel'); ?>

                                </div>
                                
                                <a href="/urun/<?php echo e($product->slug); ?>" style="text-decoration: none;">
                                    <h3 class="product-title"><?php echo e($product->name); ?></h3>
                                </a>
                                
                                <div class="product-rating">
                                    <div class="stars">
                                        <?php
                                            $rating = $product->rating ?? 4.5;
                                            $fullStars = floor($rating);
                                            $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                        ?>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $fullStars): ?>
                                                <i class="bi bi-star-fill"></i>
                                            <?php elseif($i == $fullStars + 1 && $hasHalfStar): ?>
                                                <i class="bi bi-star-half"></i>
                                            <?php else: ?>
                                                <i class="bi bi-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="count">(<?php echo e($product->reviews_count ?? rand(50, 500)); ?>)</span>
                                </div>
                                
                                <div class="product-price-section">
                                    <div class="product-price">
                                        <?php echo e(number_format($displayPrice, 2, ',', '.')); ?> ₺
                                    </div>
                                    
                                    <?php if($hasDiscount): ?>
                                        <div>
                                            <span class="product-old-price">
                                                <?php echo e(number_format($comparePrice, 2, ',', '.')); ?> ₺
                                            </span>
                                            <span class="product-discount">
                                                <?php echo e($discountPercent); ?>% İNDİRİM
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if(($product->stock_quantity ?? 0) > 0): ?>
                                        <span class="free-shipping-badge">
                                            <i class="bi bi-truck me-1"></i> ÜCRETSİZ KARGO
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <button class="product-cart-btn add-to-cart" data-product-id="<?php echo e($product->id); ?>">
                                    <i class="bi bi-cart-plus-fill"></i>
                                    Sepete Ekle
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5" style="background: white; border-radius: 16px;">
                            <i class="bi bi-box-seam text-muted" style="font-size: 4rem;"></i>
                            <h4 class="mt-3 text-muted">Henüz ürün bulunmuyor</h4>
                            <p class="text-muted">Admin panelinden ürün ekleyerek başlayabilirsiniz.</p>
                            <a href="/admin/products" class="btn btn-primary btn-lg">
                                <i class="bi bi-plus-circle me-2"></i>Ürün Ekle
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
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
                                            <?php
                                                $productCurrency = $product->currency ?? 'TRY';
                                                $displayPrice = ($productCurrency !== 'TRY') 
                                                    ? \App\Helpers\CurrencyHelper::convert($product->price, $productCurrency, 'TRY')
                                                    : $product->price;
                                            ?>
                                            <?php echo e(number_format($displayPrice, 2, ',', '.')); ?>₺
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
                                    // Fiyatları TL'ye çevir
                                    $productCurrency = $product->currency ?? 'TRY';
                                    if ($productCurrency !== 'TRY') {
                                        $displayPrice = \App\Helpers\CurrencyHelper::convert($product->price, $productCurrency, 'TRY');
                                        $displayComparePrice = \App\Helpers\CurrencyHelper::convert($product->compare_price, $productCurrency, 'TRY');
                                    } else {
                                        $displayPrice = $product->price;
                                        $displayComparePrice = $product->compare_price;
                                    }
                                    $discount = $displayPrice > 0 ? round((($displayPrice - $displayComparePrice) / $displayPrice) * 100) : 0;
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
                                            <?php echo e(number_format($displayComparePrice, 2, ',', '.')); ?>₺
                                        </div>
                                        <div style="font-size: 0.6rem; color: #666; text-decoration: line-through;">
                                            <?php echo e(number_format($displayPrice, 2, ',', '.')); ?>₺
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
                                                    <?php
                                                        $productCurrency = $product->currency ?? 'TRY';
                                                        $displayPrice = ($productCurrency !== 'TRY') 
                                                            ? \App\Helpers\CurrencyHelper::convert($product->price, $productCurrency, 'TRY')
                                                            : $product->price;
                                                    ?>
                                                    <?php echo e(number_format($displayPrice, 2, ',', '.')); ?> ₺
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
        
        // ===================================
        // Wishlist (Favoriler) Functionality
        // ===================================
        document.addEventListener('DOMContentLoaded', function() {
            // Wishlist butonlarını al
            const wishlistButtons = document.querySelectorAll('.wishlist-btn');
            
            wishlistButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const productId = this.getAttribute('data-product-id');
                    const icon = this.querySelector('i');
                    
                    // Toggle active class
                    this.classList.toggle('active');
                    
                    // Toggle icon
                    if (this.classList.contains('active')) {
                        icon.classList.remove('bi-heart');
                        icon.classList.add('bi-heart-fill');
                        showNotification('Ürün favorilere eklendi! ❤️', 'success');
                        
                        // API'ye favori ekleme isteği gönder (opsiyonel)
                        // fetch('/api/wishlist/add', { method: 'POST', body: JSON.stringify({product_id: productId}) });
                    } else {
                        icon.classList.remove('bi-heart-fill');
                        icon.classList.add('bi-heart');
                        showNotification('Ürün favorilerden çıkarıldı', 'info');
                        
                        // API'ye favori çıkarma isteği gönder (opsiyonel)
                        // fetch('/api/wishlist/remove', { method: 'POST', body: JSON.stringify({product_id: productId}) });
                    }
                    
                    // Butonu hafifçe animate et
                    this.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                });
            });
        });
        
        
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ticaret\resources\views/welcome.blade.php ENDPATH**/ ?>