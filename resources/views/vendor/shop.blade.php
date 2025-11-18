@extends('layouts.app')

@section('title', ($vendor->business_name ?? 'Satıcı') . ' - Mağaza')

@section('description', ($vendor->business_name ?? 'Satıcı') . ' mağazasındaki tüm ürünleri görüntüleyin.')

@section('styles')
<style>
    .vendor-header {
        background: linear-gradient(135deg, var(--theme-primary) 0%, var(--theme-primary-dark) 100%);
        color: white;
        padding: 40px 0;
        margin-bottom: 30px;
    }
    
    .vendor-logo {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .vendor-info h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        color: white;
    }
    
    .vendor-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
    }
    
    .vendor-stat {
        text-align: center;
    }
    
    .vendor-stat-value {
        font-size: 1.8rem;
        font-weight: 700;
    }
    
    .vendor-stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }
</style>
@endsection

@section('content')
<div class="vendor-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center">
                @if(isset($vendor->logo) && $vendor->logo)
                    <img src="{{ str_starts_with($vendor->logo, 'http') ? $vendor->logo : asset($vendor->logo) }}" 
                         alt="{{ $vendor->business_name }}" 
                         class="vendor-logo">
                @else
                    <div class="vendor-logo bg-white d-flex align-items-center justify-content-center" style="color: var(--theme-primary); font-size: 3rem;">
                        <i class="bi bi-shop"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-9">
                <div class="vendor-info">
                    <h1>{{ $vendor->business_name ?? 'Satıcı Mağazası' }}</h1>
                    @if(isset($vendor->description) && $vendor->description)
                        <p style="margin: 15px 0 0 0; opacity: 0.9; font-size: 1.1rem;">{{ Str::limit($vendor->description, 200) }}</p>
                    @endif
                    <div class="vendor-stats">
                        <div class="vendor-stat">
                            <div class="vendor-stat-value">{{ $products->total() }}</div>
                            <div class="vendor-stat-label">Ürün</div>
                        </div>
                        <div class="vendor-stat">
                            <div class="vendor-stat-value">{{ number_format($vendor->rating ?? 0, 1) }}</div>
                            <div class="vendor-stat-label">Puan</div>
                        </div>
                        @if(isset($vendor->is_verified) && $vendor->is_verified)
                        <div class="vendor-stat">
                            <div class="vendor-stat-value"><i class="bi bi-check-circle-fill"></i></div>
                            <div class="vendor-stat-label">Resmi Satıcı</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">{{ $vendor->business_name ?? 'Satıcı' }} Ürünleri</h2>
            <p class="text-muted">{{ $products->total() }} ürün bulundu</p>
        </div>
    </div>
    
    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-md-3 col-sm-6">
                <div class="card product-card h-100" style="border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.2s, box-shadow 0.2s;" 
                     onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)'"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'">
                    @php
                        // Vendor slug oluştur - 'satici' kullanma, vendor ID kullan
                        if ($vendor->business_name) {
                            $vendorSlug = \Illuminate\Support\Str::slug($vendor->business_name);
                        } elseif ($vendor->id) {
                            $vendorSlug = 'vendor-' . $vendor->id;
                        } else {
                            $vendorSlug = 'vendor-unknown';
                        }
                    @endphp
                    <a href="{{ route('products.show', [$vendorSlug, $product->slug]) }}" style="text-decoration: none; color: inherit;">
                        <img src="{{ $product->main_image ? (str_starts_with($product->main_image, 'http') ? $product->main_image : asset($product->main_image)) : 'https://via.placeholder.com/300x200?text=Ürün+Resmi' }}" 
                             class="card-img-top" 
                             alt="{{ $product->name }}" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="card-title" style="font-size: 0.95rem; font-weight: 600; min-height: 48px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $product->name }}
                            </h6>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold text-danger" style="font-size: 1.2rem;">
                                    @php
                                        $currencySymbol = match($product->currency ?? 'TRY') {
                                            'USD' => '$',
                                            'EUR' => '€',
                                            default => '₺'
                                        };
                                    @endphp
                                    {{ number_format($product->price, 2, ',', '.') }} {{ $currencySymbol }}
                                </span>
                                @if(isset($product->category) && $product->category)
                                    <small class="text-muted">{{ Str::limit($product->category->name ?? '', 15) }}</small>
                                @endif
                            </div>
                            @if(isset($product->rating) && $product->rating > 0)
                            <div class="mt-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= round($product->rating) ? 'bi-star-fill' : 'bi-star' }} text-warning" style="font-size: 0.8rem;"></i>
                                @endfor
                                <small class="text-muted ms-1">({{ number_format($product->rating, 1) }})</small>
                            </div>
                            @endif
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-5">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
            <h4 class="mt-3 text-muted">Henüz ürün bulunmuyor</h4>
            <p class="text-muted">Bu satıcının henüz yayında olan ürünü bulunmuyor.</p>
        </div>
    @endif
</div>
@endsection

