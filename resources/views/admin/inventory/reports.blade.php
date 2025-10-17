@extends('layouts.admin')

@section('title', 'Stok Raporları')
@section('page-title', 'Stok Raporları')
@section('page-subtitle', 'Detaylı stok analizi ve raporları')

@section('content')
<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $lowStockProducts->count() }}</h4>
                        <p class="mb-0">Düşük Stok</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-triangle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $outOfStockProducts->count() }}</h4>
                        <p class="mb-0">Stokta Yok</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-x-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $topSellingProducts->count() }}</h4>
                        <p class="mb-0">Çok Satan</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-trophy display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $lowStockProducts->count() + $outOfStockProducts->count() }}</h4>
                        <p class="mb-0">Toplam Uyarı</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-bell display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Products -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Düşük Stoklu Ürünler (≤10)</h5>
            </div>
            <div class="card-body">
                @if($lowStockProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Satıcı</th>
                                    <th>Kategori</th>
                                    <th>Mevcut Stok</th>
                                    <th>Satış Sayısı</th>
                                    <th>Son Güncelleme</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockProducts as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="rounded me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                <br><small class="text-muted">SKU: {{ $product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->vendor->company_name ?? 'N/A' }}</td>
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-warning">{{ $product->stock_quantity }}</span>
                                    </td>
                                    <td>{{ $product->sale_count ?? 0 }}</td>
                                    <td>{{ $product->updated_at->format('d.m.Y H:i') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="updateStock({{ $product->id }}, '{{ $product->name }}', {{ $product->stock_quantity }})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="{{ route('admin.products') }}?search={{ $product->id }}" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle display-1 text-success"></i>
                        <h5 class="mt-3">Düşük stoklu ürün bulunmuyor</h5>
                        <p class="text-muted">Tüm ürünleriniz yeterli stokta.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Out of Stock Products -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Stokta Olmayan Ürünler</h5>
            </div>
            <div class="card-body">
                @if($outOfStockProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Satıcı</th>
                                    <th>Kategori</th>
                                    <th>Satış Sayısı</th>
                                    <th>Son Güncelleme</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($outOfStockProducts as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="rounded me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                <br><small class="text-muted">SKU: {{ $product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->vendor->company_name ?? 'N/A' }}</td>
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>{{ $product->sale_count ?? 0 }}</td>
                                    <td>{{ $product->updated_at->format('d.m.Y H:i') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="updateStock({{ $product->id }}, '{{ $product->name }}', {{ $product->stock_quantity }})">
                                            <i class="bi bi-pencil"></i> Stok Ekle
                                        </button>
                                        <a href="{{ route('admin.products') }}?search={{ $product->id }}" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle display-1 text-success"></i>
                        <h5 class="mt-3">Stokta olmayan ürün bulunmuyor</h5>
                        <p class="text-muted">Tüm ürünlerinizde stok mevcut.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top Selling Products -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">En Çok Satan Ürünler</h5>
            </div>
            <div class="card-body">
                @if($topSellingProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sıra</th>
                                    <th>Ürün</th>
                                    <th>Satıcı</th>
                                    <th>Kategori</th>
                                    <th>Satış Sayısı</th>
                                    <th>Mevcut Stok</th>
                                    <th>Fiyat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topSellingProducts as $index => $product)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge bg-warning">#{{ $index + 1 }}</span>
                                        @else
                                            <span class="badge bg-secondary">#{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="rounded me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                <br><small class="text-muted">SKU: {{ $product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->vendor->company_name ?? 'N/A' }}</td>
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ $product->sale_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @if($product->stock_quantity <= 0)
                                            <span class="badge bg-danger">Stokta Yok</span>
                                        @elseif($product->stock_quantity <= 10)
                                            <span class="badge bg-warning">{{ $product->stock_quantity }}</span>
                                        @else
                                            <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                        @endif
                                    </td>
                                    <td>₺{{ number_format($product->price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-graph-up display-1 text-muted"></i>
                        <h5 class="mt-3">Henüz satış verisi bulunmuyor</h5>
                        <p class="text-muted">Satış verileri oluştukça burada görünecek.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Stock Update Modal -->
<div class="modal fade" id="stockUpdateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Stok Güncelle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="stockUpdateForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ürün</label>
                        <input type="text" class="form-control" id="productName" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="stockQuantity" class="form-label">Yeni Stok Miktarı</label>
                        <input type="number" class="form-control" id="stockQuantity" name="stock_quantity" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Güncelleme Sebebi (Opsiyonel)</label>
                        <input type="text" class="form-control" id="reason" name="reason" placeholder="Örn: Yeni sevkiyat">
                    </div>
                    <input type="hidden" id="productId" name="product_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateStock(productId, productName, currentStock) {
    document.getElementById('productId').value = productId;
    document.getElementById('productName').value = productName;
    document.getElementById('stockQuantity').value = currentStock;
    
    const modal = new bootstrap.Modal(document.getElementById('stockUpdateModal'));
    modal.show();
}

document.getElementById('stockUpdateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const productId = formData.get('product_id');
    
    fetch(`/admin/inventory/update-stock`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            stock_quantity: formData.get('stock_quantity'),
            reason: formData.get('reason')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
});
</script>
@endsection

