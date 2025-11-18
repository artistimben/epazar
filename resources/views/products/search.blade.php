@extends('layouts.app')

@section('title', 'Arama Sonuçları: ' . $query)
@section('description', '"' . $query . '" için arama sonuçları. En uygun ürünleri bulun.')

@section('content')
<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <div class="row">
        <!-- Left Sidebar - Filters -->
        <div class="col-lg-3 col-md-4" style="margin-bottom: 30px;">
            <!-- Filter Card -->
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); position: sticky; top: 100px; max-height: calc(100vh - 120px); overflow-y: auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--theme-primary);">
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: #2d3748; margin: 0;">
                        <i class="bi bi-funnel"></i> Filtreler
                    </h3>
                    @if(request()->hasAny(['category', 'min_price', 'max_price', 'brand', 'in_stock', 'on_sale', 'featured', 'new']))
                        <a href="{{ route('search', ['q' => $query]) }}" style="font-size: 0.8rem; color: #ef4444; text-decoration: none;">
                            <i class="bi bi-x-circle"></i> Tümünü Temizle
                        </a>
                    @endif
                </div>
                
                <!-- Quick Filters -->
                <div style="margin-bottom: 25px;">
                    <h4 style="font-size: 0.95rem; font-weight: 600; color: #2d3748; margin-bottom: 12px;">Hızlı Filtreler</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <a href="{{ route('search', array_merge(request()->all(), ['in_stock' => 1])) }}" 
                           class="filter-badge {{ request('in_stock') ? 'active' : '' }}"
                           style="display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; text-decoration: none; border: 1px solid #e2e8f0; {{ request('in_stock') ? 'background: var(--theme-primary); color: white; border-color: var(--theme-primary);' : 'background: white; color: #64748b;' }}">
                            <i class="bi bi-check-circle"></i> Stokta Var
                        </a>
                        <a href="{{ route('search', array_merge(request()->all(), ['on_sale' => 1])) }}" 
                           class="filter-badge {{ request('on_sale') ? 'active' : '' }}"
                           style="display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; text-decoration: none; border: 1px solid #e2e8f0; {{ request('on_sale') ? 'background: var(--theme-primary); color: white; border-color: var(--theme-primary);' : 'background: white; color: #64748b;' }}">
                            <i class="bi bi-percent"></i> İndirimli
                        </a>
                        <a href="{{ route('search', array_merge(request()->all(), ['new' => 1])) }}" 
                           class="filter-badge {{ request('new') ? 'active' : '' }}"
                           style="display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; text-decoration: none; border: 1px solid #e2e8f0; {{ request('new') ? 'background: var(--theme-primary); color: white; border-color: var(--theme-primary);' : 'background: white; color: #64748b;' }}">
                            <i class="bi bi-star"></i> Yeni
                        </a>
                    </div>
                </div>
                
                <!-- Category Filter -->
                @if(isset($categories) && $categories->count() > 0)
                <div style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #e2e8f0;">
                    <h4 style="font-size: 0.95rem; font-weight: 600; color: #2d3748; margin-bottom: 12px;">
                        <i class="bi bi-folder"></i> Kategoriler
                    </h4>
                    <div style="max-height: 300px; overflow-y: auto;">
                        @foreach($categories->sortBy('name') as $category)
                            <div class="form-check" style="margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                <div style="flex: 1;">
                                    <input class="form-check-input" type="radio" name="category" id="cat{{ $category->id }}" 
                                           onchange="window.location.href='{{ route('search', array_merge(request()->except('category'), ['q' => $query, 'category' => $category->id])) }}'"
                                           {{ request('category') == $category->id ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cat{{ $category->id }}" style="font-size: 0.9rem; color: #64748b; cursor: pointer;">
                                        {{ $category->name }}
                                    </label>
                                </div>
                                <span style="font-size: 0.75rem; color: #94a3b8; background: #f1f5f9; padding: 2px 8px; border-radius: 10px;">
                                    {{ $categoryCounts[$category->id] ?? 0 }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Brand Filter -->
                @if(isset($brands) && count($brands) > 0)
                <div style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #e2e8f0;">
                    <h4 style="font-size: 0.95rem; font-weight: 600; color: #2d3748; margin-bottom: 12px;">
                        <i class="bi bi-tag"></i> Marka
                    </h4>
                    <div style="max-height: 200px; overflow-y: auto;">
                        @foreach($brands as $brandName)
                            <div class="form-check" style="margin-bottom: 8px;">
                                <input class="form-check-input" type="radio" name="brand" id="brand{{ $loop->index }}" 
                                       onchange="window.location.href='{{ route('search', array_merge(request()->except('brand'), ['q' => $query, 'brand' => $brandName])) }}'"
                                       {{ request('brand') == $brandName ? 'checked' : '' }}>
                                <label class="form-check-label" for="brand{{ $loop->index }}" style="font-size: 0.9rem; color: #64748b; cursor: pointer;">
                                    {{ $brandName }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Price Filter -->
                <div style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #e2e8f0;">
                    <h4 style="font-size: 0.95rem; font-weight: 600; color: #2d3748; margin-bottom: 12px;">
                        <i class="bi bi-currency-dollar"></i> Fiyat Aralığı
                    </h4>
                    @if(isset($priceRange))
                        <div style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 10px;">
                            {{ number_format($priceRange['min']) }} ₺ - {{ number_format($priceRange['max']) }} ₺
                        </div>
                    @endif
                    <form method="GET" action="{{ route('search') }}" id="priceForm">
                        <input type="hidden" name="q" value="{{ $query }}">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('brand'))
                            <input type="hidden" name="brand" value="{{ request('brand') }}">
                        @endif
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control form-control-sm" 
                                       placeholder="Min ₺" 
                                       value="{{ request('min_price') }}" 
                                       min="{{ $priceRange['min'] ?? 0 }}"
                                       style="border-radius: 6px; font-size: 0.85rem;">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control form-control-sm" 
                                       placeholder="Max ₺" 
                                       value="{{ request('max_price') }}"
                                       max="{{ $priceRange['max'] ?? 99999 }}"
                                       style="border-radius: 6px; font-size: 0.85rem;">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary w-100" style="background: var(--theme-primary); border: none; border-radius: 6px; padding: 8px; font-size: 0.85rem; font-weight: 600;">
                            <i class="bi bi-check2"></i> Fiyat Filtrele
                        </button>
                    </form>
                </div>
                
            </div>
        </div>

        <!-- Right Content - Products -->
        <div class="col-lg-9 col-md-8">
            @if($results->count() > 0)
                <!-- Results Bar -->
                <div class="results-bar" style="background: white; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                    <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                        @if($query)
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 0.9rem; color: #64748b;">Arama:</span>
                                <span style="background: #f1f5f9; padding: 6px 12px; border-radius: 6px; font-weight: 600; color: var(--theme-primary); font-size: 0.9rem;">
                                    "{{ $query }}"
                                </span>
                            </div>
                        @endif
                        <span style="font-weight: 600; color: #2d3748; font-size: 0.95rem;">
                            <i class="bi bi-grid-3x3-gap"></i> {{ $results->total() }} ürün
                        </span>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <label style="font-size: 0.9rem; font-weight: 600; color: #64748b; margin: 0; white-space: nowrap;">
                            <i class="bi bi-sort-down"></i> Sırala:
                        </label>
                        <select class="form-select form-select-sm" style="border-radius: 8px; font-size: 0.9rem; min-width: 200px; border-color: #e2e8f0;" onchange="window.location.href=this.value">
                            <option value="{{ route('search', array_merge(request()->except('sort'), ['q' => $query])) }}">Varsayılan</option>
                            <option value="{{ route('search', array_merge(request()->all(), ['sort' => 'price_asc'])) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                Fiyat: Düşükten Yükseğe
                            </option>
                            <option value="{{ route('search', array_merge(request()->all(), ['sort' => 'price_desc'])) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                Fiyat: Yüksekten Düşüğe
                            </option>
                            <option value="{{ route('search', array_merge(request()->all(), ['sort' => 'newest'])) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                En Yeni Ürünler
                            </option>
                            <option value="{{ route('search', array_merge(request()->all(), ['sort' => 'popular'])) }}" {{ request('sort') == 'popular' ? 'selected' : '' }}>
                                En Popüler
                            </option>
                            <option value="{{ route('search', array_merge(request()->all(), ['sort' => 'rating'])) }}" {{ request('sort') == 'rating' ? 'selected' : '' }}>
                                En Yüksek Puan
                            </option>
                        </select>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="row g-3">
                    @foreach($results as $product)
                        <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                            <div class="product-card" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.08); transition: all 0.3s ease; height: 100%;">
                                @php
                                    // Vendor slug oluştur - 'satici' kullanma, vendor ID kullan
                                    if ($product->vendor && $product->vendor->business_name) {
                                        $vendorSlug = \Illuminate\Support\Str::slug($product->vendor->business_name);
                                    } elseif ($product->vendor && $product->vendor->id) {
                                        $vendorSlug = 'vendor-' . $product->vendor->id;
                                    } elseif ($product->vendor_id) {
                                        $vendorSlug = 'vendor-' . $product->vendor_id;
                                    } else {
                                        $vendorSlug = 'vendor-unknown';
                                    }
                                @endphp
                                <a href="{{ route('products.show', [$vendorSlug, $product->slug]) }}" style="text-decoration: none; color: inherit; display: block;">
                                    <!-- Product Image -->
                                    <div style="position: relative; padding-top: 100%; overflow: hidden; background: white;">
                                        @if($product->main_image)
                                            @php
                                                // Resim yolunu düzenle
                                                $imageSrc = $product->main_image;
                                                
                                                // HTTP/HTTPS URL'leri olduğu gibi kullan
                                                if (!str_starts_with($imageSrc, 'http://') && !str_starts_with($imageSrc, 'https://')) {
                                                    // Local dosya ise storage path ekle
                                                    if (str_starts_with($imageSrc, 'products/')) {
                                                        $imageSrc = asset('storage/' . $imageSrc);
                                                    } else {
                                                        $imageSrc = asset('storage/products/' . $imageSrc);
                                                    }
                                                }
                                            @endphp
                                            <img src="{{ $imageSrc }}" 
                                                 alt="{{ $product->name }}"
                                                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; padding: 10px;"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: none; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                <div style="text-align: center;">
                                                    <i class="bi bi-image" style="font-size: 2.5rem; color: white; opacity: 0.7; display: block; margin-bottom: 8px;"></i>
                                                    <small style="color: white; opacity: 0.8; font-size: 0.7rem;">Resim Yüklenemedi</small>
                                                </div>
                                            </div>
                                        @else
                                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                <div style="text-align: center;">
                                                    <i class="bi bi-box-seam" style="font-size: 2.5rem; color: white; opacity: 0.7; display: block; margin-bottom: 8px;"></i>
                                                    <small style="color: white; opacity: 0.8; font-size: 0.7rem;">Resim Yok</small>
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if(isset($product->discount_percentage) && $product->discount_percentage > 0)
                                            <div style="position: absolute; top: 8px; right: 8px; background: #ef4444; color: white; padding: 4px 8px; border-radius: 5px; font-weight: 600; font-size: 0.75rem;">
                                                -%{{ $product->discount_percentage }}
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Product Info -->
                                    <div style="padding: 12px;">
                                        <h3 style="font-size: 0.85rem; font-weight: 600; color: #2d3748; margin-bottom: 8px; line-height: 1.3; height: 36px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                            {{ $product->name }}
                                        </h3>
                                        
                                        <div style="margin-top: 10px;">
                                            @if($product->compare_price_try && $product->compare_price_try > $product->try_price)
                                                <div style="color: #94a3b8; font-size: 0.75rem; text-decoration: line-through; margin-bottom: 2px;">
                                                    {{ number_format($product->compare_price_try, 2) }} ₺
                                                </div>
                                                <div style="color: var(--theme-primary); font-size: 1.1rem; font-weight: 700;">
                                                    {{ number_format($product->try_price, 2) }} ₺
                                                </div>
                                            @else
                                                <div style="color: var(--theme-primary); font-size: 1.1rem; font-weight: 700;">
                                                    {{ number_format($product->try_price, 2) }} ₺
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                                
                                <!-- Add to Cart Button -->
                                <div style="padding: 0 12px 12px;">
                                    <button class="btn btn-primary btn-sm w-100 add-to-cart" data-product-id="{{ $product->id }}" style="background: var(--theme-primary); border: none; padding: 8px; border-radius: 6px; font-weight: 600; font-size: 0.8rem; transition: all 0.3s;">
                                        <i class="bi bi-cart-plus"></i> Sepete Ekle
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="margin-top: 40px;">
                    <div class="custom-pagination">
                        {{ $results->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <!-- No Results -->
                <div style="background: white; padding: 60px 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <div style="font-size: 5rem; color: #e2e8f0; margin-bottom: 20px;">
                        <i class="bi bi-search"></i>
                    </div>
                    <h2 style="font-size: 1.5rem; font-weight: 700; color: #2d3748; margin-bottom: 15px;">
                        Üzgünüz, sonuç bulunamadı
                    </h2>
                    <p style="font-size: 1.1rem; color: #64748b; margin-bottom: 30px;">
                        "<strong>{{ $query }}</strong>" için herhangi bir ürün bulunamadı.
                    </p>
                    
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; max-width: 600px; margin: 0 auto 30px;">
                        <p style="font-weight: 600; color: #2d3748; margin-bottom: 10px;">Öneriler:</p>
                        <ul style="list-style: none; padding: 0; margin: 0; color: #64748b; text-align: left;">
                            <li style="padding: 5px 0;"><i class="bi bi-check2" style="color: var(--theme-primary);"></i> Farklı anahtar kelimeler deneyin</li>
                            <li style="padding: 5px 0;"><i class="bi bi-check2" style="color: var(--theme-primary);"></i> Daha genel terimler kullanın</li>
                            <li style="padding: 5px 0;"><i class="bi bi-check2" style="color: var(--theme-primary);"></i> Yazım hatası olup olmadığını kontrol edin</li>
                        </ul>
                    </div>
                    
                    <a href="{{ route('home') }}" class="btn btn-primary" style="background: var(--theme-primary); border: none; padding: 12px 40px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block;">
                        <i class="bi bi-house"></i> Ana Sayfaya Dön
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
    }
    
    .product-card button:hover {
        background: var(--theme-primary-dark) !important;
        transform: scale(1.02);
    }
    
    .form-check-input:checked {
        background-color: var(--theme-primary);
        border-color: var(--theme-primary);
    }
    
    .form-check-label:hover {
        color: var(--theme-primary) !important;
    }
    
    /* Filter Badge Hover */
    .filter-badge:not(.active):hover {
        background: #f8f9fa !important;
        border-color: var(--theme-primary) !important;
        color: var(--theme-primary) !important;
        transform: translateY(-2px);
        transition: all 0.2s ease;
    }
    
    .filter-badge {
        transition: all 0.2s ease;
    }
    
    .results-bar {
        transition: all 0.3s ease;
    }
    
    /* Custom Pagination */
    .custom-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .custom-pagination nav {
        background: white;
        padding: 20px 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .custom-pagination .pagination {
        margin: 0;
        gap: 5px;
    }
    
    .custom-pagination .page-item {
        margin: 0;
    }
    
    .custom-pagination .page-link {
        border: 1px solid #e2e8f0;
        color: #64748b;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        min-width: 45px;
        text-align: center;
    }
    
    .custom-pagination .page-link:hover {
        background: var(--theme-primary);
        color: white;
        border-color: var(--theme-primary);
        transform: translateY(-2px);
    }
    
    .custom-pagination .page-item.active .page-link {
        background: var(--theme-primary);
        border-color: var(--theme-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
    }
    
    .custom-pagination .page-item.disabled .page-link {
        background: #f8f9fa;
        border-color: #e2e8f0;
        color: #cbd5e1;
        cursor: not-allowed;
    }
    
    .custom-pagination .page-item:first-child .page-link,
    .custom-pagination .page-item:last-child .page-link {
        font-weight: 700;
    }
    
    /* Custom scrollbar */
    div[style*="overflow-y: auto"]::-webkit-scrollbar {
        width: 6px;
    }
    
    div[style*="overflow-y: auto"]::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    div[style*="overflow-y: auto"]::-webkit-scrollbar-thumb {
        background: var(--theme-primary);
        border-radius: 10px;
    }
    
    div[style*="overflow-y: auto"]::-webkit-scrollbar-thumb:hover {
        background: var(--theme-primary-dark);
    }
    
    /* Responsive Results Bar */
    @media (max-width: 768px) {
        .results-bar {
            flex-direction: column !important;
            gap: 15px !important;
            align-items: stretch !important;
        }
        
        .results-bar > div {
            width: 100% !important;
        }
        
        .results-bar select {
            width: 100% !important;
        }
        
        /* Responsive Pagination */
        .custom-pagination nav {
            padding: 15px 20px;
        }
        
        .custom-pagination .page-link {
            padding: 8px 12px;
            min-width: 40px;
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 480px) {
        .custom-pagination .pagination {
            gap: 3px;
        }
        
        .custom-pagination .page-link {
            padding: 6px 10px;
            min-width: 35px;
            font-size: 0.85rem;
        }
    }
</style>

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
                button.innerHTML = '<i class="bi bi-hourglass-split"></i> Ekleniyor...';
                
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
                        button.innerHTML = '<i class="bi bi-check-circle"></i> Sepete Eklendi';
                        button.style.background = '#10b981';
                        setTimeout(() => {
                            button.innerHTML = originalText;
                            button.style.background = '';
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
