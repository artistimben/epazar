@extends('layouts.admin')

@section('title', 'Kargo Şirketi Düzenle')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0">Kargo Şirketi Düzenle</h2>
            <p class="text-muted mb-0">{{ $carrier->name }}</p>
        </div>
        <a href="{{ route('admin.carriers.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Geri
        </a>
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

    <div class="row">
        <!-- Kargo Şirketi Bilgileri -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Kargo Şirketi Bilgileri</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.carriers.update', $carrier->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Kargo Şirketi Adı <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $carrier->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="code" class="form-label">Kod <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $carrier->code) }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="logo" class="form-label">Logo URL</label>
                                    <input type="url" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" value="{{ old('logo', $carrier->logo) }}">
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="website" class="form-label">Web Sitesi</label>
                                    <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $carrier->website) }}">
                                    @error('website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Telefon</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $carrier->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">E-posta</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $carrier->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Açıklama</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $carrier->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="pricing_type" class="form-label">Fiyatlandırma Tipi <span class="text-danger">*</span></label>
                                    <select class="form-select @error('pricing_type') is-invalid @enderror" id="pricing_type" name="pricing_type" required>
                                        <option value="desi" {{ old('pricing_type', $carrier->pricing_type) == 'desi' ? 'selected' : '' }}>Desi</option>
                                        <option value="kg" {{ old('pricing_type', $carrier->pricing_type) == 'kg' ? 'selected' : '' }}>KG</option>
                                        <option value="fixed" {{ old('pricing_type', $carrier->pricing_type) == 'fixed' ? 'selected' : '' }}>Sabit</option>
                                        <option value="desi_kg" {{ old('pricing_type', $carrier->pricing_type) == 'desi_kg' ? 'selected' : '' }}>Desi + KG</option>
                                    </select>
                                    @error('pricing_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="base_price" class="form-label">Temel Fiyat (₺) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" class="form-control @error('base_price') is-invalid @enderror" id="base_price" name="base_price" value="{{ old('base_price', $carrier->base_price) }}" required>
                                    @error('base_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Sıralama</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" name="sort_order" value="{{ old('sort_order', $carrier->sort_order) }}">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ old('is_active', $carrier->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Aktif
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.carriers.index') }}" class="btn btn-secondary">İptal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>Güncelle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Fiyatlandırma Yönetimi -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Fiyatlandırma Yönetimi</h5>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPricingModal">
                        <i class="bi bi-plus-circle me-1"></i>Yeni Fiyatlandırma
                    </button>
                </div>
                <div class="card-body">
                    @if($pricing->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Tip</th>
                                        <th>Min</th>
                                        <th>Max</th>
                                        <th>Fiyat</th>
                                        <th>Birim Fiyat</th>
                                        <th>İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pricing as $price)
                                        <tr>
                                            <td><span class="badge bg-info">{{ $price->type }}</span></td>
                                            <td>{{ $price->min_value }}</td>
                                            <td>{{ $price->max_value ?? '∞' }}</td>
                                            <td>{{ number_format($price->price, 2) }} ₺</td>
                                            <td>{{ $price->price_per_unit ? number_format($price->price_per_unit, 2) . ' ₺' : '-' }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-outline-primary" onclick="editPricing({{ $price->id }}, '{{ $price->type }}', {{ $price->min_value }}, {{ $price->max_value ?? 'null' }}, {{ $price->price }}, {{ $price->price_per_unit ?? 'null' }})" title="Düzenle">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form action="{{ route('admin.carriers.pricing.destroy', [$carrier->id, $price->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu fiyatlandırmayı silmek istediğinizden emin misiniz?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Sil">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3">Henüz fiyatlandırma eklenmemiş.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Yeni Fiyatlandırma Modal -->
<div class="modal fade" id="addPricingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Yeni Fiyatlandırma</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.carriers.pricing.store', $carrier->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="pricing_type" class="form-label">Tip <span class="text-danger">*</span></label>
                        <select class="form-select" id="pricing_type" name="type" required>
                            <option value="desi">Desi</option>
                            <option value="kg">KG</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pricing_min_value" class="form-label">Min Değer <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control" id="pricing_min_value" name="min_value" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pricing_max_value" class="form-label">Max Değer</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="pricing_max_value" name="max_value">
                                <small class="form-text text-muted">Boş bırakılırsa sınırsız</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pricing_price" class="form-label">Fiyat (₺) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control" id="pricing_price" name="price" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pricing_price_per_unit" class="form-label">Birim Başına Fiyat (₺)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="pricing_price_per_unit" name="price_per_unit">
                                <small class="form-text text-muted">Her ek desi/kg için</small>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="pricing_is_active" name="is_active" checked>
                            <label class="form-check-label" for="pricing_is_active">
                                Aktif
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Düzenle Fiyatlandırma Modal -->
<div class="modal fade" id="editPricingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Fiyatlandırma Düzenle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPricingForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_pricing_type" class="form-label">Tip <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_pricing_type" name="type" required>
                            <option value="desi">Desi</option>
                            <option value="kg">KG</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_pricing_min_value" class="form-label">Min Değer <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control" id="edit_pricing_min_value" name="min_value" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_pricing_max_value" class="form-label">Max Değer</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="edit_pricing_max_value" name="max_value">
                                <small class="form-text text-muted">Boş bırakılırsa sınırsız</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_pricing_price" class="form-label">Fiyat (₺) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control" id="edit_pricing_price" name="price" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_pricing_price_per_unit" class="form-label">Birim Başına Fiyat (₺)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="edit_pricing_price_per_unit" name="price_per_unit">
                                <small class="form-text text-muted">Her ek desi/kg için</small>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="edit_pricing_is_active" name="is_active">
                            <label class="form-check-label" for="edit_pricing_is_active">
                                Aktif
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Güncelle</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
function editPricing(id, type, minValue, maxValue, price, pricePerUnit) {
    document.getElementById('editPricingForm').action = '{{ route("admin.carriers.pricing.update", [$carrier->id, ":id"]) }}'.replace(':id', id);
    document.getElementById('edit_pricing_type').value = type;
    document.getElementById('edit_pricing_min_value').value = minValue;
    document.getElementById('edit_pricing_max_value').value = maxValue === null ? '' : maxValue;
    document.getElementById('edit_pricing_price').value = price;
    document.getElementById('edit_pricing_price_per_unit').value = pricePerUnit === null ? '' : pricePerUnit;
    
    const modal = new bootstrap.Modal(document.getElementById('editPricingModal'));
    modal.show();
}
</script>
@endsection

