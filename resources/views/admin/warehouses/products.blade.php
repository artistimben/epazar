@extends('layouts.admin')

@section('title', 'Depo Ürünleri')
@section('page-title', 'Depo Ürünleri')
@section('page-subtitle', $warehouse['name'] . ' - Ürün listesi')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $warehouse['name'] }} - Ürünleri</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{ route('admin.warehouses.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Depolara Dön
                        </a>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group">
                            <button class="btn btn-outline-primary" onclick="exportProducts()">
                                <i class="bi bi-download me-2"></i>Dışa Aktar
                            </button>
                            <button class="btn btn-outline-success" onclick="bulkUpdateStock()">
                                <i class="bi bi-pencil-square me-2"></i>Toplu Güncelle
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Ürün Listesi</h5>
            </div>
            <div class="card-body">
                @if($products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Kategori</th>
                                    <th>Satıcı</th>
                                    <th>Mevcut Stok</th>
                                    <th>Fiyat</th>
                                    <th>Satış Sayısı</th>
                                    <th>Son Güncelleme</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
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
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>{{ $product->vendor->company_name ?? 'N/A' }}</td>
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
                                    <td>{{ $product->sale_count ?? 0 }}</td>
                                    <td>{{ $product->updated_at->format('d.m.Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="updateStock({{ $product->id }}, '{{ $product->name }}', {{ $product->stock_quantity }})">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" 
                                                    onclick="showTransferOptions({{ $product->id }}, '{{ $product->name }}')">
                                                <i class="bi bi-arrow-left-right"></i>
                                            </button>
                                            <a href="{{ route('admin.products') }}?search={{ $product->id }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-box display-1 text-muted"></i>
                        <h5 class="mt-3">Bu depoda ürün bulunmuyor</h5>
                        <p class="text-muted">Depoya ürün eklemek için ürün yönetimini kullanın.</p>
                        <a href="{{ route('admin.products') }}" class="btn btn-primary">
                            <i class="bi bi-box me-2"></i>Ürünleri Görüntüle
                        </a>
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

<!-- Transfer Options Modal -->
<div class="modal fade" id="transferOptionsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ürün Transferi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="transferOptionsForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ürün</label>
                        <input type="text" class="form-control" id="transferProductName" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transferToWarehouse" class="form-label">Hedef Depo</label>
                        <select class="form-select" id="transferToWarehouse" name="to_warehouse" required>
                            <option value="">Hedef depo seçin</option>
                            <!-- AJAX ile yüklenecek -->
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transferQuantity" class="form-label">Transfer Miktarı</label>
                        <input type="number" class="form-control" id="transferQuantity" name="quantity" min="1" required>
                    </div>
                    
                    <input type="hidden" id="transferProductId" name="product_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Transfer Et</button>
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

function showTransferOptions(productId, productName) {
    document.getElementById('transferProductId').value = productId;
    document.getElementById('transferProductName').value = productName;
    
    // Diğer depoları yükle (basit implementasyon)
    const select = document.getElementById('transferToWarehouse');
    select.innerHTML = '<option value="">Hedef depo seçin</option>';
    
    // Gerçek uygulamada AJAX ile yüklenir
    const warehouses = [
        {id: 1, name: 'Ana Depo'},
        {id: 2, name: 'Ankara Depo'},
        {id: 3, name: 'İzmir Depo'}
    ];
    
    warehouses.forEach(warehouse => {
        if (warehouse.id != {{ $warehouse['id'] }}) {
            const option = document.createElement('option');
            option.value = warehouse.id;
            option.textContent = warehouse.name;
            select.appendChild(option);
        }
    });
    
    const modal = new bootstrap.Modal(document.getElementById('transferOptionsModal'));
    modal.show();
}

function exportProducts() {
    alert('Ürün listesi dışa aktarılacak...');
}

function bulkUpdateStock() {
    alert('Toplu stok güncelleme özelliği yakında...');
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

document.getElementById('transferOptionsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/warehouses/transfer', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            from_warehouse: {{ $warehouse['id'] }},
            to_warehouse: formData.get('to_warehouse'),
            product_id: formData.get('product_id'),
            quantity: formData.get('quantity')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Transfer başarıyla tamamlandı!');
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

