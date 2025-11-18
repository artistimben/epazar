@extends('layouts.admin')

@section('title', 'Ürün Detayı')
@section('page-title', $product->name)
@section('page-description', 'Ürün detaylarını görüntüleyin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Geri
            </a>
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Düzenle
            </a>
            
            @if(!$product->admin_approved && !$product->admin_rejected)
                <button class="btn btn-success" onclick="approveProduct({{ $product->id }})">
                    <i class="bi bi-check-circle"></i> Onayla
                </button>
                <button class="btn btn-danger" onclick="showRejectModal({{ $product->id }})">
                    <i class="bi bi-x-circle"></i> Reddet
                </button>
            @elseif($product->admin_rejected)
                <button class="btn btn-success" onclick="approveProduct({{ $product->id }})">
                    <i class="bi bi-check-circle"></i> Onay Ver
                </button>
            @endif
        </div>
    </div>

    @if(!$product->admin_approved || $product->admin_rejected)
        <div class="alert {{ $product->admin_rejected ? 'alert-danger' : 'alert-warning' }} mb-4">
            <h5>
                @if($product->admin_rejected)
                    <i class="bi bi-x-circle-fill"></i> Ürün Reddedildi
                @else
                    <i class="bi bi-clock-fill"></i> Ürün Onay Bekliyor
                @endif
            </h5>
            @if($product->admin_rejected && $product->rejection_reason)
                <p class="mb-0"><strong>Red Sebebi:</strong> {{ $product->rejection_reason }}</p>
            @endif
        </div>
    @endif

    <div class="row">
        <!-- Ürün Bilgileri -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Ürün Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Ürün Adı:</strong></div>
                        <div class="col-md-9">{{ $product->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>SKU:</strong></div>
                        <div class="col-md-9"><code>{{ $product->sku }}</code></div>
                    </div>
                    @if($product->barcode)
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Barkod:</strong></div>
                        <div class="col-md-9"><code>{{ $product->barcode }}</code></div>
                    </div>
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Kategori:</strong></div>
                        <div class="col-md-9">
                            <span class="badge bg-info">{{ $category->name ?? 'Kategori Yok' }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Satıcı:</strong></div>
                        <div class="col-md-9">{{ $vendor->business_name ?? 'Bilinmiyor' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Açıklama:</strong></div>
                        <div class="col-md-9">{{ $product->description }}</div>
                    </div>
                    @if($product->short_description)
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Kısa Açıklama:</strong></div>
                        <div class="col-md-9">{{ $product->short_description }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Fiyat ve Stok -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Fiyat ve Stok</h5>
                </div>
                <div class="card-body">
                    @php
                        $currencySymbol = match($product->currency ?? 'TRY') {
                            'USD' => '$',
                            'EUR' => '€',
                            'GBP' => '£',
                            default => '₺',
                        };
                    @endphp
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Fiyat:</strong></div>
                        <div class="col-md-9">
                            <h4>{{ $currencySymbol }}{{ number_format($product->price, 2) }}</h4>
                            <small class="text-muted">{{ $product->currency ?? 'TRY' }}</small>
                        </div>
                    </div>
                    @if($product->compare_price)
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Karşılaştırma Fiyatı:</strong></div>
                        <div class="col-md-9">
                            <s>{{ $currencySymbol }}{{ number_format($product->compare_price, 2) }}</s>
                        </div>
                    </div>
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Stok:</strong></div>
                        <div class="col-md-9">
                            @if($product->stock_quantity > 10)
                                <span class="badge bg-success">{{ $product->stock_quantity }} Adet</span>
                            @elseif($product->stock_quantity > 0)
                                <span class="badge bg-warning">{{ $product->stock_quantity }} Adet</span>
                            @else
                                <span class="badge bg-danger">Tükendi</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Durum:</strong></div>
                        <div class="col-md-9">
                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Görseller -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Ürün Görseli</h5>
                </div>
                <div class="card-body text-center">
                    @if($product->main_image)
                        <img src="{{ $product->main_image }}" class="img-fluid rounded" alt="{{ $product->name }}">
                    @else
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                            <i class="bi bi-image text-white" style="font-size: 4rem;"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- İstatistikler -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">İstatistikler</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Görüntülenme</small>
                        <h5>{{ $product->view_count ?? 0 }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Puan</small>
                        <h5>{{ $product->rating ?? 0 }} / 5</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Satış</small>
                        <h5>{{ $product->sale_count ?? 0 }}</h5>
                    </div>
                    <div>
                        <small class="text-muted">Eklenme Tarihi</small>
                        <h6>{{ date('d.m.Y H:i', strtotime($product->created_at)) }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ürünü Reddet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Red Sebebi *</label>
                    <textarea class="form-control" id="rejectionReason" rows="4" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                <button type="button" class="btn btn-danger" onclick="confirmReject()">Reddet</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
let currentProductId = null;
const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));

function approveProduct(id) {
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
}

function showRejectModal(id) {
    currentProductId = id;
    document.getElementById('rejectionReason').value = '';
    rejectModal.show();
}

function confirmReject() {
    const reason = document.getElementById('rejectionReason').value.trim();
    
    if (!reason) {
        alert('Lütfen red sebebini belirtin');
        return;
    }
    
    fetch(`/admin/products/${currentProductId}/reject`, {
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
}
</script>
@endsection
@endsection

