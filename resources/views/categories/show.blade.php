@extends('layouts.app')

@section('title', $category->name . ' - ' . config('app.name'))

@section('styles')
<style>
    .category-header {
        background: linear-gradient(135deg, var(--theme-primary), var(--theme-primary-dark));
        padding: 10px 0;
        margin-bottom: 20px;
    }
    
    .category-title {
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
    }
    
    .category-breadcrumb {
        color: rgba(255,255,255,0.9);
        font-size: 0.8rem;
        margin-bottom: 5px;
    }
    
    .category-breadcrumb a {
        color: white;
        text-decoration: none;
    }
    
    .category-breadcrumb a:hover {
        text-decoration: underline;
    }
    
    .filter-sidebar {
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        padding: 16px;
        position: sticky;
        top: 100px;
    }
    
    /* Accordion Style - Hepsiburada Tarzı */
    .filter-accordion {
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 0;
    }
    
    .filter-accordion:last-child {
        border-bottom: none;
    }
    
    .filter-accordion-btn {
        width: 100%;
        background: none;
        border: none;
        padding: 12px 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1f2937;
        cursor: pointer;
        transition: color 0.2s;
    }
    
    .filter-accordion-btn:hover {
        color: var(--theme-primary);
    }
    
    .filter-accordion-btn i.bi-chevron-down {
        font-size: 0.75rem;
        transition: transform 0.3s;
    }
    
    .filter-accordion-btn[aria-expanded="true"] i.bi-chevron-down {
        transform: rotate(180deg);
    }
    
    .filter-accordion-content {
        padding: 12px 0 16px 16px;
    }
    
    .form-check {
        margin-bottom: 8px;
        font-size: 0.85rem;
    }
    
    .form-check-label {
        color: #4b5563;
        cursor: pointer;
        font-weight: 400;
    }
    
    .form-check-input {
        cursor: pointer;
    }
    
    .category-filter-link {
        display: block;
        padding: 8px 0;
        color: #4b5563;
        text-decoration: none;
        font-size: 0.85rem;
        transition: color 0.2s;
    }
    
    .category-filter-link:hover {
        color: var(--theme-primary);
    }
    
    /* Brand Filter Search */
    .brand-item {
        margin-bottom: 6px;
        display: block;
    }
    
    /* Scrollbar Styling */
    .filter-accordion-content div::-webkit-scrollbar {
        width: 4px;
    }
    
    .filter-accordion-content div::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 4px;
    }
    
    .subcategory-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 10px;
        background: white;
    }
    
    .subcategory-card:hover {
        background-color: var(--theme-primary-light);
        border-color: var(--theme-primary);
        transform: translateX(5px);
    }
    
    .subcategory-img {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        object-fit: cover;
        background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
    }
    
    .subcategory-info {
        flex: 1;
    }
    
    .subcategory-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }
    
    .subcategory-count {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }
    
    .modern-product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .modern-product-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-5px);
    }
    
    .modern-product-card > a {
        text-decoration: none;
        color: inherit;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .modern-product-card > a:hover {
        text-decoration: none;
        color: inherit;
    }
    
    .product-image-wrapper {
        position: relative;
        width: 100%;
        padding-top: 75%;
        overflow: hidden;
        background: #f8f9fa;
    }
    
    .product-image-wrapper img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
    }
    
    .modern-product-card:hover .product-image-wrapper img {
        transform: scale(1.05);
    }
    
    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: var(--theme-primary);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        z-index: 2;
    }
    
    .product-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s ease;
    }
    
    .modern-product-card:hover .product-actions {
        opacity: 1;
        transform: translateX(0);
    }
    
    .action-btn {
        background: white;
        border: none;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.2s ease;
    }
    
    .action-btn:hover {
        background: var(--theme-primary);
        color: white;
        transform: scale(1.1);
    }
    
    .product-info {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    
    .product-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 10px;
        line-height: 1.4;
        height: 2.8em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    .product-price-section {
        margin-top: auto;
        margin-bottom: 12px;
    }
    
    .product-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--theme-primary);
    }
    
    .product-old-price {
        font-size: 0.85rem;
        color: var(--text-secondary);
        text-decoration: line-through;
        margin-right: 8px;
    }
    
    .product-cart-btn {
        width: 100%;
        padding: 10px;
        background: var(--theme-primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .product-cart-btn:hover {
        background: var(--theme-primary-dark);
        transform: translateY(-2px);
    }
    
    .sort-bar {
        background: white;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .result-count {
        font-size: 0.9rem;
        color: var(--text-secondary);
    }
    
    .result-count strong {
        color: var(--theme-primary);
    }
</style>
@endsection

@section('content')
    <!-- Category Header -->
    <div class="category-header" style="margin-top: 20px;">
        <div class="container">
            <div class="category-breadcrumb mb-2">
                <a href="{{ route('home') }}">Ana Sayfa</a> / 
                <a href="#">Kategoriler</a> / 
                <span>{{ $category->name }}</span>
            </div>
            <h1 class="category-title">{{ $category->name }}</h1>
            @if($category->description)
            <p class="text-white mt-2" style="opacity: 0.9;">{{ $category->description }}</p>
            @endif
        </div>
    </div>

    <div class="container mb-5">
    <div class="row">
        <!-- Sol Panel - Filtreler (Hepsiburada Tarzı) -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="filter-sidebar">
                <!-- Filtre Başlık -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0" style="font-weight: 700; font-size: 0.95rem;">
                        <i class="bi bi-funnel me-2"></i>Filtreler
                    </h6>
                    <a href="{{ route('categories.show', $category->slug) }}" class="text-muted" style="font-size: 0.8rem; text-decoration: none;">
                        <i class="bi bi-x-circle me-1"></i>Temizle
                    </a>
                </div>

                <form method="GET" id="filterForm">
                    <!-- Hızlı Teslimat -->
                    <div class="filter-accordion">
                        <button class="filter-accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#fastDelivery">
                            <i class="bi bi-circle text-muted" style="font-size: 0.5rem;"></i>
                            <span>Hızlı Teslimat</span>
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </button>
                        <div class="collapse show" id="fastDelivery">
                            <div class="filter-accordion-content">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="in_stock" value="1" 
                                        id="inStock" {{ request('in_stock') ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label" for="inStock">
                                        Stokta Olanlar
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Marka -->
                    @if($brands && count($brands) > 0)
                    <div class="filter-accordion">
                        <button class="filter-accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#brandFilter">
                            <i class="bi bi-circle text-muted" style="font-size: 0.5rem;"></i>
                            <span>Marka</span>
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </button>
                        <div class="collapse show" id="brandFilter">
                            <div class="filter-accordion-content">
                                <input type="text" class="form-control form-control-sm mb-2" placeholder="🔍 Filtrele" id="brandSearch" style="font-size: 0.85rem;">
                                <div style="max-height: 200px; overflow-y: auto;">
                                    @foreach($brands->take(10) as $brand)
                                    <div class="form-check brand-item">
                                        <input class="form-check-input" type="radio" name="brand" value="{{ $brand->business_name }}" 
                                            id="brand{{ $loop->index }}" 
                                            {{ request('brand') == $brand->business_name ? 'checked' : '' }}
                                            onchange="this.form.submit()">
                                        <label class="form-check-label" for="brand{{ $loop->index }}">
                                            {{ $brand->business_name }} <span class="text-muted">({{ $brand->product_count }})</span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Fiyat -->
                    @if($priceRange && $priceRange->min_price !== null)
                    <div class="filter-accordion">
                        <button class="filter-accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#priceFilter">
                            <i class="bi bi-circle text-muted" style="font-size: 0.5rem;"></i>
                            <span>Fiyat</span>
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </button>
                        <div class="collapse show" id="priceFilter">
                            <div class="filter-accordion-content">
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <input type="number" class="form-control form-control-sm" 
                                            name="price_min" 
                                            placeholder="Min ₺" 
                                            value="{{ request('price_min') }}"
                                            style="font-size: 0.85rem;">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" class="form-control form-control-sm" 
                                            name="price_max" 
                                            placeholder="Max ₺" 
                                            value="{{ request('price_max') }}"
                                            style="font-size: 0.85rem;">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-sm w-100" style="background: var(--theme-primary); color: white; font-size: 0.85rem;">
                                    Uygula
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Ürün Özellikleri (Dinamik) -->
                    @if(isset($filterAttributes) && count($filterAttributes) > 0)
                        @foreach($filterAttributes as $attrName => $attrValues)
                        @php
                            // Attribute key için clean ID oluştur
                            $attrKey = 'attr_' . str_replace(' ', '_', strtolower($attrName));
                            $collapseId = 'filter_' . str_replace([' ', '.', ',', '/', '\\', '(', ')'], '_', strtolower($attrName));
                        @endphp
                        <div class="filter-accordion">
                            <button class="filter-accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}">
                                <i class="bi bi-circle text-muted" style="font-size: 0.5rem;"></i>
                                <span>{{ $attrName }}</span>
                                <i class="bi bi-chevron-down ms-auto"></i>
                            </button>
                            <div class="collapse" id="{{ $collapseId }}">
                                <div class="filter-accordion-content">
                                    <div style="max-height: 200px; overflow-y: auto;">
                                        @foreach($attrValues as $attrValue)
                                        <div class="form-check brand-item">
                                            <input class="form-check-input" type="radio" name="{{ $attrKey }}" 
                                                value="{{ $attrValue }}" 
                                                id="{{ $collapseId }}_{{ $loop->index }}" 
                                                {{ request($attrKey) == $attrValue ? 'checked' : '' }}
                                                onchange="this.form.submit()">
                                            <label class="form-check-label" for="{{ $collapseId }}_{{ $loop->index }}">
                                                {{ $attrValue }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif

                    <!-- Alt Kategoriler -->
                    @if($children && count($children) > 0)
                    <div class="filter-accordion">
                        <button class="filter-accordion-btn" type="button" data-bs-toggle="collapse" data-bs-target="#categories">
                            <i class="bi bi-circle text-muted" style="font-size: 0.5rem;"></i>
                            <span>Kategoriler</span>
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </button>
                        <div class="collapse show" id="categories">
                            <div class="filter-accordion-content">
                                @foreach($children->take(8) as $child)
                                <a href="{{ route('categories.show', $child->slug) }}" class="category-filter-link">
                                    {{ $child->name }} <span class="text-muted">({{ $child->product_count ?? 0 }})</span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Sağ Panel - Ürünler -->
        <div class="col-lg-9 col-md-8">
                <!-- Sıralama Çubuğu -->
                <div class="sort-bar">
                    <div class="result-count">
                    <strong>{{ $products->total() }}</strong> ürün bulundu
            </div>
                    <form method="GET" class="d-flex align-items-center gap-2">
                                @foreach(request()->except(['sort', 'order']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                
                        <label class="mb-0 me-2" style="font-size: 0.85rem; color: var(--text-secondary);">Sırala:</label>
                                <select name="sort" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>En Yeni</option>
                                    <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Fiyat</option>
                                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>İsim</option>
                                </select>
                                
                                <select name="order" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                                    <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Artan</option>
                                    <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Azalan</option>
                                </select>
                            </form>
            </div>

            <!-- Ürün Grid -->
            @if($products->count() > 0)
            <div class="row g-3">
                @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="modern-product-card">
                            @php
                                // Vendor slug oluştur - eğer business_name yoksa vendor ID kullan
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
                            <a href="{{ route('products.show', [$vendorSlug, $product->slug]) }}" class="text-decoration-none" style="display: block; color: inherit;">
                            <div class="product-image-wrapper">
                            @php
                                $imageUrl = null;
                                if ($product->main_image) {
                                    if (str_starts_with($product->main_image, 'http')) {
                                        $imageUrl = $product->main_image;
                                    } else {
                                        $imageUrl = asset('storage/' . $product->main_image);
                                    }
                                }
                            @endphp
                            
                            @if($imageUrl)
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $product->name }}"
                                     onerror="this.src='https://via.placeholder.com/300x300/f8f9fa/6c757d?text=No+Image'">
                                @else
                                <img src="https://via.placeholder.com/300x300/f8f9fa/6c757d?text=No+Image" alt="{{ $product->name }}">
                                @endif
                                
                                @if($product->stock_quantity > 0)
                                <span class="product-badge">Stokta</span>
                            @else
                                <span class="product-badge" style="background: #dc3545;">Tükendi</span>
                                @endif
                                
                                <div class="product-actions">
                                    <button class="action-btn" title="Favorilere Ekle" type="button" onclick="event.preventDefault(); event.stopPropagation();">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                    <button class="action-btn" title="Hızlı Görünüm" type="button" onclick="event.preventDefault(); event.stopPropagation();">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="product-info">
                                <h6 class="product-title">{{ $product->name }}</h6>
                                
                                <div class="product-price-section">
                                    @php
                                        $productCurrency = $product->currency ?? 'TRY';
                                        if ($productCurrency !== 'TRY') {
                                            $displayPrice = \App\Helpers\CurrencyHelper::convert($product->price, $productCurrency, 'TRY');
                                            $displayComparePrice = $product->compare_price ? \App\Helpers\CurrencyHelper::convert($product->compare_price, $productCurrency, 'TRY') : null;
                                        } else {
                                            $displayPrice = $product->price;
                                            $displayComparePrice = $product->compare_price;
                                        }
                                    @endphp
                                    @if($displayComparePrice && $displayComparePrice > $displayPrice)
                                    <span class="product-old-price">
                                        {{ number_format($displayComparePrice, 2, ',', '.') }} ₺
                                    </span>
                                    @endif
                                    <div class="product-price">
                                        {{ number_format($displayPrice, 2, ',', '.') }} ₺
                                    </div>
                                </div>
                            </div>
                            </a>

                                @if($product->stock_quantity > 0)
                                <button class="product-cart-btn add-to-cart" data-product-id="{{ $product->id }}" style="margin: 0 15px 15px 15px;">
                                    <i class="bi bi-cart-plus"></i> Sepete Ekle
                                </button>
                                @else
                                <button class="product-cart-btn" style="background: #6c757d; cursor: not-allowed; margin: 0 15px 15px 15px;" disabled>
                                    <i class="bi bi-x-circle"></i> Stokta Yok
                                </button>
                                @endif
                        </div>
                    </div>
                    @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
            @endif

            @else
                <div class="alert alert-info" style="border-radius: 12px; border-left: 4px solid var(--theme-primary);">
                <i class="bi bi-info-circle"></i> Bu kategoride ürün bulunamadı.
            </div>
            @endif
            </div>
        </div>
    </div>

    <!-- Marka Arama JavaScript -->
    <script>
        // Marka filtresi arama
        document.addEventListener('DOMContentLoaded', function() {
            const brandSearch = document.getElementById('brandSearch');
            if (brandSearch) {
                brandSearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const brandItems = document.querySelectorAll('.brand-item');
                    
                    brandItems.forEach(item => {
                        const brandName = item.querySelector('label').textContent.toLowerCase();
                        if (brandName.includes(searchTerm)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
        });

        // Add to cart functionality - Sadece bu sayfada tanımlı değilse ekle
        if (!window.cartEventListenerAdded) {
            window.cartEventListenerAdded = true;
            
            document.addEventListener('click', function(e) {
                if (e.target.matches('button.add-to-cart') || e.target.closest('button.add-to-cart')) {
                    e.preventDefault();
                    e.stopPropagation(); // Link tıklamasını ve diğer event listener'ları durdur
                    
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
