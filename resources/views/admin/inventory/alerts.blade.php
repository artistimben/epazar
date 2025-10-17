@extends('layouts.admin')

@section('title', 'Stok Uyarıları')
@section('page-title', 'Stok Uyarıları')
@section('page-subtitle', 'Düşük stok ve stokta olmayan ürünler')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Stok Uyarıları</h5>
            </div>
            <div class="card-body">
                @if($alerts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ürün</th>
                                    <th>Satıcı</th>
                                    <th>Kategori</th>
                                    <th>Mevcut Stok</th>
                                    <th>Uyarı Türü</th>
                                    <th>Tarih</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alerts as $alert)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($alert->product->image)
                                                <img src="{{ asset('storage/' . $alert->product->image) }}" 
                                                     alt="{{ $alert->product->name }}" 
                                                     class="rounded me-3" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $alert->product->name }}</strong>
                                                <br><small class="text-muted">SKU: {{ $alert->product->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $alert->product->vendor->company_name ?? 'N/A' }}</td>
                                    <td>{{ $alert->product->category->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($alert->product->stock_quantity <= 0)
                                            <span class="badge bg-danger">Stokta Yok</span>
                                        @else
                                            <span class="badge bg-warning">{{ $alert->product->stock_quantity }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($alert->alert_type === 'low_stock')
                                            <span class="badge bg-warning">Düşük Stok</span>
                                        @else
                                            <span class="badge bg-danger">Stokta Yok</span>
                                        @endif
                                    </td>
                                    <td>{{ $alert->created_at->format('d.m.Y H:i') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="updateStock({{ $alert->product->id }}, '{{ $alert->product->name }}', {{ $alert->product->stock_quantity }})">
                                            <i class="bi bi-pencil"></i> Stok Güncelle
                                        </button>
                                        @if($alert->is_resolved)
                                            <span class="badge bg-success">Çözüldü</span>
                                        @else
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="resolveAlert({{ $alert->id }})">
                                                <i class="bi bi-check"></i> Çöz
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center">
                        {{ $alerts->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle display-1 text-success"></i>
                        <h5 class="mt-3">Stok uyarısı bulunmuyor</h5>
                        <p class="text-muted">Tüm ürünleriniz yeterli stokta görünüyor.</p>
                        <a href="{{ route('admin.inventory.index') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Stok Yönetimine Dön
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

function resolveAlert(alertId) {
    if (confirm('Bu uyarıyı çözmek istediğinizden emin misiniz?')) {
        fetch(`/admin/inventory/resolve-alert/${alertId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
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
    }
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

