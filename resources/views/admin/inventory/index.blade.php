@extends('layouts.admin')

@section('title', 'Stok Yönetimi')
@section('page-title', 'Stok Yönetimi')
@section('page-subtitle', 'Ürün stoklarını takip edin')

@section('content')
<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ number_format($totalProducts) }}</h4>
                        <p class="mb-0">Toplam Ürün</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-boxes display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ number_format($lowStockProducts) }}</h4>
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
                        <h4 class="mb-0">{{ number_format($outOfStockProducts) }}</h4>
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
                        <h4 class="mb-0">{{ number_format($totalProducts - $lowStockProducts - $outOfStockProducts) }}</h4>
                        <p class="mb-0">Yeterli Stok</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Hızlı İşlemler</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('admin.inventory.alerts') }}" class="btn btn-warning w-100">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Stok Uyarıları
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.inventory.reports') }}" class="btn btn-info w-100">
                            <i class="bi bi-bar-chart me-2"></i>
                            Stok Raporları
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.products') }}" class="btn btn-primary w-100">
                            <i class="bi bi-box me-2"></i>
                            Ürünleri Yönet
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.warehouses.index') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-building me-2"></i>
                            Depo Yönetimi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Son Güncellenen Ürünler</h5>
            </div>
            <div class="card-body">
                @if($recentProducts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Satıcı</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Fiyat</th>
                                    <th>Son Güncelleme</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentProducts as $product)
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
                                        @if($product->stock_quantity <= 0)
                                            <span class="badge bg-danger">Stokta Yok</span>
                                        @elseif($product->stock_quantity <= 10)
                                            <span class="badge bg-warning">{{ $product->stock_quantity }}</span>
                                        @else
                                            <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                        @endif
                                    </td>
                                    <td>₺{{ number_format($product->price, 2) }}</td>
                                    <td>{{ $product->updated_at->format('d.m.Y H:i') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="updateStock({{ $product->id }}, '{{ $product->name }}', {{ $product->stock_quantity }})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-box display-1 text-muted"></i>
                        <h5 class="mt-3">Henüz ürün bulunmuyor</h5>
                        <p class="text-muted">Stok takibi yapmak için önce ürün ekleyin.</p>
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

