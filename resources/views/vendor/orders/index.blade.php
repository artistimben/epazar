@extends('vendor.layout')

@section('title', 'Kargo Aşamasındaki Siparişler')

@section('content')
<style>
    .order-tabs {
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 16px;
    }
    .order-tabs .nav-link {
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 500;
        color: #666;
        border: none;
        border-bottom: 3px solid transparent;
        background: none;
        margin-right: 8px;
        transition: all 0.2s;
    }
    .order-tabs .nav-link:hover {
        color: var(--brand-primary, #f27a1a);
        border-bottom-color: rgba(242, 122, 26, 0.3);
    }
    .order-tabs .nav-link.active {
        color: var(--brand-primary, #f27a1a);
        border-bottom-color: var(--brand-primary, #f27a1a);
        font-weight: 600;
    }
    .order-tabs .nav-link .count {
        margin-left: 6px;
        font-weight: 400;
        color: #999;
    }
    .order-tabs .nav-link.active .count {
        color: var(--brand-primary, #f27a1a);
    }
    .info-box {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 16px;
    }
    .info-box-title {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    .info-box-value {
        font-size: 18px;
        font-weight: 600;
        color: var(--brand-primary, #f27a1a);
    }
    .filter-section-compact {
        background: #f8f9fa;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 16px;
    }
    .filter-section-compact .form-label {
        font-size: 12px;
        font-weight: 500;
        color: #666;
        margin-bottom: 4px;
    }
    .filter-section-compact .form-control,
    .filter-section-compact .form-select {
        font-size: 13px;
        padding: 6px 10px;
        height: 32px;
    }
    .filter-section-compact .btn-sm {
        font-size: 13px;
        padding: 6px 12px;
        height: 32px;
    }
    .table-compact {
        font-size: 13px;
    }
    .table-compact thead th {
        font-size: 12px;
        font-weight: 600;
        color: #666;
        padding: 10px 8px;
        background: #f8f9fa;
        border-bottom: 2px solid #e0e0e0;
    }
    .table-compact tbody td {
        padding: 10px 8px;
        vertical-align: middle;
    }
    .table-compact tbody td > div {
        display: flex;
        align-items: center;
    }
    .table-compact .product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
    }
    .order-info-row {
        background-color: #f0f4ff !important;
    }
    .order-item-row {
        background-color: #fafbfc !important;
    }
    .table-compact tbody td {
        position: relative;
    }
    .table-compact tbody td .dropdown {
        position: static !important;
    }
    .table-compact .dropdown-menu {
        position: fixed !important;
        z-index: 9999 !important;
        margin-top: 0.125rem;
    }
    .table-responsive {
        overflow: visible !important;
    }
    .table-compact {
        overflow: visible !important;
    }
    /* İşlemler butonu - daha spesifik kurallar */
    .table-compact .btn-outline-primary,
    .table-compact tbody td .btn-outline-primary {
        color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
        background-color: transparent !important;
    }
    .table-compact .btn-outline-primary:hover,
    .table-compact tbody td .btn-outline-primary:hover,
    .table-compact .btn-outline-primary:focus,
    .table-compact tbody td .btn-outline-primary:focus {
        color: #ffffff !important;
        background-color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
    }
    .table-compact .btn-outline-primary:active,
    .table-compact tbody td .btn-outline-primary:active {
        color: #ffffff !important;
        background-color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
    }
    .table-compact .btn-outline-primary.dropdown-toggle.show,
    .table-compact tbody td .btn-outline-primary.dropdown-toggle.show {
        color: #ffffff !important;
        background-color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
    }
    /* İşlemler butonu içindeki metin ve ikonlar */
    .table-compact .btn-outline-primary:hover,
    .table-compact tbody td .btn-outline-primary:hover,
    .table-compact .btn-outline-primary:hover *,
    .table-compact tbody td .btn-outline-primary:hover * {
        color: #ffffff !important;
    }
    /* İşlemler butonu - çok spesifik override */
    .table-compact tbody td .dropdown .btn-outline-primary {
        color: var(--brand-primary, #f27a1a) !important;
    }
    .table-compact tbody td .dropdown .btn-outline-primary:hover,
    .table-compact tbody td .dropdown .btn-outline-primary:focus,
    .table-compact tbody td .dropdown .btn-outline-primary:active,
    .table-compact tbody td .dropdown .btn-outline-primary.show {
        color: #ffffff !important;
        background-color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
    }
    .table-compact tbody td .dropdown .btn-outline-primary:hover *,
    .table-compact tbody td .dropdown .btn-outline-primary:focus *,
    .table-compact tbody td .dropdown .btn-outline-primary:active *,
    .table-compact tbody td .dropdown .btn-outline-primary.show * {
        color: #ffffff !important;
    }
    /* Excel ile İndir butonu hover durumu */
    .btn-primary:hover {
        background-color: #d66815 !important;
        border-color: #d66815 !important;
        color: #fff !important;
    }
    .btn-primary:focus {
        background-color: #d66815 !important;
        border-color: #d66815 !important;
        color: #fff !important;
        box-shadow: 0 0 0 0.25rem rgba(242, 122, 26, 0.25) !important;
    }
    .btn-primary:active {
        background-color: #c05e13 !important;
        border-color: #c05e13 !important;
        color: #fff !important;
    }
    /* Genel btn-outline-primary butonları için hover (tablo dışı) */
    .card-header .btn-outline-primary:hover,
    .card-header .btn-outline-primary:focus {
        color: #ffffff !important;
        background-color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
    }
    .card-header .btn-outline-primary:active {
        color: #ffffff !important;
        background-color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
    }
    .card-header .btn-outline-primary.dropdown-toggle.show {
        color: #ffffff !important;
        background-color: var(--brand-primary, #f27a1a) !important;
        border-color: var(--brand-primary, #f27a1a) !important;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0" style="font-size: 20px; font-weight: 600;">
        <i class="bi bi-truck me-2"></i>Kargo Aşamasındaki Siparişler
    </h2>
    <div class="d-flex gap-2 align-items-center">
        <a href="#" class="btn btn-link btn-sm text-decoration-none" style="font-size: 13px;">
            <i class="bi bi-mortarboard me-1"></i>Sipariş Nasıl Hazırlanır?
        </a>
        <a href="#" class="btn btn-link btn-sm text-decoration-none" style="font-size: 13px;">
            <i class="bi bi-question-circle me-1"></i>Yardım
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Tab Navigation -->
<ul class="nav order-tabs">
    <li class="nav-item">
        <a class="nav-link {{ !request('tab') || request('tab') == 'all' ? 'active' : '' }}" 
           href="{{ route('vendor.orders.index', ['tab' => 'all']) }}">
            Tüm Siparişler
            <span class="count">({{ $tabStats['all'] ?? 0 }} Paket)</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'new' ? 'active' : '' }}" 
           href="{{ route('vendor.orders.index', ['tab' => 'new']) }}">
            Yeni
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'processing' ? 'active' : '' }}" 
           href="{{ route('vendor.orders.index', ['tab' => 'processing']) }}">
            İşleme Alınanlar
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'in_transit' ? 'active' : '' }}" 
           href="{{ route('vendor.orders.index', ['tab' => 'in_transit']) }}">
            Taşıma Durumunda
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'delivered' ? 'active' : '' }}" 
           href="{{ route('vendor.orders.index', ['tab' => 'delivered']) }}">
            Teslim Edilen
            <span class="count">({{ $tabStats['delivered'] ?? 0 }} Paket)</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'reshipments' ? 'active' : '' }}" 
           href="{{ route('vendor.orders.index', ['tab' => 'reshipments']) }}">
            Yeniden Gönderimler
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('tab') == 'pending' ? 'active' : '' }}" 
           href="{{ route('vendor.orders.index', ['tab' => 'pending']) }}">
            <i class="bi bi-info-circle me-1"></i>Askıdaki Siparişler
        </a>
    </li>
</ul>


<!-- Filters -->
<div class="filter-section-compact">
    <form method="GET" action="{{ route('vendor.orders.index') }}" id="filterForm">
        @if(request('tab'))
            <input type="hidden" name="tab" value="{{ request('tab') }}">
        @endif
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label for="customer_name" class="form-label">Müşteri Adı</label>
                <input type="text" class="form-control" id="customer_name" name="customer_name" 
                       value="{{ request('customer_name') }}" placeholder="Müşteri adı">
            </div>
            <div class="col-md-2">
                <label for="search" class="form-label">Sipariş No</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Sipariş no">
            </div>
            <div class="col-md-2">
                <label for="package_no" class="form-label">
                    Paket No
                    <i class="bi bi-info-circle ms-1" style="font-size: 11px; color: #999;"></i>
                </label>
                <input type="text" class="form-control" id="package_no" name="package_no" 
                       value="{{ request('package_no') }}" placeholder="Paket no">
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label">
                    Sipariş Başlangıç Tarihi
                    <i class="bi bi-calendar ms-1" style="font-size: 11px; color: #999;"></i>
                </label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label">
                    Sipariş Bitiş Tarihi
                    <i class="bi bi-calendar ms-1" style="font-size: 11px; color: #999;"></i>
                </label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <label for="product_name" class="form-label">
                    Ürün Adı / Model Kodu
                    <i class="bi bi-info-circle ms-1" style="font-size: 11px; color: #999;"></i>
                </label>
                <input type="text" class="form-control" id="product_name" name="product_name" 
                       value="{{ request('product_name') }}" placeholder="Ürün adı">
            </div>
            <div class="col-md-2">
                <label for="barcode" class="form-label">Barkod</label>
                <input type="text" class="form-control" id="barcode" name="barcode" 
                       value="{{ request('barcode') }}" placeholder="Barkod">
            </div>
            <div class="col-md-2">
                <label for="tracking_code" class="form-label">Kargo Kodu</label>
                <input type="text" class="form-control" id="tracking_code" name="tracking_code" 
                       value="{{ request('tracking_code') }}" placeholder="Kargo kodu">
            </div>
            <div class="col-md-8">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search me-1"></i>Filtrele
                    </button>
                    <a href="{{ route('vendor.orders.index', request('tab') ? ['tab' => request('tab')] : []) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-circle me-1"></i>Temizle
                    </a>
                </div>
                </div>
            </div>
        </form>
</div>

<!-- Orders List -->
<div class="card">
    <div class="card-header bg-white border-bottom" style="padding: 12px 16px;">
                <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0" style="font-size: 14px; font-weight: 600;">
                    {{ request('tab') == 'new' ? 'Yeni Siparişler' : (request('tab') == 'processing' ? 'İşleme Alınanlar' : (request('tab') == 'in_transit' ? 'Taşıma Durumunda' : (request('tab') == 'delivered' ? 'Teslim Edilen' : (request('tab') == 'reshipments' ? 'Yeniden Gönderimler' : (request('tab') == 'pending' ? 'Askıdaki Siparişler' : 'Tüm Siparişler'))))) }}
                </h6>
                <small class="text-muted" style="font-size: 12px;">
                    Filtreleme Sonuçları: Toplam {{ $orders->total() }} sipariş bilgisi
                    @if($orders->count() > 0)
                        <span class="ms-2">Son Güncelleme: {{ now()->format('d F Y H:i') }}</span>
                    @endif
                </small>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 12px;">
                        <i class="bi bi-list-ul me-1"></i>Toplu İşlemler
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-check-circle me-2"></i>Toplu Onayla</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-truck me-2"></i>Toplu Kargoya Ver</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-printer me-2"></i>Toplu Yazdır</a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 12px;">
                        <i class="bi bi-globe me-1"></i>Ülke
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Türkiye</a></li>
                        <li><a class="dropdown-item" href="#">Tümü</a></li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 12px;">
                        <i class="bi bi-calendar me-1"></i>Sipariş Tarihi (Yeniden Eskiye)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Yeniden Eskiye</a></li>
                        <li><a class="dropdown-item" href="#">Eskiden Yeniye</a></li>
                    </ul>
                </div>
                <button class="btn btn-primary btn-sm" style="font-size: 12px; background-color: var(--brand-primary, #f27a1a); border-color: var(--brand-primary, #f27a1a); color: #fff;">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel ile İndir
                </button>
            </div>
                </div>
            </div>
            <div class="card-body p-0">
        @if($orders->count() > 0)
            <div class="table-responsive" style="overflow: visible;">
                <table class="table table-hover mb-0 table-compact" style="overflow: visible;">
                    <thead>
                        <tr>
                            <th width="40" style="padding: 8px;">
                                <input type="checkbox" class="form-check-input" id="selectAll" 
                                       style="cursor: pointer; width: 16px; height: 16px;" title="Tümünü Seç">
                            </th>
                            <th width="200">
                                Sipariş Bilgileri
                                <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
                            </th>
                            <th width="150">Alıcı</th>
                            <th>Bilgiler</th>
                            <th width="100">Birim Fiyat</th>
                            <th width="180">Kargo
                                <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
                            </th>
                            <th width="150">Fatura
                                <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
                            </th>
                            <th width="150">Durum
                                <i class="bi bi-chevron-down ms-1" style="font-size: 10px;"></i>
                                <i class="bi bi-gear ms-1" style="font-size: 12px;"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $allItems = collect();
                            foreach($orders as $orderGroup) {
                                foreach($orderGroup['items'] as $item) {
                                    $allItems->push([
                                        'order_id' => $orderGroup['order_id'],
                                        'order_number' => $orderGroup['order_number'],
                                        'order_date' => $orderGroup['created_at'],
                                        'customer_name' => $orderGroup['customer_name'] ?? 'Bilinmiyor',
                                        'customer_email' => $orderGroup['customer_email'] ?? null,
                                        'item' => $item,
                                    ]);
                                }
                            }
                        @endphp
                        @foreach($allItems as $orderItem)
                            @php
                                $item = $orderItem['item'];
                                $orderNumber = $orderItem['order_number'];
                                $orderDate = \Carbon\Carbon::parse($orderItem['order_date'])->format('d.m.Y H:i');
                                $shippingStatus = $item->shipping_status ?? 'preparing';
                                $itemStatus = $item->status ?? 'pending';
                                $trackingNumber = $item->tracking_number ?? null;
                                $deliveredDate = ($shippingStatus == 'delivered' && isset($item->updated_at)) ? \Carbon\Carbon::parse($item->updated_at)->format('d F Y H:i') : null;
                                
                                // Get product image
                                $productImage = null;
                                if (isset($item->product_image) && $item->product_image) {
                                    $productImage = $item->product_image;
                                } else {
                                    // Try to get from products table
                                    try {
                                        $product = \Illuminate\Support\Facades\DB::connection('products_db')->table('products')
                                            ->where('id', $item->product_id ?? null)
                                            ->first();
                                        if ($product && isset($product->main_image)) {
                                            $productImage = $product->main_image;
                                        }
                                    } catch (\Exception $e) {
                                        // Ignore errors
                                    }
                                }
                            @endphp
                            <tr>
                                <td style="padding: 8px;">
                                    <input type="checkbox" class="form-check-input order-checkbox" 
                                           value="{{ $item->order_item_id }}" 
                                           style="cursor: pointer; width: 16px; height: 16px;">
                                </td>
                                <td>
                                    <div style="font-size: 13px;">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <i class="bi bi-check-circle-fill text-success" style="font-size: 16px;"></i>
                                            <strong>#{{ $orderNumber }}</strong>
                                        </div>
                                        <div style="font-size: 12px; color: #666; margin-bottom: 2px;">
                                            Sipariş Tarihi: {{ $orderDate }}
                                        </div>
                                        @if($trackingNumber)
                                            <div style="font-size: 12px; color: #666; margin-bottom: 2px;">
                                                Paket No: {{ $trackingNumber }}
                                            </div>
                                        @endif
                                        @if($deliveredDate)
                                            <div style="font-size: 12px; color: #28a745; font-weight: 500;">
                                                Teslim Edildi: {{ $deliveredDate }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 13px;">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <i class="bi bi-star-fill text-warning" style="font-size: 14px;"></i>
                                            <strong>{{ $orderItem['customer_name'] }}</strong>
                                        </div>
                                        <div style="font-size: 12px; color: #666;">
                                            1. sipariş
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($productImage)
                                            <img src="{{ $productImage }}" alt="{{ $item->product_name }}" 
                                                 class="product-image">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center product-image">
                                                <i class="bi bi-image text-white" style="font-size: 20px;"></i>
                                            </div>
                                        @endif
                                        <div style="font-size: 13px; line-height: 1.4; flex: 1;">
                                            <div class="d-flex align-items-center gap-2" style="margin-bottom: 2px;">
                                                <div style="font-weight: 500;">
                                                    {{ $item->quantity ?? 1 }} Adet {{ Str::limit($item->product_name ?? 'Ürün Bulunamadı', 50) }}
                                                </div>
                                                @php
                                                    // Durum badge'i için mantık
                                                    $statusBadgeText = '';
                                                    $statusBadgeClass = '';
                                                    
                                                    if ($itemStatus == 'pending' && $shippingStatus == 'preparing') {
                                                        // Yeni sipariş
                                                        $statusBadgeText = 'Yeni Sipariş';
                                                        $statusBadgeClass = 'bg-primary';
                                                    } elseif ($itemStatus == 'processing' && !in_array($shippingStatus, ['shipped', 'in_transit', 'out_for_delivery', 'delivered'])) {
                                                        // İşleme alındı
                                                        $statusBadgeText = 'İşleme Alındı';
                                                        $statusBadgeClass = 'bg-info';
                                                    } elseif (in_array($shippingStatus, ['shipped', 'in_transit', 'out_for_delivery'])) {
                                                        // Taşıma durumunda
                                                        $statusBadgeText = 'Taşıma Durumunda';
                                                        $statusBadgeClass = 'bg-warning';
                                                    } elseif ($itemStatus == 'pending' && $shippingStatus != 'preparing') {
                                                        // Askıya alındı
                                                        $statusBadgeText = 'Askıya Alındı';
                                                        $statusBadgeClass = 'bg-secondary';
                                                    } elseif ($shippingStatus == 'delivered') {
                                                        // Teslim edildi
                                                        $statusBadgeText = 'Teslim Edildi';
                                                        $statusBadgeClass = 'bg-success';
                                                    } elseif ($shippingStatus == 'cancelled' || $itemStatus == 'cancelled') {
                                                        // İptal edildi
                                                        $statusBadgeText = 'İptal Edildi';
                                                        $statusBadgeClass = 'bg-danger';
                                                    } else {
                                                        // Varsayılan
                                                        $statusBadgeText = 'Beklemede';
                                                        $statusBadgeClass = 'bg-secondary';
                                                    }
                                                @endphp
                                                @if($statusBadgeText)
                                                    <span class="badge {{ $statusBadgeClass }} text-white" style="font-size: 11px; padding: 4px 10px; font-weight: 500; border-radius: 4px; white-space: nowrap;">
                                                        {{ $statusBadgeText }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 13px; font-weight: 600;">
                                        ₺{{ number_format($item->item_price ?? 0, 2, ',', '.') }}
                                    </div>
                                </td>
                                <td>
                                    @if($trackingNumber)
                                        <div style="font-size: 12px; margin-bottom: 4px;">
                                            <div style="font-weight: 500; margin-bottom: 2px;">Yurtiçi Kargo</div>
                                            <div style="color: #666;">{{ $trackingNumber }}</div>
                                            <div style="color: #666; font-size: 11px; margin-top: 2px;">
                                                Pazaryeri anlaşmalı kargo
                                            </div>
                                            <div style="color: #666; font-size: 11px; margin-top: 2px;">
                                                Desi: 1
                                                <i class="bi bi-info-circle ms-1" style="font-size: 10px;"></i>
                                            </div>
                                        </div>
                                    @else
                                        <div style="font-size: 12px; color: #999;">
                                            Kargo bilgisi yok
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-size: 13px;">
                                        <div style="margin-bottom: 4px;">
                                            Satış Tutarı: <strong>₺{{ number_format($item->total_price ?? ($item->item_price * ($item->quantity ?? 1)), 2, ',', '.') }}</strong>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-check-circle-fill text-success" style="font-size: 14px;"></i>
                                            <span style="font-size: 12px; color: #28a745;">Faturayı Gör</span>
                                        </div>
                                        <div class="dropdown mt-1">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 11px; padding: 2px 8px;">
                                                Fatura İşlemleri
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-2"></i>Faturayı Görüntüle</a></li>
                                                <li><a class="dropdown-item" href="#"><i class="bi bi-download me-2"></i>Faturayı İndir</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                                <td style="vertical-align: middle; position: relative;">
                                    <div class="d-flex align-items-center gap-2" style="flex-wrap: nowrap;">
                                        <button class="btn btn-sm btn-warning" style="font-size: 12px; padding: 4px 8px; white-space: nowrap;">
                                            Kargo Takip
                                        </button>
                                        <div class="dropdown" id="actionsDropdown{{ $item->order_item_id }}">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 12px; padding: 4px 8px; white-space: nowrap; color: var(--brand-primary, #f27a1a) !important; border-color: var(--brand-primary, #f27a1a) !important; background-color: transparent !important;" onmouseover="this.style.color='#ffffff'!important; this.style.backgroundColor='var(--brand-primary, #f27a1a)'!important; this.style.borderColor='var(--brand-primary, #f27a1a)'!important;" onmouseout="this.style.color='var(--brand-primary, #f27a1a)'!important; this.style.backgroundColor='transparent'!important; this.style.borderColor='var(--brand-primary, #f27a1a)'!important;">
                                                İşlemler
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" style="z-index: 9999;" id="dropdownMenu{{ $item->order_item_id }}">
                                                <li>
                                                    <a class="dropdown-item" href="#" onclick="handleDropdownAction(event, {{ $item->order_item_id }}, 'shipping');">
                                                        <i class="bi bi-truck me-2"></i>Kargo Detayları
                                                    </a>
                                                </li>
                                                @if($itemStatus == 'pending')
                                                    <li>
                                                        <a class="dropdown-item" href="#" onclick="handleDropdownAction(event, {{ $item->order_item_id }}, 'approve');">
                                                            <i class="bi bi-check me-2"></i>Onayla
                                                        </a>
                                                    </li>
                                                @endif
                                                @if($itemStatus == 'processing')
                                                    <li>
                                                        <a class="dropdown-item" href="#" onclick="handleDropdownAction(event, {{ $item->order_item_id }}, 'ship');">
                                                            <i class="bi bi-truck me-2"></i>Kargoya Ver
                                                        </a>
                                                    </li>
                                                @endif
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="#" onclick="handleDropdownAction(event, {{ $item->order_item_id }}, 'print');">
                                                        <i class="bi bi-printer me-2"></i>Yazdır
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Kargo Yönetim Satırı (Başlangıçta gizli) -->
                            <tr class="shipping-details-row" data-item-id="{{ $item->order_item_id }}" style="display: none;">
                                <td colspan="8" class="bg-light p-3" style="background-color: #f8f9fa !important;">
                                    <div class="row g-2" style="font-size: 0.85rem;">
                                        <div class="col-md-12 mb-2">
                                            <h6 class="mb-2" style="font-size: 0.9rem;"><i class="bi bi-truck me-2"></i>Kargo Yönetimi</h6>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="inline_shipping_status_{{ $item->order_item_id }}" class="form-label" style="font-size: 0.8rem;">Kargo Durumu</label>
                                            <select class="form-select form-select-sm" id="inline_shipping_status_{{ $item->order_item_id }}" onchange="updateShippingStatus({{ $item->order_item_id }})" style="font-size: 0.8rem;">
                                                <option value="preparing" {{ ($item->shipping_status ?? 'preparing') == 'preparing' ? 'selected' : '' }}>Hazırlanıyor</option>
                                                <option value="ready" {{ ($item->shipping_status ?? '') == 'ready' ? 'selected' : '' }}>Alındı</option>
                                                <option value="shipped" {{ ($item->shipping_status ?? '') == 'shipped' ? 'selected' : '' }}>Kargoda</option>
                                                <option value="in_transit" {{ ($item->shipping_status ?? '') == 'in_transit' ? 'selected' : '' }}>Yolda</option>
                                                <option value="out_for_delivery" {{ ($item->shipping_status ?? '') == 'out_for_delivery' ? 'selected' : '' }}>Dağıtımda</option>
                                                <option value="delivered" {{ ($item->shipping_status ?? '') == 'delivered' ? 'selected' : '' }}>Teslim</option>
                                                <option value="returned" {{ ($item->shipping_status ?? '') == 'returned' ? 'selected' : '' }}>İade</option>
                                                <option value="cancelled" {{ ($item->shipping_status ?? '') == 'cancelled' ? 'selected' : '' }}>İptal</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="inline_tracking_number_{{ $item->order_item_id }}" class="form-label" style="font-size: 0.8rem;">Takip Numarası</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control" id="inline_tracking_number_{{ $item->order_item_id }}" 
                                                       value="{{ $item->tracking_number ?? '' }}" 
                                                       placeholder="Takip no" 
                                                       onchange="updateShippingInfoDisplay({{ $item->order_item_id }})"
                                                       style="font-size: 0.8rem;">
                                                <button class="btn btn-outline-primary" type="button" onclick="updateTrackingNumber({{ $item->order_item_id }}, true)" style="font-size: 0.8rem;">
                                                    <i class="bi bi-save"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label" style="font-size: 0.8rem;">Hızlı İşlemler</label>
                                            <div class="d-flex gap-1">
                                                @if($item->status == 'pending')
                                                    <button type="button" class="btn btn-sm btn-success" 
                                                            onclick="updateOrderItemStatus({{ $item->order_item_id }}, 'processing')" style="font-size: 0.75rem;">
                                                        <i class="bi bi-check me-1"></i>Onayla
                                                    </button>
                                                @endif
                                                @if($item->status == 'processing')
                                                    <button type="button" class="btn btn-sm btn-info" 
                                                            onclick="updateOrderItemStatus({{ $item->order_item_id }}, 'shipped')" style="font-size: 0.75rem;">
                                                        <i class="bi bi-truck me-1"></i>Kargoya Ver
                                                    </button>
                                                @endif
                                                @if($item->status == 'shipped' || in_array($item->shipping_status ?? '', ['shipped', 'in_transit', 'out_for_delivery']))
                                                    <button type="button" class="btn btn-sm btn-success" 
                                                            onclick="markAsDelivered({{ $item->order_item_id }}, event)" style="font-size: 0.75rem;">
                                                        <i class="bi bi-check-circle me-1"></i>Teslim
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-secondary" 
                                                        onclick="hideShippingDetails({{ $item->order_item_id }})" style="font-size: 0.75rem;">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <!-- Kargo Bilgisi Gösterim Alanı -->
                                        <div class="col-md-12 mt-2" id="shipping_info_display_{{ $item->order_item_id }}" style="display: none;">
                                            <div class="alert alert-info mb-0 py-2" style="font-size: 0.8rem;">
                                                <i class="bi bi-truck me-2"></i>
                                                <strong>Kargo Firması:</strong> <span id="carrier_name_{{ $item->order_item_id }}">Yurtiçi Kargo</span>
                                                @if($item->tracking_number)
                                                    <br>
                                                    <i class="bi bi-upc-scan me-2"></i>
                                                    <strong>Takip Numarası:</strong> <span id="tracking_display_{{ $item->order_item_id }}">{{ $item->tracking_number }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="card-footer bg-white" style="padding: 12px 16px; border-top: 1px solid #e0e0e0;">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="font-size: 13px; color: #666;">
                        Toplam {{ $orders->total() }} sipariş gösteriliyor
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span style="font-size: 13px; color: #666; margin-right: 8px;">Her Sayfada:</span>
                        <select class="form-select form-select-sm" style="width: auto; font-size: 13px; padding: 4px 8px; height: 28px;" onchange="window.location.href = this.value">
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 20]) }}" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20 Ürün(ler)</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Ürün(ler)</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 100]) }}" {{ request('per_page') == 100 ? 'selected' : '' }}>100 Ürün(ler)</option>
                        </select>
                        <div style="font-size: 13px; color: #666; margin: 0 12px;">
                            Sayfaya Git: 
                            <input type="number" class="form-control form-control-sm d-inline-block" 
                                   style="width: 60px; font-size: 13px; padding: 4px; height: 28px; margin-left: 4px;" 
                                   min="1" max="{{ $orders->lastPage() }}" 
                                   value="{{ $orders->currentPage() }}"
                                   onchange="if(this.value >= 1 && this.value <= {{ $orders->lastPage() }}) { const params = new URLSearchParams(window.location.search); params.set('page', this.value); window.location.href = '{{ request()->url() }}?' + params.toString(); }">
                        </div>
                        <div>
                            {{ $orders->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Henüz sipariş bulunmuyor</h4>
                <p class="text-muted">Müşterileriniz ürünlerinizi satın aldığında siparişler burada görünecek.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function positionDropdown(button, itemId) {
    setTimeout(function() {
        const dropdown = document.getElementById('dropdownMenu' + itemId);
        if (dropdown && dropdown.classList.contains('show')) {
            const rect = button.getBoundingClientRect();
            dropdown.style.position = 'fixed';
            dropdown.style.top = (rect.bottom + window.scrollY) + 'px';
            dropdown.style.left = (rect.right + window.scrollX - dropdown.offsetWidth) + 'px';
            dropdown.style.zIndex = '9999';
        }
    }, 10);
}

// Dropdown açıldığında pozisyonu güncelle
document.addEventListener('shown.bs.dropdown', function(event) {
    const dropdown = event.target.closest('.dropdown');
    if (dropdown) {
        const button = dropdown.querySelector('[data-bs-toggle="dropdown"]');
        const menu = dropdown.querySelector('.dropdown-menu');
        if (button && menu) {
            const rect = button.getBoundingClientRect();
            menu.style.position = 'fixed';
            menu.style.top = (rect.bottom + window.scrollY + 2) + 'px';
            menu.style.left = (rect.right + window.scrollX - menu.offsetWidth) + 'px';
            menu.style.zIndex = '9999';
        }
    }
});

// Dropdown item action handler
function handleDropdownAction(event, itemId, action) {
    event.preventDefault();
    event.stopPropagation();
    
    // Dropdown'ı kapat
    const dropdown = event.target.closest('.dropdown');
    if (dropdown) {
        const button = dropdown.querySelector('[data-bs-toggle="dropdown"]');
        if (button) {
            const bsDropdown = bootstrap.Dropdown.getInstance(button);
            if (bsDropdown) {
                bsDropdown.hide();
            }
        }
    }
    
    // Action'ı çalıştır
    switch(action) {
        case 'shipping':
            showShippingDetails(itemId);
            break;
        case 'approve':
            updateOrderItemStatus(itemId, 'processing');
            break;
        case 'ship':
            updateOrderItemStatus(itemId, 'shipped');
            break;
        case 'print':
            // Yazdır işlemi
            window.print();
            break;
    }
}

// Dropdown açıldığında pozisyonu güncelle
document.addEventListener('shown.bs.dropdown', function(event) {
    const button = event.target;
    const dropdown = button.closest('.dropdown');
    const menu = dropdown ? dropdown.querySelector('.dropdown-menu') : null;
    if (menu && menu.classList.contains('show')) {
        const rect = button.getBoundingClientRect();
        menu.style.position = 'fixed';
        menu.style.top = (rect.bottom + window.scrollY + 2) + 'px';
        menu.style.left = (rect.right + window.scrollX - menu.offsetWidth) + 'px';
        menu.style.zIndex = '9999';
    }
});

function toggleOrderItems(orderId) {
    const rows = document.querySelectorAll(`tr.order-item-row[data-order-id="${orderId}"]`);
    const chevron = document.getElementById(`chevron-order-${orderId}`);
    
    if (rows.length === 0) return;
    
    const isVisible = rows[0].style.display !== 'none';
    
    rows.forEach(row => {
        row.style.display = isVisible ? 'none' : 'table-row';
    });
    
    if (chevron) {
        if (isVisible) {
            chevron.classList.remove('bi-chevron-up');
            chevron.classList.add('bi-chevron-down');
        } else {
            chevron.classList.remove('bi-chevron-down');
            chevron.classList.add('bi-chevron-up');
        }
    }
}

function showShippingDetails(orderItemId) {
    const row = document.querySelector(`tr.shipping-details-row[data-item-id="${orderItemId}"]`);
    if (row) {
        row.style.display = 'table-row';
        // İlgili ürün satırını da göster
        const itemRow = row.previousElementSibling;
        if (itemRow && itemRow.classList.contains('order-item-row')) {
            itemRow.style.display = 'table-row';
        }
        // Kargo bilgisi gösterimini güncelle
        setTimeout(() => {
            updateShippingInfoDisplay(orderItemId);
        }, 100);
    }
}

function hideShippingDetails(orderItemId) {
    const row = document.querySelector(`tr.shipping-details-row[data-item-id="${orderItemId}"]`);
    if (row) {
        row.style.display = 'none';
    }
}

function updateOrderItemStatus(orderItemId, status) {
    const statusMessages = {
        'pending': 'Beklemede',
        'processing': 'İşleniyor',
        'shipped': 'Kargoya verildi',
        'delivered': 'Teslim edildi',
        'cancelled': 'İptal edildi'
    };
    
    const statusMessage = statusMessages[status] || status;
    
    if (confirm(`Sipariş kalemi durumunu "${statusMessage}" olarak güncellemek istediğinizden emin misiniz?`)) {
        fetch(`/satici/orders/items/${orderItemId}/status`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
                alertDiv.style.zIndex = '9999';
                alertDiv.innerHTML = `
                    <i class="bi bi-check-circle me-2"></i>${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alertDiv);
                
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu: ' + error.message);
        });
    }
}

function updateShippingStatus(orderItemId) {
    // Sadece görsel güncelleme yap, veritabanına kaydetme
    // Kargo bilgisi gösterimini güncelle
    updateShippingInfoDisplay(orderItemId);
}

// Kargo bilgisi gösterimini güncelle
function updateShippingInfoDisplay(orderItemId) {
    const shippingStatusSelect = document.getElementById(`inline_shipping_status_${orderItemId}`);
    const trackingInput = document.getElementById(`inline_tracking_number_${orderItemId}`);
    const infoDisplay = document.getElementById(`shipping_info_display_${orderItemId}`);
    const trackingDisplay = document.getElementById(`tracking_display_${orderItemId}`);
    
    if (!shippingStatusSelect || !infoDisplay) return;
    
    const shippingStatus = shippingStatusSelect.value;
    const trackingNumber = trackingInput ? trackingInput.value.trim() : '';
    
    // Kargo durumu "Kargoda", "Yolda", "Dağıtımda" veya "Teslim" ise bilgiyi göster
    if (['shipped', 'in_transit', 'out_for_delivery', 'delivered'].includes(shippingStatus) && trackingNumber) {
        infoDisplay.style.display = 'block';
        if (trackingDisplay) {
            trackingDisplay.textContent = trackingNumber;
        }
    } else if (['shipped', 'in_transit', 'out_for_delivery', 'delivered'].includes(shippingStatus)) {
        // Kargo durumu seçilmiş ama takip numarası yoksa sadece kargo firmasını göster
        infoDisplay.style.display = 'block';
        if (trackingDisplay) {
            trackingDisplay.textContent = 'Takip numarası girilmedi';
            trackingDisplay.style.color = '#dc3545';
        }
    } else {
        infoDisplay.style.display = 'none';
    }
}

function updateTrackingNumber(orderItemId, isInline = false) {
    const trackingInput = document.getElementById(`inline_tracking_number_${orderItemId}`);
    const shippingStatusSelect = document.getElementById(`inline_shipping_status_${orderItemId}`);
    
    if (!trackingInput) return;
    
    const trackingNumber = trackingInput.value.trim();
    
    if (!trackingNumber) {
        alert('Lütfen takip numarası girin.');
        return;
    }
    
    // Butonu devre dışı bırak
    const saveButton = trackingInput.nextElementSibling;
    if (saveButton) {
        saveButton.disabled = true;
        saveButton.innerHTML = '<i class="bi bi-hourglass-split"></i>';
    }
    
    // Kargo durumunu da al
    const shippingStatus = shippingStatusSelect ? shippingStatusSelect.value : null;
    
    // Hem takip numarası hem de kargo durumunu kaydet
    const updateData = {
        tracking_number: trackingNumber
    };
    
    if (shippingStatus) {
        updateData.shipping_status = shippingStatus;
    }
    
    fetch(`/satici/orders/items/${orderItemId}/status`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(updateData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Input alanındaki değeri koru
            trackingInput.value = trackingNumber;
            
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
            alertDiv.style.zIndex = '9999';
            alertDiv.innerHTML = `
                <i class="bi bi-check-circle me-2"></i>Takip numarası güncellendi.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Tablo içindeki takip numarasını da güncelle
            updateTrackingNumberInTable(orderItemId, trackingNumber);
            
            // Kargo bilgisi gösterimini güncelle
            updateShippingInfoDisplay(orderItemId);
            
            setTimeout(() => {
                alertDiv.remove();
                if (isInline) {
                    // Query parametrelerini koruyarak sayfayı yenile
                    const currentUrl = new URL(window.location.href);
                    window.location.href = currentUrl.toString();
                }
            }, 1500);
        } else {
            alert('Hata: ' + (data.message || 'Takip numarası güncellenemedi'));
        }
        
        // Butonu tekrar aktif et
        if (saveButton) {
            saveButton.disabled = false;
            saveButton.innerHTML = '<i class="bi bi-save"></i>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu: ' + error.message);
        
        // Butonu tekrar aktif et
        if (saveButton) {
            saveButton.disabled = false;
            saveButton.innerHTML = '<i class="bi bi-save"></i>';
        }
    });
}

// Teslim olarak işaretle
function markAsDelivered(orderItemId, event) {
    const trackingInput = document.getElementById(`inline_tracking_number_${orderItemId}`);
    const shippingStatusSelect = document.getElementById(`inline_shipping_status_${orderItemId}`);
    
    const trackingNumber = trackingInput ? trackingInput.value.trim() : '';
    const shippingStatus = shippingStatusSelect ? shippingStatusSelect.value : 'delivered';
    
    // Takip numarası zorunlu değil ama varsa kaydedilecek
    const updateData = {
        status: 'delivered',
        shipping_status: 'delivered'
    };
    
    // Takip numarası varsa mutlaka kaydet
    if (trackingNumber) {
        updateData.tracking_number = trackingNumber;
    }
    
    // Butonu devre dışı bırak
    const teslimButton = event ? event.target : null;
    if (teslimButton) {
        teslimButton.disabled = true;
        teslimButton.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Kaydediliyor...';
    }
    
    fetch(`/satici/orders/items/${orderItemId}/status`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(updateData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
            alertDiv.style.zIndex = '9999';
            const message = trackingNumber 
                ? `Sipariş teslim olarak işaretlendi. Takip numarası: ${trackingNumber}`
                : 'Sipariş teslim olarak işaretlendi.';
            alertDiv.innerHTML = `
                <i class="bi bi-check-circle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Tablo içindeki takip numarasını da güncelle
            if (trackingNumber) {
                updateTrackingNumberInTable(orderItemId, trackingNumber);
            }
            
            setTimeout(() => {
                alertDiv.remove();
                location.reload();
            }, 1500);
        } else {
            alert('Hata: ' + (data.message || 'Sipariş teslim olarak işaretlenemedi'));
            if (teslimButton) {
                teslimButton.disabled = false;
                teslimButton.innerHTML = '<i class="bi bi-check-circle me-1"></i>Teslim';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu: ' + error.message);
        if (teslimButton) {
            teslimButton.disabled = false;
            teslimButton.innerHTML = '<i class="bi bi-check-circle me-1"></i>Teslim';
        }
    });
}

// Tablo içindeki takip numarasını güncelle
function updateTrackingNumberInTable(orderItemId, trackingNumber) {
    // Kargo sütunundaki takip numarasını güncelle
    const orderRow = document.querySelector(`tr[data-item-id="${orderItemId}"]`) || 
                     document.querySelector(`tr:has([data-item-id="${orderItemId}"])`);
    
    if (orderRow) {
        const kargoCell = orderRow.querySelector('td:nth-child(6)'); // Kargo sütunu
        if (kargoCell && trackingNumber) {
            kargoCell.innerHTML = `
                <div style="font-size: 12px; margin-bottom: 4px;">
                    <div style="font-weight: 500; margin-bottom: 2px;">Yurtiçi Kargo</div>
                    <div style="color: #666;">${trackingNumber}</div>
                    <div style="color: #666; font-size: 11px; margin-top: 2px;">
                        Pazaryeri anlaşmalı kargo
                    </div>
                    <div style="color: #666; font-size: 11px; margin-top: 2px;">
                        Desi: 1
                        <i class="bi bi-info-circle ms-1" style="font-size: 10px;"></i>
                    </div>
                </div>
            `;
        }
    }
}
</script>
@endsection

