@extends('layouts.app')

@section('title', $product->name . ' - Ürün Detayı')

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

        .product-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid var(--alibaba-border);
        }

        /* Product Images */
        .product-images {
            padding: 20px;
            background: white;
            position: relative;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .main-image-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            background: white;
            padding: 10px;
            height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            display: block;
        }

        .thumbnail-gallery {
            position: absolute;
            left: 15px;
            top: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 10;
        }

        .thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            opacity: 0.8;
        }

        .thumbnail:hover,
        .thumbnail.active {
            opacity: 1;
            transform: scale(1.05);
            border-color: var(--alibaba-orange);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
        }

        .interaction-icons {
            position: absolute;
            right: 15px;
            top: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 10;
        }
        
        .icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
            color: #4a5568;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .icon-btn:hover {
            background: white;
            transform: scale(1.1);
            color: var(--alibaba-orange);
            box-shadow: 0 12px 35px rgba(0,0,0,0.2);
        }

        /* Zoom Modal */
        .zoom-modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            backdrop-filter: blur(10px);
        }

        .zoom-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
            cursor: zoom-in;
            transition: transform 0.3s ease;
        }

        .zoom-content.zoomed {
            cursor: zoom-out;
            transform: translate(-50%, -50%) scale(2);
        }

        .zoom-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10001;
        }

        .zoom-close:hover {
            color: var(--alibaba-orange);
        }

        .zoom-controls {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            z-index: 10001;
        }
        
        .zoom-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .zoom-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }

        /* Son Yorumlar Bölümü */
        .latest-comments-section {
            margin-top: 20px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .comment-section-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--alibaba-text);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .latest-comments {
            margin-bottom: 12px;
        }

        .comment-item {
            margin-bottom: 10px;
        }

        .comment-item:last-child {
            margin-bottom: 0;
        }

        .comment-content {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 6px;
            border-left: 3px solid var(--primary-purple);
        }

        .comment-text {
            font-size: 13px;
            color: #4a5568;
            line-height: 1.4;
            margin-bottom: 6px;
            font-style: italic;
            max-width: 60ch;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .comment-author {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .author-name {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary-purple);
        }

        .comment-date {
            font-size: 11px;
            color: #718096;
        }

        .read-all-comments {
            display: inline-block;
            color: var(--primary-purple);
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: color 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .read-all-comments:hover {
            color: var(--alibaba-orange);
            text-decoration: underline;
        }

        /* Product Info */
        .product-info {
            padding: 20px;
            background: white;
            position: sticky;
            top: 100px;
            z-index: 100;
        }

        .product-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--alibaba-text);
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .rating-section {
            margin-bottom: 15px;
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .stars {
            color: #ffd700;
            font-size: 20px;
        }

        .rating-text {
            color: #718096;
            font-size: 16px;
            font-weight: 500;
        }

        .sku {
            color: #a0aec0;
            font-size: 14px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .seller-info {
            background: linear-gradient(135deg, #f0fff4, #e6fffa);
            padding: 25px;
            border-radius: 16px;
            border-left: 4px solid #48bb78;
            margin-bottom: 30px;
        }

        .seller-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .seller-text {
            color: #2d3748;
            font-size: 16px;
            font-weight: 500;
        }

        .seller-badge {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            padding: 10px 16px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 15px rgba(72,187,120,0.3);
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            color: var(--alibaba-orange);
            margin-bottom: 15px;
        }

        .action-buttons {
            margin-bottom: 20px;
        }

        .btn-add-cart {
            background: var(--primary-purple);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            width: 100%;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
        }

        .btn-add-cart:hover {
            background: var(--alibaba-orange);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
        }
        
        .secondary-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn-secondary {
            background: white;
            border: 1px solid #e2e8f0;
            color: #4a5568;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 12px;
            flex: 1;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-secondary:hover {
            border-color: #667eea;
            color: #667eea;
            background: #f7fafc;
            transform: translateY(-2px);
        }

        .delivery-info {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .delivery-title {
            font-weight: 600;
            margin-bottom: 20px;
            color: #2d3748;
            font-size: 18px;
        }

        .delivery-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            color: #4a5568;
            font-size: 15px;
        }

        .delivery-item:last-child {
            margin-bottom: 0;
        }

        .category-tags {
            display: flex;
            gap: 12px;
        }

        .tag {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .tag-category {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .tag-women {
            background: #e2e8f0;
            color: #4a5568;
        }

        /* Sales Info */
        .sales-info {
            padding: 20px;
            background: var(--alibaba-light-gray);
            position: sticky;
            top: 100px;
            z-index: 100;
        }

        .sales-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--alibaba-text);
            margin-bottom: 15px;
        }
        
        .sales-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .sales-item {
            background: white;
            padding: 10px;
            border-radius: 8px;
            border-left: 3px solid var(--primary-purple);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .sales-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .sales-label {
            font-size: 10px;
            color: #718096;
            margin-bottom: 3px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sales-value {
            font-weight: 600;
            font-size: 13px;
            color: #2d3748;
        }

        .sales-value.stock { color: #48bb78; }
        .sales-value.sales { color: #667eea; }
        .sales-value.views { color: #718096; }
        .sales-value.likes { color: #f56565; }
        .sales-value.trend { color: #48bb78; }
        .sales-value.rating { color: #ffd700; }

        .chart-section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .chart-title {
            font-weight: 600;
            margin-bottom: 20px;
            color: #2d3748;
            font-size: 18px;
        }

        .chart-placeholder {
            height: 100px;
            background: linear-gradient(135deg, #ff6b35, #f7931e);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 8px 25px rgba(255,107,53,0.3);
        }

        .action-buttons-sales {
            display: flex;
            gap: 10px;
        }
        
        .btn-profile {
            background: var(--primary-purple);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 12px;
            flex: 1;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
        }

        .btn-profile:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.3);
        }
        
        .btn-report {
            background: #48bb78;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 12px;
            flex: 1;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
        }

        .btn-report:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(72,187,120,0.3);
        }

        /* Tab Navigation */
        .tab-navigation {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-top: 30px;
            overflow: hidden;
            border: 1px solid var(--alibaba-border);
        }

        .tab-menu {
            display: flex;
            border-bottom: 1px solid var(--alibaba-border);
            background: white;
        }

        .tab-item {
            flex: 1;
            padding: 12px 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            background: none;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            position: relative;
        }

        .tab-item.active {
            color: var(--alibaba-orange);
            font-weight: 600;
        }

        .tab-item.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(135deg, var(--alibaba-orange), var(--alibaba-dark-orange));
        }

        .tab-item:hover {
            background: var(--alibaba-gray);
            color: var(--alibaba-orange);
        }

        .tab-badge {
            background: var(--alibaba-orange);
            color: white;
            padding: 1px 6px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 600;
            margin-left: 6px;
        }

        .tab-content {
            padding: 20px;
            background: white;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        /* Product Description */
        .product-description {
            text-align: center;
        }

        .product-brand {
            font-size: 24px;
            font-weight: 700;
            color: var(--alibaba-text);
            margin-bottom: 10px;
        }

        .product-slogan {
            font-size: 18px;
            color: var(--text-secondary);
            margin-bottom: 40px;
            font-style: italic;
        }

        .product-highlight {
            background: var(--alibaba-gray);
            padding: 60px 40px;
            border-radius: 16px;
            margin-top: 30px;
        }

        .product-highlight-title {
            font-size: 48px;
            font-weight: 800;
            color: var(--alibaba-text);
            text-align: center;
            margin-bottom: 20px;
        }

        /* Reviews Section */
        .reviews-section {
            padding: 20px 0;
        }

        .review-item {
            border-bottom: 1px solid #e2e8f0;
            padding: 25px 0;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .review-user {
            font-weight: 600;
            color: #2d3748;
        }

        .review-rating {
            color: #ffc107;
        }
        
        .review-date {
            color: #718096;
            font-size: 14px;
        }
        
        .review-content {
            color: #4a5568;
            line-height: 1.6;
        }

        /* Q&A Section */
        .qa-section {
            padding: 20px 0;
        }

        .qa-item {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .qa-question {
            background: #f7fafc;
            padding: 20px;
            font-weight: 600;
            color: #2d3748;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .qa-answer {
            padding: 20px;
            background: white;
            color: #4a5568;
            line-height: 1.6;
        }
        
        /* Payment Info */
        .payment-info {
            padding: 20px 0;
        }

        .payment-card {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 20px;
        }
        
        .payment-card-title {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .payment-details {
            color: #4a5568;
            line-height: 1.6;
        }
        
        .terms-section {
            padding: 20px 0;
        }

        .terms-content {
            background: #f7fafc;
            padding: 30px;
            border-radius: 16px;
            color: #4a5568;
            line-height: 1.8;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-images {
                padding: 15px;
            }
            
            .main-image-container {
                height: 350px;
                padding: 8px;
                margin-bottom: 15px;
            }
            
            .thumbnail-gallery {
                position: static;
                transform: none;
                flex-direction: row;
                justify-content: center;
                margin-top: 15px;
                gap: 8px;
            }
            
            .thumbnail {
                width: 45px;
                height: 45px;
            }
            
            .interaction-icons {
                position: static;
                transform: none;
                flex-direction: row;
                justify-content: center;
                margin-top: 15px;
                gap: 8px;
            }
            
            .icon-btn {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .sales-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .main-image-container {
                height: 300px;
            }
            
            .thumbnail {
                width: 40px;
                height: 40px;
            }
            
            .icon-btn {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }

            .action-buttons-sales {
                flex-direction: column;
            }

            .nav-links {
                display: none;
            }

            .product-title {
                font-size: 28px;
            }

            .price {
                font-size: 36px;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Breadcrumb -->
    @if($product->category)
    <div class="container py-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                <li class="breadcrumb-item">
                    <a href="/" style="color: #667eea; text-decoration: none; font-size: 14px;">
                        <i class="bi bi-house-door"></i> Ana Sayfa
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.index') }}" style="color: #667eea; text-decoration: none; font-size: 14px;">
                        Kategoriler
                    </a>
                </li>
                @foreach($product->category->getBreadcrumb() as $breadcrumbCategory)
                <li class="breadcrumb-item">
                    <a href="{{ route('categories.show', $breadcrumbCategory->slug) }}" 
                       style="color: {{ $loop->last ? '#2d3748' : '#667eea' }}; text-decoration: none; font-size: 14px; {{ $loop->last ? 'font-weight: 600;' : '' }}">
                        {{ $breadcrumbCategory->name }}
                    </a>
                </li>
                @endforeach
            </ol>
        </nav>
    </div>
    @endif

    <div class="container py-4">
        @if(!$product->admin_approved || $product->admin_rejected)
            @php
                $isAdmin = session()->has('admin_user');
                $isOwner = false;
                
                if (auth()->check() && auth()->user()->role === 'vendor') {
                    $vendor = DB::connection('products_db')
                        ->table('vendors')
                        ->where('user_id', auth()->user()->id)
                        ->first();
                    
                    if ($vendor) {
                        $isOwner = ($product->vendor_id == $vendor->id);
                    }
                }
            @endphp
            
            @if($isAdmin || $isOwner)
                <div class="alert {{ $product->admin_rejected ? 'alert-danger' : 'alert-warning' }} alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            @if($product->admin_rejected)
                                <i class="bi bi-x-circle-fill" style="font-size: 24px;"></i>
                            @else
                                <i class="bi bi-clock-fill" style="font-size: 24px;"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            @if($product->admin_rejected)
                                <h5 class="alert-heading">Ürün Reddedildi</h5>
                                <p class="mb-0"><strong>Red Sebebi:</strong> {{ $product->rejection_reason }}</p>
                                <hr>
                                <p class="mb-0 small">Bu ürün müşterilere görünmemektedir. Düzenlemeler yapıp tekrar onaya gönderebilirsiniz.</p>
                            @else
                                <h5 class="alert-heading">Ürün Onay Bekliyor</h5>
                                <p class="mb-0">Bu ürün henüz admin tarafından onaylanmadı ve müşterilere görünmemektedir.</p>
                                <hr>
                                <p class="mb-0 small">Ürün onaylandığında müşteriler tarafından görülebilir ve satın alınabilir olacaktır.</p>
                            @endif
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        @endif
        
        <!-- Product Card -->
        <div class="product-card">
                    <div class="row">
                <!-- Product Images -->
                <div class="col-lg-5">
                    <div class="product-images">
                                <div class="main-image-container">
                            <img src="{{ 
                                $product->main_image ? 
                                    (str_starts_with($product->main_image, 'http') ? $product->main_image : asset($product->main_image)) : 
                                    'https://via.placeholder.com/500x500?text=Ürün+Resmi' 
                            }}" 
                                             alt="{{ $product->name }}" 
                                 class="main-image" 
                                 id="mainImage">
                            
                            <div class="thumbnail-gallery">
                                @php
                                    $gallery = is_string($product->gallery) ? json_decode($product->gallery, true) : $product->gallery;
                                    $allImages = [];
                                    
                                    // Ana resmi ekle
                                    if ($product->main_image) {
                                        $allImages[] = $product->main_image;
                                    }
                                    
                                    // Galeri resimlerini ekle
                                    if (is_array($gallery) && count($gallery) > 0) {
                                        foreach ($gallery as $img) {
                                            if ($img && !in_array($img, $allImages)) {
                                                $allImages[] = $img;
                                            }
                                        }
                                    }
                                @endphp
                                @foreach($allImages as $index => $image)
                                    <img src="{{ str_starts_with($image, 'http') ? $image : asset($image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="thumbnail {{ $index === 0 ? 'active' : '' }}" 
                                         onclick="setMainImage('{{ str_starts_with($image, 'http') ? $image : asset($image) }}', this)">
                                @endforeach
                                    </div>
                                    
                            <div class="interaction-icons">
                                <button class="icon-btn" title="Favorilere Ekle" onclick="addToWishlist()">
                                                <i class="bi bi-heart"></i>
                                            </button>
                                <button class="icon-btn" title="Beğen" onclick="likeProduct()">
                                                <i class="bi bi-hand-thumbs-up"></i>
                                            </button>
                                <button class="icon-btn" title="Yakınlaştır" onclick="openZoomModal()">
                                                <i class="bi bi-zoom-in"></i>
                                            </button>
                                        </div>
                                    </div>
                        
                        <!-- Son Yorumlar Bölümü -->
                        <div class="latest-comments-section">
                            <h6 class="comment-section-title">Son Yorumlar</h6>
                            <div class="latest-comments">
                                <div class="comment-item">
                                    <div class="comment-content">
                                        <div class="comment-text">
                                            "Çok kaliteli ürün, hızlı kargo. Tavsiye ederim!"
                                        </div>
                                        <div class="comment-author">
                                            <span class="author-name">Ahmet Y.</span>
                                            <span class="comment-date">2 gün önce</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="comment-item">
                                    <div class="comment-content">
                                        <div class="comment-text">
                                            "Beklediğimden çok daha iyi. Çok memnun kaldım."
                                        </div>
                                        <div class="comment-author">
                                            <span class="author-name">Zeynep K.</span>
                                            <span class="comment-date">5 gün önce</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="comment-item">
                                    <div class="comment-content">
                                        <div class="comment-text">
                                            "Mükemmel kalite, paketleme de çok güzel. Teşekkürler."
                                        </div>
                                        <div class="comment-author">
                                            <span class="author-name">Mehmet A.</span>
                                            <span class="comment-date">1 hafta önce</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="#reviews" class="read-all-comments" onclick="showTab('reviews')">
                                Tüm Yorumları Oku
                            </a>
                                </div>
                            </div>
                        </div>

                <!-- Product Information -->
                <div class="col-lg-4">
                    <div class="product-info">
                        <h1 class="product-title">{{ $product->name }}</h1>
                        
                        <div class="rating-section">
                            <div class="rating">
                            <div class="stars">
                                @php
                                    $rating = $product->rating ?? 0;
                                    $fullStars = floor($rating);
                                    $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $fullStars)
                                        <i class="bi bi-star-fill"></i>
                                    @elseif($i == $fullStars + 1 && $hasHalfStar)
                                        <i class="bi bi-star-half"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                                </div>
                                <span class="rating-text">{{ number_format($product->rating ?? 0, 1) }}</span>
                                <span class="rating-text">{{ $product->reviews_count ?? 0 }} Değerlendirme</span>
                            </div>
                        </div>
                        
                        <div class="sku">SKU: {{ $product->sku ?? 'N/A' }}</div>
                        
                                <div class="seller-info">
                            <div class="seller-details">
                                <div class="seller-text">
                                    Satıcı: 
                                    @php
                                        // Vendor display name - önce business_name, sonra name, en son fallback
                                        $vendorDisplayName = null;
                                        if (!empty($product->vendor->business_name)) {
                                            $vendorDisplayName = $product->vendor->business_name;
                                        } elseif (!empty($product->vendor->name) && $product->vendor->name !== 'Satıcı Mağazası') {
                                            $vendorDisplayName = $product->vendor->name;
                                        } elseif (isset($product->vendor->user) && !empty($product->vendor->user->name)) {
                                            $vendorDisplayName = $product->vendor->user->name;
                                        } else {
                                            // Son çare: direkt veritabanından çek
                                            $vendorData = \Illuminate\Support\Facades\DB::connection('products_db')
                                                ->table('vendors')
                                                ->where('id', $product->vendor_id)
                                                ->select('business_name')
                                                ->first();
                                            $vendorDisplayName = $vendorData->business_name ?? 'Bilinmiyor';
                                        }
                                        // Eğer hala "Satıcı Mağazası" ise ve boş değilse, tekrar kontrol et
                                        if ($vendorDisplayName === 'Satıcı Mağazası' || empty($vendorDisplayName)) {
                                            $vendorData = \Illuminate\Support\Facades\DB::connection('products_db')
                                                ->table('vendors')
                                                ->where('id', $product->vendor_id)
                                                ->select('business_name')
                                                ->first();
                                            if ($vendorData && !empty($vendorData->business_name) && $vendorData->business_name !== 'Satıcı Mağazası') {
                                                $vendorDisplayName = $vendorData->business_name;
                                            }
                                        }
                                        $vendorId = $product->vendor->id ?? $product->vendor_id ?? null;
                                    @endphp
                                    @if($vendorId)
                                        <a href="{{ route('vendor.shop', $vendorId) }}" 
                                           style="color: var(--theme-primary); text-decoration: none; font-weight: 600; transition: color 0.2s;"
                                           onmouseover="this.style.color='var(--theme-primary-dark)'"
                                           onmouseout="this.style.color='var(--theme-primary)'">
                                            {{ $vendorDisplayName }}
                                        </a>
                                    @else
                                        {{ $vendorDisplayName }}
                                    @endif
                                    <br>
                                    <small style="color: #718096;">{{ ($product->vendor->is_verified ?? false) ? 'Resmi Satıcı' : 'Satıcı' }}</small>
                                    </div>
                                <div class="seller-badge">{{ number_format($product->vendor->rating ?? 0, 1) }}</div>
                                    </div>
                                </div>
                        
                        <div class="price">
                            @php
                                // Fiyatı TL olarak al (accessor kullan)
                                $basePrice = $product->try_price;
                                
                                $vatRate = $product->vat_rate ?? 0;
                                $vatAmount = $basePrice * ($vatRate / 100);
                                $priceWithVat = $basePrice + $vatAmount;
                                $displayCurrency = 'TRY';
                                $currencySymbol = '₺';
                            @endphp
                            
                            @if($vatRate > 0)
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <div style="font-size: 32px; font-weight: bold; color: #ff6b35; line-height: 1;">
                                        {{ number_format($basePrice, 2, ',', '.') }} {{ $currencySymbol }}
                                        <span style="font-size: 14px; background: #FEF3C7; color: #92400E; padding: 6px 12px; border-radius: 6px; margin-left: 10px; font-weight: 600; vertical-align: middle;">
                                            + KDV %{{ number_format($vatRate, 0) }}
                                        </span>
                                    </div>
                                    <div style="font-size: 18px; color: #10B981; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                                        <i class="bi bi-check-circle-fill"></i>
                                        KDV Dahil: {{ number_format($priceWithVat, 2, ',', '.') }} {{ $currencySymbol }}
                                    </div>
                                </div>
                            @else
                                <div style="font-size: 32px; font-weight: bold; color: #ff6b35;">
                                    {{ number_format($basePrice, 2, ',', '.') }} {{ $currencySymbol }}
                                </div>
                            @endif
                            
                            @if(isset($product->original_currency) && $product->original_currency !== 'TRY')
                                <small style="font-size: 14px; color: #666; font-weight: normal; display: block; margin-top: 8px;">
                                    (Orijinal: {{ number_format($product->original_price, 2, ',', '.') }} {{ $product->original_currency }})
                                </small>
                            @endif
                        </div>
                        
                        <div class="action-buttons">
                            <button class="btn-add-cart" onclick="addToCart({{ $product->id }})">
                                <i class="bi bi-cart-plus"></i>
                                Sepete Ekle
                            </button>
                            <div class="secondary-buttons">
                                <button class="btn-secondary">
                                    <i class="bi bi-heart"></i>
                                    Favorilere Ekle
                                </button>
                                <button class="btn-secondary">
                                    <i class="bi bi-share"></i>
                                    Paylaş
                            </button>
                                    </div>
                                </div>
                        
                        <div class="delivery-info">
                            <div class="delivery-title">Teslimat Bilgileri</div>
                            <div class="delivery-item">
                                <i class="bi bi-truck text-primary"></i>
                                <span>Tahmini 2-3 iş günü içinde kargoda</span>
                                    </div>
                            <div class="delivery-item">
                                <i class="bi bi-box text-success"></i>
                                <span>Standart Teslimat</span>
                                    </div>
                            <div class="delivery-item">
                                <i class="bi bi-gift text-warning"></i>
                                <span>Ücretsiz Kargo (150₺ üzeri)</span>
                                </div>
                                    </div>
                        
                        <div class="category-tags">
                            @if(isset($product->category) && is_object($product->category) && isset($product->category->name))
                                <span class="tag tag-category">{{ $product->category->name }}</span>
                            @elseif(isset($product->category_name))
                                <span class="tag tag-category">{{ $product->category_name }}</span>
                            @endif
                                    </div>
                </div>
        </div>

                <!-- Sales Information -->
                <div class="col-lg-3">
                    <div class="sales-info">
                        <div class="sales-title">Satış Bilgileri</div>
                        
                        <div class="sales-grid">
                            <div class="sales-item">
                                <div class="sales-label">Stok Durumu</div>
                                <div class="sales-value stock">
                                    @if(($product->stock_quantity ?? 0) > 0)
                                        {{ $product->stock_quantity ?? 0 }} Adet
                                    @else
                                        <span class="text-danger">Stokta Yok</span>
                                    @endif
                                </div>
                    </div>
                            <div class="sales-item">
                                <div class="sales-label">Satış Sayısı</div>
                                <div class="sales-value sales">{{ $product->sold_count ?? 0 }} adet</div>
                    </div>
                            <div class="sales-item">
                                <div class="sales-label">Görüntülenme</div>
                                <div class="sales-value views">{{ $product->view_count ?? 0 }} kez</div>
                    </div>
                            <div class="sales-item">
                                <div class="sales-label">Beğeni</div>
                                <div class="sales-value likes">{{ $product->likes_count ?? 0 }} kişi</div>
                    </div>
                            <div class="sales-item">
                                <div class="sales-label">Son Güncelleme</div>
                                <div class="sales-value">
                                    @if(isset($product->updated_at))
                                        {{ \Carbon\Carbon::parse($product->updated_at)->diffForHumans() }}
                                    @else
                                        Bilinmiyor
                                    @endif
                                </div>
                    </div>
                            <div class="sales-item">
                                <div class="sales-label">Durum</div>
                                <div class="sales-value">
                                    @if(isset($product->is_active) && $product->is_active)
                                        <span class="text-success">Aktif</span>
                                    @else
                                        <span class="text-danger">Pasif</span>
                                    @endif
                                </div>
                    </div>
                            <div class="sales-item">
                                <div class="sales-label">Satıcı Puanı</div>
                                <div class="sales-value rating">{{ number_format($product->vendor->rating ?? 0, 1) }} ★</div>
            </div>
        </div>

                        <div class="chart-section">
                            <div class="chart-title">Son 7 Gün Satış</div>
                            <div class="chart-placeholder">
                                Günlük satış grafiği
        </div>
    </div>

                        <div class="action-buttons-sales">
                            <button class="btn-profile">
                                <i class="bi bi-person"></i>
                                Satıcı Profili
                            </button>
                            <button class="btn-report">
                                <i class="bi bi-flag"></i>
                                Ürünü Bildir
                            </button>
                                </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="tab-navigation">
            <div class="tab-menu">
                <button class="tab-item active" onclick="showTab('description')">
                    Ürün Açıklaması
                </button>
                <button class="tab-item" onclick="showTab('reviews')">
                    Yorumlar
                    <span class="tab-badge">{{ $product->reviews_count ?? 0 }}</span>
                </button>
                <button class="tab-item" onclick="showTab('qa')">
                    Soru Cevap
                    <span class="tab-badge">{{ $product->questions_count ?? 0 }}</span>
                </button>
                <button class="tab-item" onclick="showTab('installments')">
                    Kredi Kart Taksitleri
                </button>
                <button class="tab-item" onclick="showTab('credit')">
                    Alışveriş Kredisi
                </button>
                <button class="tab-item" onclick="showTab('terms')">
                    İptal ve İade Koşulları
                </button>
        </div>

            <div class="tab-content">
                <!-- Product Description Tab -->
                <div id="description" class="tab-panel active">
            <div class="product-description">
                        <div style="text-align: left; margin-top: 30px; color: #4a5568; line-height: 1.8;">
                            <h3 style="color: #2d3748; margin-bottom: 20px;">{{ $product->name }}</h3>
                            
                            @if($product->short_description)
                                <div style="margin-bottom: 20px; padding: 15px; background: #f7fafc; border-radius: 8px;">
                                    <strong>Kısa Açıklama:</strong>
                                    <p>{{ $product->short_description }}</p>
                                </div>
                            @endif
                            
                            <div style="margin-bottom: 20px;">
                                <strong>Detaylı Açıklama:</strong>
                                <p>{!! nl2br(e($product->description ?? 'Ürün açıklaması henüz eklenmemiş.')) !!}</p>
                            </div>
                            
                            @if(isset($product->category) && is_object($product->category) && isset($product->category->name))
                                <p><strong>Kategori:</strong> {{ $product->category->name }}</p>
                            @elseif(isset($product->category_name))
                                <p><strong>Kategori:</strong> {{ $product->category_name }}</p>
                            @endif
                            
                            @if(isset($product->sku) && $product->sku)
                                <p><strong>SKU:</strong> {{ $product->sku }}</p>
                            @endif

                            @if(isset($product->barcode) && $product->barcode)
                                <p><strong>Barkod:</strong> {{ $product->barcode }}</p>
                            @endif
                            
                            @if($product->attributes)
                                @php
                                    $attributes = is_string($product->attributes) 
                                        ? json_decode($product->attributes, true) 
                                        : (is_array($product->attributes) ? $product->attributes : []);
                                    
                                    // Gereksiz anahtarları filtrele
                                    $excludedKeys = ['Detay', 'detay', 'EAN Kodu', 'Üretici link', 'link', 'Garanti Süresi', 'Garantı Süresi'];
                                @endphp
                                
                                @if(is_array($attributes) && count($attributes) > 0)
                                    <div style="margin-top: 30px;">
                                        <h4 style="color: #2d3748; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="bi bi-info-circle-fill" style="color: #8B5CF6;"></i> Ürün Özellikleri
                                        </h4>
                                        
                                        @if(isset($attributes['Ürün Özellikleri']) && is_array($attributes['Ürün Özellikleri']))
                                            <div style="margin-bottom: 25px;">
                                                <h5 style="color: #4a5568; margin-bottom: 12px; font-size: 16px;">
                                                    <i class="bi bi-cpu"></i> Teknik Özellikler
                                                </h5>
                                                <div style="overflow-x: auto;">
                                                    <table style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden;">
                                                        <tbody>
                                                            @foreach($attributes['Ürün Özellikleri'] as $key => $value)
                                                                @if(!in_array($key, $excludedKeys) && strlen($value) < 200)
                                                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                                                        <td style="padding: 12px 15px; font-weight: 600; color: #4a5568; width: 35%; background: #f7fafc;">
                                                                            {{ $key }}
                                                                        </td>
                                                                        <td style="padding: 12px 15px; color: #2d3748;">
                                                                            {{ $value }}
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endif
                    </div>
                    </div>
                    </div>
        
                <!-- Reviews Tab -->
                <div id="reviews" class="tab-panel">
                    <div class="reviews-section">
                        <h3 style="color: #2d3748; margin-bottom: 30px;">Müşteri Değerlendirmeleri</h3>
                        
                        @forelse((isset($product->reviews) ? $product->reviews : []) as $review)
                        <div class="review-item">
                            <div class="review-header">
                                <div>
                                    <div class="review-user">{{ $review->user->name ?? 'Anonim' }}</div>
                                    <div class="review-date">{{ $review->created_at->format('d F Y') }}</div>
                                </div>
                                <div class="review-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <div class="review-content">
                                {{ $review->comment }}
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <p class="text-muted">Henüz değerlendirme yapılmamış. İlk yorumu siz yapın!</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Q&A Tab -->
                <div id="qa" class="tab-panel">
                    <div class="qa-section">
                        <h3 style="color: #2d3748; margin-bottom: 30px;">Sık Sorulan Sorular</h3>
                        
                        <div class="qa-item">
                            <div class="qa-question">
                                <span>Bu ürün hangi renklerde mevcut?</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            <div class="qa-answer">
                                Ürünümüz şu anda pembe, sarı ve mavi renklerde mevcuttur. Yeni renk seçenekleri yakında eklenecektir.
                            </div>
                        </div>

                        <div class="qa-item">
                            <div class="qa-question">
                                <span>Teslimat süresi ne kadar?</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            <div class="qa-answer">
                                Standart teslimat süremiz 2-3 iş günüdür. 150₺ üzeri alışverişlerde kargo ücretsizdir.
                            </div>
                        </div>

                        <div class="qa-item">
                            <div class="qa-question">
                                <span>İade politikası nasıl?</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            <div class="qa-answer">
                                14 gün içinde koşulsuz iade hakkınız bulunmaktadır. Ürün orijinal ambalajında olmalıdır.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Installments Tab -->
                <div id="installments" class="tab-panel">
                    <div class="payment-info">
                        <h3 style="color: #2d3748; margin-bottom: 30px;">Kredi Kart Taksitleri</h3>
                        
                        <div class="payment-card">
                            <div class="payment-card-title">Taksit Seçenekleri</div>
                            <div class="payment-details">
                                <p><strong>2 Taksit:</strong> Aylık 1,355.50₺</p>
                                <p><strong>3 Taksit:</strong> Aylık 903.67₺</p>
                                <p><strong>6 Taksit:</strong> Aylık 451.83₺</p>
                                <p><strong>9 Taksit:</strong> Aylık 301.22₺</p>
                                <p><strong>12 Taksit:</strong> Aylık 225.92₺</p>
                            </div>
                        </div>

                        <div class="payment-card">
                            <div class="payment-card-title">Kabul Edilen Kartlar</div>
                            <div class="payment-details">
                                <p>Visa, Mastercard, American Express ve Troy kartları kabul edilmektedir.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Credit Tab -->
                <div id="credit" class="tab-panel">
                    <div class="payment-info">
                        <h3 style="color: #2d3748; margin-bottom: 30px;">Alışveriş Kredisi</h3>
                        
                        <div class="payment-card">
                            <div class="payment-card-title">Kredi Seçenekleri</div>
                            <div class="payment-details">
                                <p><strong>12 Aya Varan Taksit:</strong> Aylık 59.74₺'den başlayan ödeme fırsatları</p>
                                <p><strong>36 Aya Varan Taksit:</strong> Aylık 32₺'den başlayan ödeme fırsatları</p>
                                <p><strong>Faiz Oranı:</strong> %0 faizle taksitlendirme imkanı</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terms Tab -->
                <div id="terms" class="tab-panel">
                    <div class="terms-section">
                        <h3 style="color: #2d3748; margin-bottom: 30px;">İptal ve İade Koşulları</h3>
                        
                        <div class="terms-content">
                            <h4 style="color: #2d3748; margin-bottom: 15px;">İade Koşulları:</h4>
                            <p>• 14 gün içinde koşulsuz iade hakkınız bulunmaktadır.</p>
                            <p>• Ürün orijinal ambalajında ve etiketli olarak iade edilmelidir.</p>
                            <p>• İade kargo ücreti müşteriye aittir.</p>
                            
                            <h4 style="color: #2d3748; margin-top: 25px; margin-bottom: 15px;">İptal Koşulları:</h4>
                            <p>• Sipariş verildikten sonra 1 saat içinde iptal edilebilir.</p>
                            <p>• Kargo çıktıktan sonra iptal işlemi yapılamaz.</p>
                            <p>• İptal edilen siparişlerin tutarı 3-5 iş günü içinde iade edilir.</p>
                            
                            <h4 style="color: #2d3748; margin-top: 25px; margin-bottom: 15px;">Garanti Koşulları:</h4>
                            <p>• Tüm ürünlerimiz 2 yıl garanti kapsamındadır.</p>
                            <p>• Garanti kapsamındaki arızalar için ücretsiz onarım hizmeti verilir.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        
        <!-- Zoom Modal -->
        <div id="zoomModal" class="zoom-modal">
            <span class="zoom-close" onclick="closeZoomModal()">&times;</span>
        <div class="zoom-content" id="zoomContent" onclick="toggleZoom()">
            <img id="zoomImage" src="" alt="" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            </div>
            <div class="zoom-controls">
            <button class="zoom-btn" onclick="zoomIn()">
                <i class="bi bi-zoom-in"></i> Yakınlaştır
                </button>
            <button class="zoom-btn" onclick="zoomOut()">
                <i class="bi bi-zoom-out"></i> Uzaklaştır
                </button>
            <button class="zoom-btn" onclick="resetZoom()">
                <i class="bi bi-arrow-clockwise"></i> Sıfırla
                </button>
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setMainImage(imageSrc, thumbnail) {
            document.getElementById('mainImage').src = imageSrc;
        
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbnail.classList.add('active');
        }

        function addToCart(productId) {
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
                    // Update cart count badge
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

        function showTab(tabId) {
            // Hide all tab panels
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.remove('active');
            });
            
            // Remove active class from all tab items
            document.querySelectorAll('.tab-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected tab panel
            document.getElementById(tabId).classList.add('active');
            
            // Add active class to clicked tab item
            event.target.classList.add('active');
        }
        
        // Zoom functionality
        let currentZoom = 1;
        const maxZoom = 3;
        const minZoom = 1;

        function openZoomModal() {
            const mainImage = document.getElementById('mainImage');
            const zoomImage = document.getElementById('zoomImage');
            const zoomModal = document.getElementById('zoomModal');
            
            zoomImage.src = mainImage.src;
            zoomImage.alt = mainImage.alt;
            zoomModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
            
            // Reset zoom level
            currentZoom = 1;
            updateZoom();
        }
        
        function closeZoomModal() {
            const zoomModal = document.getElementById('zoomModal');
            zoomModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            // Reset zoom
            currentZoom = 1;
            updateZoom();
        }

        function toggleZoom() {
            if (currentZoom === 1) {
                currentZoom = 2;
            } else {
                currentZoom = 1;
            }
            updateZoom();
        }
        
        function zoomIn() {
            if (currentZoom < maxZoom) {
                currentZoom += 0.5;
                updateZoom();
            }
        }
        
        function zoomOut() {
            if (currentZoom > minZoom) {
                currentZoom -= 0.5;
                updateZoom();
            }
        }
        
        function resetZoom() {
            currentZoom = 1;
            updateZoom();
        }
        
        function updateZoom() {
            const zoomContent = document.getElementById('zoomContent');
            zoomContent.style.transform = `translate(-50%, -50%) scale(${currentZoom})`;
            
            if (currentZoom > 1) {
                zoomContent.classList.add('zoomed');
            } else {
                zoomContent.classList.remove('zoomed');
            }
        }

        function addToWishlist() {
            // Wishlist functionality
            const heartBtn = event.target.closest('.icon-btn');
            heartBtn.style.color = '#ff6b9d';
            heartBtn.style.transform = 'scale(1.2)';
            
            setTimeout(() => {
                heartBtn.style.transform = 'scale(1.15)';
            }, 200);
            
            // You can add actual wishlist logic here
            console.log('Added to wishlist');
        }

        function likeProduct() {
            // Like functionality
            const likeBtn = event.target.closest('.icon-btn');
            likeBtn.style.color = '#667eea';
            likeBtn.style.transform = 'scale(1.2)';
            
            setTimeout(() => {
                likeBtn.style.transform = 'scale(1.15)';
            }, 200);
            
            // You can add actual like logic here
            console.log('Product liked');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const zoomModal = document.getElementById('zoomModal');
            if (event.target === zoomModal) {
                closeZoomModal();
            }
        }

        // Keyboard controls
        document.addEventListener('keydown', function(event) {
            const zoomModal = document.getElementById('zoomModal');
            if (zoomModal.style.display === 'block') {
                switch(event.key) {
                    case 'Escape':
                        closeZoomModal();
                        break;
                    case '+':
                    case '=':
                        zoomIn();
                        break;
                    case '-':
                        zoomOut();
                        break;
                    case '0':
                        resetZoom();
                        break;
                }
            }
        });
    </script>

@endsection