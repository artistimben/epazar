@extends('layouts.app')

@section('title', 'Tüm Ürünler')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sol Panel - Filtreler -->
        <div class="col-lg-3 col-md-4">
            <div class="card sticky-top" style="top: 80px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtreler</h5>
                </div>
                <div class="card-body">
                    <form method="GET" id="filterForm">
                        <!-- Arama -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Ara</label>
                            <input type="text" class="form-control" name="search" 
                                value="{{ request('search') }}" 
                                placeholder="Ürün ara...">
                        </div>

                        <!-- Kategoriler -->
                        @if($categories && count($categories) > 0)
                        <div class="mb-4">
                            <label class="form-label fw-bold">Kategoriler</label>
                            <select class="form-select form-select-sm" name="category" id="categorySelect">
                                <option value="">Tüm Kategoriler</option>
                                @foreach($categories as $category)
                                    @php
                                        $catProductCount = \DB::connection('products_db')->table('products')
                                            ->where('category_id', $category->id)
                                            ->where('is_active', 1)
                                            ->where('admin_approved', 1)
                                            ->where('admin_rejected', 0)
                                            ->count();
                                        
                                        // Alt kategorileri getir
                                        $subCategories = \DB::connection('products_db')->table('categories')
                                            ->where('parent_id', $category->id)
                                            ->where('is_active', 1)
                                            ->orderBy('name')
                                            ->get();
                                    @endphp
                                    
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ $catProductCount }})
                                    </option>
                                    
                                    @foreach($subCategories as $sub)
                                        @php
                                            $subProductCount = \DB::connection('products_db')->table('products')
                                                ->where('category_id', $sub->id)
                                                ->where('is_active', 1)
                                                ->where('admin_approved', 1)
                                                ->where('admin_rejected', 0)
                                                ->count();
                                        @endphp
                                        <option value="{{ $sub->id }}" {{ request('category') == $sub->id ? 'selected' : '' }}>
                                            &nbsp;&nbsp;└─ {{ $sub->name }} ({{ $subProductCount }})
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        <hr>
                        @endif

                        <!-- Fiyat Aralığı -->
                        @if($priceRange && $priceRange->min_price !== null)
                        <div class="mb-4">
                            <label class="form-label fw-bold">Fiyat Aralığı</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" class="form-control form-control-sm" 
                                        name="price_min" 
                                        placeholder="Min" 
                                        value="{{ request('price_min') }}"
                                        min="{{ floor($priceRange->min_price) }}"
                                        max="{{ ceil($priceRange->max_price) }}">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control form-control-sm" 
                                        name="price_max" 
                                        placeholder="Max" 
                                        value="{{ request('price_max') }}"
                                        min="{{ floor($priceRange->min_price) }}"
                                        max="{{ ceil($priceRange->max_price) }}">
                                </div>
                            </div>
                            <small class="text-muted">
                                {{ number_format($priceRange->min_price, 2) }} ₺ - 
                                {{ number_format($priceRange->max_price, 2) }} ₺
                            </small>
                        </div>
                        <hr>
                        @endif

                        <!-- Markalar -->
                        @if($brands && count($brands) > 0)
                        <div class="mb-4">
                            <label class="form-label fw-bold">Marka</label>
                            <select class="form-select form-select-sm" name="brand">
                                <option value="">Tüm Markalar</option>
                                @foreach($brands->take(20) as $brand)
                                <option value="{{ $brand->business_name }}" 
                                    {{ request('brand') == $brand->business_name ? 'selected' : '' }}>
                                    {{ $brand->business_name }} ({{ $brand->product_count }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <hr>
                        @endif

                        <!-- Stok Durumu -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="in_stock" value="1" 
                                    id="inStockCheck" {{ request('in_stock') ? 'checked' : '' }}>
                                <label class="form-check-label" for="inStockCheck">
                                    Sadece Stokta Olanlar
                                </label>
                            </div>
                        </div>
                        <hr>

                        <!-- Ürün Özellikleri -->
                        @if($filterAttributes && count($filterAttributes) > 0)
                        @foreach($filterAttributes as $attrName => $attrValues)
                            @if(count($attrValues) > 1 && count($attrValues) < 30)
                            <div class="mb-4">
                                <label class="form-label fw-bold">{{ $attrName }}</label>
                                <select class="form-select form-select-sm" name="attr_{{ str_replace(' ', '_', $attrName) }}">
                                    <option value="">Tümü</option>
                                    @foreach($attrValues as $value)
                                    <option value="{{ $value }}" 
                                        {{ request('attr_' . str_replace(' ', '_', $attrName)) == $value ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                        @endforeach
                        @endif

                        <!-- Butonlar -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-search"></i> Filtrele
                            </button>
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-x-circle"></i> Temizle
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sağ Panel - Ürünler -->
        <div class="col-lg-9 col-md-8">
            <!-- Başlık -->
            <div class="mb-4">
                <h1 class="h2"><i class="bi bi-grid-3x3-gap"></i> Tüm Ürünler</h1>
                <p class="text-muted">
                    <strong>{{ $products->total() }}</strong> ürün bulundu
                </p>
            </div>

            <!-- Sıralama -->
            <div class="card mb-3">
                <div class="card-body py-2">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Sayfa {{ $products->currentPage() }} / {{ $products->lastPage() }}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <form method="GET" class="d-flex justify-content-end align-items-center gap-2">
                                @foreach(request()->except(['sort', 'order']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                
                                <label class="mb-0 me-2"><small>Sırala:</small></label>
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
                    </div>
                </div>
            </div>

            <!-- Ürün Grid -->
            @if($products->count() > 0)
            <div class="row g-3">
                @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 product-card">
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
                        <a href="{{ route('products.show', [$vendorSlug, $product->slug]) }}" class="text-decoration-none text-dark">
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
                                 class="card-img-top" 
                                 alt="{{ $product->name }}"
                                 style="height: 200px; object-fit: contain;"
                                 onerror="this.src='{{ asset('images/no-image.jpg') }}'">
                            @else
                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                            @endif

                            <div class="card-body">
                                <h6 class="card-title" style="min-height: 40px;">
                                    {{ \Str::limit($product->name, 50) }}
                                </h6>
                                
                                <div class="mb-2">
                                    @php
                                        // Fiyatı TL'ye çevir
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
                                    <small class="text-muted text-decoration-line-through">
                                        {{ number_format($displayComparePrice, 2, ',', '.') }} ₺
                                    </small>
                                    <br>
                                    @endif
                                    <strong style="color: #ff6b35; font-size: 1.3rem; font-weight: 700;">
                                        {{ number_format($displayPrice, 2, ',', '.') }} ₺
                                    </strong>
                                </div>

                                @if($product->stock_quantity > 0)
                                <small class="text-success">
                                    <i class="bi bi-check-circle"></i> Stokta
                                </small>
                                @else
                                <small class="text-danger">
                                    <i class="bi bi-x-circle"></i> Stokta Yok
                                </small>
                                @endif
                            </div>
                        </a>
                        
                        <div class="card-footer bg-transparent">
                            @if($product->stock_quantity > 0)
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
                            <a href="{{ route('products.show', [$vendorSlug, $product->slug]) }}" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-cart-plus"></i> Sepete Ekle
                            </a>
                            @else
                            <button class="btn btn-secondary btn-sm w-100" disabled>
                                <i class="bi bi-x-circle"></i> Stokta Yok
                            </button>
                            @endif
                        </div>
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
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Aradığınız kriterlere uygun ürün bulunamadı.
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.product-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.sticky-top {
    position: sticky;
    z-index: 1020;
}
</style>
@endsection
