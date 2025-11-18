@extends('layouts.admin')

@section('title', 'Onay Bekleyen Ürünler')
@section('page-title', 'Onay Bekleyen Ürünler')
@section('page-description', 'Satıcılar tarafından eklenen ürünleri onaylayın veya reddedin')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Onay Bekleyen</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Bugün Onaylanan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['approved_today'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Bugün Reddedilen</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['rejected_today'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-warning">Onay Bekleyen Ürünler</h6>
            <div>
                <button class="btn btn-success btn-sm bulk-approve-btn" style="display: none;">
                    <i class="bi bi-check-circle-fill me-1"></i>Seçilenleri Onayla
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Tüm Ürünler
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Search Form -->
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Ürün adı veya SKU ara..." value="{{ request('search') }}">
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Ara
                    </button>
                    <a href="{{ route('admin.products.pending-approval') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Sıfırla
                    </a>
                </div>
            </form>

            <!-- Products Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="30">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>Görsel</th>
                            <th>Ürün Adı</th>
                            <th>SKU</th>
                            <th>Kategori</th>
                            <th>Fiyat</th>
                            <th>Stok</th>
                            <th>Satıcı</th>
                            <th>Eklenme Tarihi</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>
                                <input type="checkbox" class="product-checkbox" value="{{ $product->id }}">
                            </td>
                            <td>
                                @if($product->main_image)
                                    <img src="{{ $product->main_image }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-white"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($product->is_featured)
                                    <br><span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Öne Çıkan</span>
                                @endif
                            </td>
                            <td><code>{{ $product->sku }}</code></td>
                            <td>
                                <span class="badge bg-info">{{ $product->category_id }}</span>
                            </td>
                            <td>
                                @php
                                    $currencySymbol = match($product->currency ?? 'TRY') {
                                        'USD' => '$',
                                        'EUR' => '€',
                                        'GBP' => '£',
                                        default => '₺',
                                    };
                                @endphp
                                <strong>{{ $currencySymbol }}{{ number_format($product->price, 2) }}</strong>
                                <br><small class="text-muted">{{ $product->currency ?? 'TRY' }}</small>
                                @if($product->compare_price)
                                    <br><small class="text-muted"><s>{{ $currencySymbol }}{{ number_format($product->compare_price, 2) }}</s></small>
                                @endif
                            </td>
                            <td>
                                @if($product->stock_quantity > 10)
                                    <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                @elseif($product->stock_quantity > 0)
                                    <span class="badge bg-warning">{{ $product->stock_quantity }}</span>
                                @else
                                    <span class="badge bg-danger">Tükendi</span>
                                @endif
                            </td>
                            <td>
                                <small>ID: {{ $product->vendor_id }}</small>
                            </td>
                            <td>
                                <small>{{ \Carbon\Carbon::parse($product->created_at)->format('d.m.Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.products.show', $product->id) }}" 
                                       class="btn btn-info" title="Detaylar">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button class="btn btn-success approve-product" 
                                            data-id="{{ $product->id }}" title="Onayla">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                    <button class="btn btn-danger reject-product" 
                                            data-id="{{ $product->id }}" title="Reddet">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Onay bekleyen ürün bulunmuyor!</p>
                                <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
                                    <i class="bi bi-box me-1"></i>Tüm Ürünlere Git
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Rejection Reason Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ürünü Reddet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Red Sebebi</label>
                    <textarea class="form-control" id="rejectionReason" rows="4" 
                              placeholder="Ürünün neden reddedildiğini açıklayın..."></textarea>
                    <small class="text-muted">Bu mesaj satıcıya gönderilecektir.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-danger" id="confirmReject">Reddet</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
let currentRejectProductId = null;
const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));

// Select all checkbox
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.product-checkbox').forEach(cb => {
        cb.checked = this.checked;
    });
    toggleBulkApprove();
});

// Product checkboxes
document.querySelectorAll('.product-checkbox').forEach(cb => {
    cb.addEventListener('change', toggleBulkApprove);
});

function toggleBulkApprove() {
    const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');
    const bulkApproveBtn = document.querySelector('.bulk-approve-btn');
    
    if (checkedBoxes.length > 0) {
        bulkApproveBtn.style.display = 'inline-block';
    } else {
        bulkApproveBtn.style.display = 'none';
    }
}

// Bulk approve
document.querySelector('.bulk-approve-btn')?.addEventListener('click', function() {
    const productIds = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(cb => cb.value);
    
    if (!confirm(`${productIds.length} ürünü onaylamak istediğinizden emin misiniz?`)) return;
    
    fetch('{{ route("admin.products.bulk-approve") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ product_ids: productIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
});

// Approve single product
document.querySelectorAll('.approve-product').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        
        if (!confirm('Bu ürünü onaylamak istediğinizden emin misiniz?')) return;
        
        fetch(`/admin/products/${id}/approve`, {
            method: 'POST',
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
                alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    });
});

// Reject product - show modal
document.querySelectorAll('.reject-product').forEach(btn => {
    btn.addEventListener('click', function() {
        currentRejectProductId = this.dataset.id;
        document.getElementById('rejectionReason').value = '';
        rejectModal.show();
    });
});

// Confirm reject
document.getElementById('confirmReject')?.addEventListener('click', function() {
    const reason = document.getElementById('rejectionReason').value.trim();
    
    if (!reason) {
        alert('Lütfen red sebebini belirtin');
        return;
    }
    
    fetch(`/admin/products/${currentRejectProductId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            rejectModal.hide();
            location.reload();
        } else {
            alert('Hata: ' + (data.error || 'Bilinmeyen hata'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
});
</script>
@endsection
@endsection

<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.border-left-danger { border-left: 0.25rem solid #dc3545 !important; }
.text-xs { font-size: 0.7rem; }
.text-gray-800 { color: #5a5c69 !important; }
</style>

