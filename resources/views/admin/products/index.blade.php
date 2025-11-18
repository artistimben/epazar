@extends('layouts.admin')

@section('title', 'Ürün Yönetimi')
@section('page-title', 'Ürünler')
@section('page-description', 'Tüm ürünleri görüntüleyin ve yönetin')

@section('content')
<style>
    .product-tabs {
        border-bottom: 2px solid #e0e0e0;
        margin-bottom: 16px;
    }
    .product-tabs .nav-link {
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
    .product-tabs .nav-link:hover {
        color: var(--brand-primary, #f27a1a);
        border-bottom-color: rgba(242, 122, 26, 0.3);
    }
    .product-tabs .nav-link.active {
        color: var(--brand-primary, #f27a1a);
        border-bottom-color: #f27a1a;
        font-weight: 600;
    }
    .product-tabs .nav-link .count {
        margin-left: 6px;
        font-weight: 400;
        color: #999;
    }
    .product-tabs .nav-link.active .count {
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
    .table-compact .product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
    }
    .stats-card-compact {
        padding: 0.75rem;
        border-left: 3px solid;
        background: white;
        border-radius: 4px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .stats-card-compact .stat-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #666;
        margin-bottom: 0.25rem;
    }
    .stats-card-compact .stat-value {
        font-size: 1.15rem;
        font-weight: 600;
        color: #333;
    }
    .pagination {
        margin-bottom: 0;
    }
    .pagination .page-link {
        font-size: 13px;
        padding: 4px 10px;
        color: #666;
        border-color: #e0e0e0;
    }
    .pagination .page-item.active .page-link {
        background-color: var(--brand-primary, #f27a1a);
        border-color: var(--brand-primary, #f27a1a);
        color: white;
    }
    .pagination .page-link:hover {
        color: var(--brand-primary, #f27a1a);
        background-color: #f8f9fa;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0" style="font-size: 20px; font-weight: 600;">
            <i class="bi bi-box me-2"></i>Ürün Yönetimi
        </h2>
        <div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Yeni Ürün
            </a>
        </div>
    </div>

    <!-- Statistics Cards (Compact) -->
    <div class="row mb-3 g-2">
        <div class="col-md-3">
            <div class="stats-card-compact border-left-primary">
                <div class="stat-label">Toplam Ürün</div>
                <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card-compact" style="border-left-color: #1cc88a;">
                <div class="stat-label">Aktif</div>
                <div class="stat-value">{{ $stats['active'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card-compact" style="border-left-color: #f6c23e;">
                <div class="stat-label">Taslak</div>
                <div class="stat-value">{{ $stats['draft'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card-compact" style="border-left-color: #dc3545;">
                <div class="stat-label">Stok Tükendi</div>
                <div class="stat-value">{{ $stats['out_of_stock'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav product-tabs">
        <li class="nav-item">
            <a class="nav-link {{ !request('tab') || request('tab') == 'all' ? 'active' : '' }}" 
               href="{{ route('admin.products.index', ['tab' => 'all']) }}">
                Tüm Ürünler
                <span class="count">({{ $tabStats['all'] ?? 0 }})</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('tab') == 'active' ? 'active' : '' }}" 
               href="{{ route('admin.products.index', ['tab' => 'active']) }}">
                Aktif Ürünler
                <span class="count">({{ $tabStats['active'] ?? 0 }})</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('tab') == 'pending' ? 'active' : '' }}" 
               href="{{ route('admin.products.index', ['tab' => 'pending']) }}">
                Onay Bekleyenler
                <span class="count">({{ $tabStats['pending'] ?? 0 }})</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('tab') == 'inactive' ? 'active' : '' }}" 
               href="{{ route('admin.products.index', ['tab' => 'inactive']) }}">
                Pasif Ürünler
                <span class="count">({{ $tabStats['inactive'] ?? 0 }})</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('tab') == 'rejected' ? 'active' : '' }}" 
               href="{{ route('admin.products.index', ['tab' => 'rejected']) }}">
                Reddedilenler
                <span class="count">({{ $tabStats['rejected'] ?? 0 }})</span>
            </a>
        </li>
    </ul>

    <!-- Filters -->
    <div class="filter-section-compact">
        <form method="GET" action="{{ route('admin.products.index') }}" id="filterForm">
            @if(request('tab'))
                <input type="hidden" name="tab" value="{{ request('tab') }}">
            @endif
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label for="barcode" class="form-label">Barkod</label>
                    <input type="text" class="form-control" id="barcode" name="barcode" 
                           value="{{ request('barcode') }}" placeholder="Barkod">
                </div>
                <div class="col-md-2">
                    <label for="search" class="form-label">Ürün Adı</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Ürün adı">
                </div>
                <div class="col-md-2">
                    <label for="sku" class="form-label">Stok Kodu</label>
                    <input type="text" class="form-control" id="sku" name="sku" 
                           value="{{ request('sku') }}" placeholder="Stok kodu">
                </div>
                <div class="col-md-2">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Tümü</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Durum</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Tümü</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Pasif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Filtrele
                        </button>
                        <a href="{{ route('admin.products.index', request('tab') ? ['tab' => request('tab')] : []) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-header bg-white border-bottom" style="padding: 12px 16px;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0" style="font-size: 14px; font-weight: 600;">
                        {{ request('tab') == 'active' ? 'Aktif Ürünler' : (request('tab') == 'pending' ? 'Onay Bekleyenler' : (request('tab') == 'inactive' ? 'Pasif Ürünler' : (request('tab') == 'rejected' ? 'Reddedilenler' : 'Tüm Ürünler'))) }}
                    </h6>
                    <small class="text-muted" style="font-size: 12px;">{{ $products->total() }} ürün</small>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    @if(request('tab') == 'pending')
                        <button onclick="approveAllPending()" class="btn btn-success btn-sm" id="approveAllBtn">
                            <i class="bi bi-check-all me-1"></i>Tümünü Onayla
                        </button>
                    @endif
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 12px;">
                            <i class="bi bi-download me-1"></i>Excel İle İndir
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-file-excel me-2"></i>Excel Formatında</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-file-pdf me-2"></i>PDF Formatında</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Bulk Actions -->
            <div id="bulkActionsBar" class="alert alert-info mb-0 mt-2 d-none" style="padding: 8px 12px; font-size: 13px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-check-circle me-2"></i>
                        <span id="selectedCount">0</span> ürün seçildi
                    </div>
                    <div>
                        <button class="btn btn-sm btn-success bulk-action-btn" data-action="activate" style="font-size: 12px;">
                            <i class="bi bi-check-circle me-1"></i>Aktif Yap
                        </button>
                        <button class="btn btn-sm btn-warning bulk-action-btn" data-action="deactivate" style="font-size: 12px;">
                            <i class="bi bi-x-circle me-1"></i>Pasif Yap
                        </button>
                        <button class="btn btn-sm btn-info bulk-action-btn" data-action="feature" style="font-size: 12px;">
                            <i class="bi bi-star me-1"></i>Öne Çıkar
                        </button>
                        <button class="btn btn-sm btn-danger bulk-action-btn" data-action="delete" style="font-size: 12px;">
                            <i class="bi bi-trash me-1"></i>Sil
                        </button>
                        <button class="btn btn-sm btn-secondary ms-2" onclick="clearSelection()" style="font-size: 12px;">
                            <i class="bi bi-x me-1"></i>Seçimi Temizle
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($products->count() > 0)
                <!-- Products Table -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0 table-compact">
                    <thead>
                        <tr>
                            <th width="40" style="padding: 8px;">
                                <input type="checkbox" class="form-check-input" id="selectAll" 
                                       style="cursor: pointer; width: 16px; height: 16px;" title="Tümünü Seç">
                            </th>
                            <th width="80">Ürün Bilgisi</th>
                            <th>Varyant</th>
                            <th width="100">Durum</th>
                            <th width="100">Kategori</th>
                            <th width="120">Fiyat</th>
                            <th width="80">Stok</th>
                            <th width="100">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td style="padding: 8px;">
                                <input type="checkbox" class="form-check-input product-checkbox" 
                                       value="{{ $product->id }}" 
                                       style="cursor: pointer; width: 16px; height: 16px;">
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($product->main_image)
                                        <img src="{{ $product->main_image }}" alt="{{ $product->name }}" 
                                             class="product-image">
                                    @else
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center product-image">
                                            <i class="bi bi-image text-white" style="font-size: 20px;"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div style="font-size: 13px; font-weight: 500; line-height: 1.3; margin-bottom: 2px;">
                                            {{ Str::limit($product->name, 40) }}
                                        </div>
                                        @if($product->is_featured)
                                            <span class="badge bg-warning text-dark" style="font-size: 10px; padding: 2px 6px;">
                                                <i class="bi bi-star-fill"></i> Öne Çıkan
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <small class="text-muted" style="font-size: 12px;">
                                    @if($product->sku)
                                        <div>SKU: {{ $product->sku }}</div>
                                    @endif
                                    @if($product->barcode)
                                        <div>Barkod: {{ $product->barcode }}</div>
                                    @endif
                                </small>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}" style="font-size: 11px; padding: 3px 8px;">
                                        {{ $product->is_active ? 'Aktif' : 'Pasif' }}
                                    </span>
                                    @if(!$product->admin_approved && !$product->admin_rejected)
                                        <span class="badge bg-warning text-dark" style="font-size: 11px; padding: 3px 8px;">
                                            <i class="bi bi-clock"></i> Onay Bekliyor
                                        </span>
                                    @elseif($product->admin_rejected)
                                        <span class="badge bg-danger" style="font-size: 11px; padding: 3px 8px;">
                                            <i class="bi bi-x-circle"></i> Reddedildi
                                        </span>
                                    @elseif($product->admin_approved)
                                        <span class="badge bg-success" style="font-size: 11px; padding: 3px 8px;">
                                            <i class="bi bi-check-circle"></i> Onaylı
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info" style="font-size: 11px; padding: 3px 8px;">
                                    {{ $product->category_id ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 13px; font-weight: 600;">
                                    @php
                                        $currencySymbol = match($product->currency ?? 'TRY') {
                                            'USD' => '$',
                                            'EUR' => '€',
                                            default => '₺'
                                        };
                                    @endphp
                                    {{ $currencySymbol }}{{ number_format($product->price, 2, ',', '.') }}
                                </div>
                                @if($product->compare_price)
                                    <small class="text-muted" style="font-size: 11px;">
                                        <s>{{ $currencySymbol }}{{ number_format($product->compare_price, 2, ',', '.') }}</s>
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if($product->stock_quantity > 10)
                                    <span class="badge bg-success" style="font-size: 12px; padding: 3px 8px;">{{ $product->stock_quantity }}</span>
                                @elseif($product->stock_quantity > 0)
                                    <span class="badge bg-warning" style="font-size: 12px; padding: 3px 8px;">{{ $product->stock_quantity }}</span>
                                @else
                                    <span class="badge bg-danger" style="font-size: 12px; padding: 3px 8px;">Tükendi</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 12px; padding: 4px 8px;">
                                        İşlemler
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.products.show', $product->id) }}">
                                                <i class="bi bi-eye me-2"></i>Detaylar
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.products.edit', $product->id) }}">
                                                <i class="bi bi-pencil me-2"></i>Düzenle
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger delete-product" href="#" data-id="{{ $product->id }}">
                                                <i class="bi bi-trash me-2"></i>Sil
                                            </a>
                                        </li>
                                    </ul>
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
                            Toplam {{ $products->total() }} ürün gösteriliyor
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
                                       min="1" max="{{ $products->lastPage() }}" 
                                       value="{{ $products->currentPage() }}"
                                       onchange="if(this.value >= 1 && this.value <= {{ $products->lastPage() }}) { const params = new URLSearchParams(window.location.search); params.set('page', this.value); window.location.href = '{{ request()->url() }}?' + params.toString(); }">
                            </div>
                            <div>
                                {{ $products->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3 text-muted">Henüz ürün bulunmuyor</h4>
                    <p class="text-muted">İlk ürününüzü ekleyerek başlayın.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>İlk Ürünü Ekleyin
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@section('scripts')
<script>
// Select all checkbox
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.product-checkbox').forEach(cb => {
        cb.checked = this.checked;
    });
    toggleBulkActions();
});

// Product checkboxes
document.querySelectorAll('.product-checkbox').forEach(cb => {
    cb.addEventListener('change', toggleBulkActions);
});

function toggleBulkActions() {
    const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');
    const bulkActionsBar = document.getElementById('bulkActionsBar');
    
    if (checkedBoxes.length > 0) {
        bulkActionsBar.classList.remove('d-none');
        document.getElementById('selectedCount').textContent = checkedBoxes.length;
    } else {
        bulkActionsBar.classList.add('d-none');
    }
}

function clearSelection() {
    document.querySelectorAll('.product-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('selectAll').checked = false;
    toggleBulkActions();
}

// Bulk actions
document.querySelectorAll('.bulk-action-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const action = this.dataset.action;
        const productIds = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(cb => cb.value);
        
        if (!confirm(`${productIds.length} ürün için bu işlemi yapmak istediğinizden emin misiniz?`)) return;
        
        fetch('{{ route("admin.products.bulk-action") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                action: action,
                product_ids: productIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Hata: ' + data.error);
            }
        })
        .catch(error => alert('Bir hata oluştu'));
    });
});

// Delete product
document.querySelectorAll('.delete-product').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        if (!confirm('Bu ürünü silmek istediğinizden emin misiniz?')) return;
        
        const id = this.dataset.id;
        fetch(`/admin/products/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Hata: ' + data.error);
            }
        })
        .catch(error => alert('Bir hata oluştu'));
    });
});

// Approve all pending products
function approveAllPending() {
    if (!confirm('Onay bekleyen TÜM ürünleri onaylamak istediğinizden emin misiniz?')) return;
    
    const btn = document.getElementById('approveAllBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Onaylanıyor...';
    
    fetch('{{ route("admin.products.approve-all") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message + '\n\nOnaylanan: ' + data.approved_count + ' ürün');
            location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Bilinmeyen hata'));
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-all me-1"></i>Tümünü Onayla';
        }
    })
    .catch(error => {
        alert('Bir hata oluştu: ' + error);
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-all me-1"></i>Tümünü Onayla';
    });
}

// GEÇİCİ: Bütün ürünleri sil - Test amaçlı
function deleteAllProducts() {
    if (!confirm('⚠️ UYARI: TÜM ÜRÜNLERİ SİLMEK İSTEDİĞİNİZDEN EMİN MİSİNİZ?\n\nBu işlem geri alınamaz!')) return;
    
    if (!confirm('Son bir kez onaylayın: TÜM ÜRÜNLERİ SİLMEK İSTEDİĞİNİZDEN EMİN MİSİNİZ?')) return;
    
    const btn = document.getElementById('deleteAllBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Siliniyor...';
    
    fetch('{{ route("admin.products.delete-all") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message + '\n\nSilinen: ' + data.deleted_count + ' ürün');
            location.reload();
        } else {
            alert('Hata: ' + (data.message || 'Bilinmeyen hata'));
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash-fill me-1"></i>BÜTÜN ÜRÜNLERİ SİL';
        }
    })
    .catch(error => {
        alert('Bir hata oluştu: ' + error);
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-trash-fill me-1"></i>BÜTÜN ÜRÜNLERİ SİL';
    });
}
</script>
@endsection

<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.border-left-danger { border-left: 0.25rem solid #dc3545 !important; }
.text-xs { font-size: 0.7rem; }
.text-gray-800 { color: #5a5c69 !important; }
</style>
