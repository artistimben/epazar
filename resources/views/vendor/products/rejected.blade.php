@extends('vendor.layout')

@section('title', 'Reddedilen Ürünler')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="bi bi-x-circle me-2 text-danger"></i>Reddedilen Ürünler
    </h2>
    <div>
        <a href="{{ route('vendor.products') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Tüm Ürünler
        </a>
        <a href="{{ route('vendor.products.pending') }}" class="btn btn-outline-warning ms-2">
            <i class="bi bi-clock-history me-1"></i>Onay Bekleyenler
        </a>
    </div>
</div>

<!-- İstatistikler -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body text-center">
                <i class="bi bi-x-circle fs-1 text-danger mb-2"></i>
                <h3 class="mb-0">{{ $stats['rejected'] }}</h3>
                <p class="text-muted mb-0">Reddedilen</p>
            </div>
        </div>
    </div>
</div>

<!-- Arama -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('vendor.products.rejected') }}" class="row g-3">
            <div class="col-md-10">
                <input type="text" class="form-control" name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Ürün adı, SKU ile ara...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Ara
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Ürün Listesi -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            Reddedilen Ürünler 
            <span class="badge bg-danger">{{ $products->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($products->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 80px">Resim</th>
                        <th>Ürün Adı</th>
                        <th>Red Sebebi</th>
                        <th>Red Tarihi</th>
                        <th style="width: 200px">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>
                            @php
                                $firstImage = null;
                                
                                // Önce main_image'i kontrol et
                                if (!empty($product->main_image)) {
                                    $firstImage = $product->main_image;
                                } 
                                // main_image yoksa gallery'den al
                                elseif (!empty($product->gallery)) {
                                    $gallery = is_array($product->gallery) ? $product->gallery : json_decode($product->gallery, true);
                                    if (is_array($gallery) && count($gallery) > 0) {
                                        $firstImage = $gallery[0];
                                    }
                                }
                            @endphp
                            @if($firstImage)
                                <img src="{{ asset('storage/' . $firstImage) }}" 
                                     alt="{{ $product->name ?? 'Ürün' }}" 
                                     class="img-thumbnail" 
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center text-white" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                <strong>{{ $product->name ?? 'İsimsiz Ürün' }}</strong>
                                <br>
                                <small class="text-muted">SKU: {{ $product->sku ?? '-' }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="alert alert-danger mb-0 p-2" style="max-width: 400px;">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                <strong>Red Sebebi:</strong>
                                <div class="mt-1">{{ isset($product->rejection_reason) ? $product->rejection_reason : 'Belirtilmemiş' }}</div>
                            </div>
                        </td>
                        <td>
                            <small>{{ isset($product->admin_rejected_at) ? \Carbon\Carbon::parse($product->admin_rejected_at)->format('d.m.Y H:i') : '-' }}</small>
                        </td>
                        <td>
                            <a href="{{ route('vendor.products.edit', $product->id) }}" 
                               class="btn btn-sm btn-primary me-1" 
                               title="Düzenle">
                                <i class="bi bi-pencil me-1"></i>Düzenle
                            </a>
                            <button type="button" 
                                    class="btn btn-sm btn-success me-1" 
                                    onclick="resubmitProduct({{ $product->id }})" 
                                    title="Tekrar Gönder">
                                <i class="bi bi-arrow-clockwise me-1"></i>Tekrar Gönder
                            </button>
                            <button type="button" 
                                    class="btn btn-sm btn-danger" 
                                    onclick="deleteProduct({{ $product->id }})" 
                                    title="Sil">
                                <i class="bi bi-trash me-1"></i>Sil
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-check-circle fs-1 text-success mb-3 d-block"></i>
            <p class="text-muted">Reddedilen ürün bulunmuyor</p>
            <a href="{{ route('vendor.products') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i>Ürünlerime Dön
            </a>
        </div>
        @endif
    </div>
    @if($products->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <small class="text-muted">
                    Toplam {{ $products->total() }} ürün, 
                    Sayfa {{ $products->currentPage() }}/{{ $products->lastPage() }}
                </small>
            </div>
            <div>
                {{ $products->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Bilgilendirme -->
<div class="alert alert-warning mt-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Bilgi:</strong> Reddedilen ürünlerinizi düzenleyip tekrar onaya gönderebilirsiniz. 
    Red sebebini dikkate alarak gerekli düzenlemeleri yapınız.
</div>
@endsection

@section('scripts')
<script>
function resubmitProduct(productId) {
    if (!confirm('Bu ürünü tekrar onaya göndermek istediğinize emin misiniz?')) {
        return;
    }

    fetch(`/satici/products/${productId}/resubmit`, {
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
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu. Lütfen tekrar deneyin.');
    });
}

function deleteProduct(productId) {
    if (!confirm('Bu ürünü silmek istediğinize emin misiniz? Bu işlem geri alınamaz!')) {
        return;
    }

    fetch(`/satici/products/${productId}`, {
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
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu. Lütfen tekrar deneyin.');
    });
}
</script>
@endsection

