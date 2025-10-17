@extends('layouts.admin')

@section('title', 'Depo Yönetimi')
@section('page-title', 'Depo Yönetimi')
@section('page-subtitle', 'Depoları yönetin ve stok transferleri yapın')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Depolar</h5>
                <a href="{{ route('admin.warehouses.create') }}" class="btn btn-trendyol">
                    <i class="bi bi-plus-circle me-2"></i>Yeni Depo
                </a>
            </div>
            <div class="card-body">
                @if(count($warehouses) > 0)
                    <div class="row">
                        @foreach($warehouses as $warehouse)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">{{ $warehouse['name'] }}</h6>
                                    @if($warehouse['status'] === 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-warning">Bakımda</span>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong><i class="bi bi-geo-alt me-2"></i>Konum:</strong>
                                        <p class="mb-0">{{ $warehouse['location'] }}</p>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong><i class="bi bi-person me-2"></i>Yönetici:</strong>
                                        <p class="mb-0">{{ $warehouse['manager'] }}</p>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong><i class="bi bi-telephone me-2"></i>Telefon:</strong>
                                        <p class="mb-0">{{ $warehouse['phone'] }}</p>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong><i class="bi bi-boxes me-2"></i>Kapasite Kullanımı:</strong>
                                        <div class="progress mb-2" style="height: 8px;">
                                            @php
                                                $usagePercentage = ($warehouse['current_stock'] / $warehouse['capacity']) * 100;
                                                $progressClass = $usagePercentage > 80 ? 'bg-danger' : ($usagePercentage > 60 ? 'bg-warning' : 'bg-success');
                                            @endphp
                                            <div class="progress-bar {{ $progressClass }}" 
                                                 style="width: {{ $usagePercentage }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ number_format($warehouse['current_stock']) }} / {{ number_format($warehouse['capacity']) }} (%{{ number_format($usagePercentage, 1) }})</small>
                                    </div>
                                    
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-0 text-primary">{{ $warehouse['product_count'] }}</h6>
                                                <small class="text-muted">Ürün</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-0 text-warning">{{ $warehouse['low_stock_count'] }}</h6>
                                                <small class="text-muted">Düşük Stok</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="border rounded p-2">
                                                <h6 class="mb-0 text-danger">{{ $warehouse['out_of_stock_count'] }}</h6>
                                                <small class="text-muted">Stokta Yok</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-group w-100" role="group">
                                        <a href="{{ route('admin.warehouses.products', $warehouse['id']) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-boxes"></i> Ürünler
                                        </a>
                                        <a href="{{ route('admin.warehouses.edit', $warehouse['id']) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-pencil"></i> Düzenle
                                        </a>
                                        <button class="btn btn-outline-info btn-sm" onclick="showTransferModal({{ $warehouse['id'] }}, '{{ $warehouse['name'] }}')">
                                            <i class="bi bi-arrow-left-right"></i> Transfer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-building display-1 text-muted"></i>
                        <h5 class="mt-3">Henüz depo bulunmuyor</h5>
                        <p class="text-muted">İlk deponuzu oluşturmak için yukarıdaki butona tıklayın.</p>
                        <a href="{{ route('admin.warehouses.create') }}" class="btn btn-trendyol">
                            <i class="bi bi-plus-circle me-2"></i>Depo Oluştur
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Transfer Modal -->
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ürün Transferi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="transferForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kaynak Depo</label>
                        <input type="text" class="form-control" id="fromWarehouse" readonly>
                        <input type="hidden" id="fromWarehouseId" name="from_warehouse">
                    </div>
                    
                    <div class="mb-3">
                        <label for="toWarehouse" class="form-label">Hedef Depo</label>
                        <select class="form-select" id="toWarehouse" name="to_warehouse" required>
                            <option value="">Hedef depo seçin</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse['id'] }}">{{ $warehouse['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="productId" class="form-label">Ürün</label>
                        <select class="form-select" id="productId" name="product_id" required>
                            <option value="">Ürün seçin</option>
                            <!-- AJAX ile yüklenecek -->
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Transfer Miktarı</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>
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
function showTransferModal(warehouseId, warehouseName) {
    document.getElementById('fromWarehouseId').value = warehouseId;
    document.getElementById('fromWarehouse').value = warehouseName;
    
    // Kaynak depo seçeneklerden kaldır
    const toWarehouseSelect = document.getElementById('toWarehouse');
    const options = toWarehouseSelect.querySelectorAll('option');
    options.forEach(option => {
        if (option.value == warehouseId) {
            option.style.display = 'none';
        } else {
            option.style.display = 'block';
        }
    });
    
    const modal = new bootstrap.Modal(document.getElementById('transferModal'));
    modal.show();
}

document.getElementById('transferForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/warehouses/transfer', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            from_warehouse: formData.get('from_warehouse'),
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

