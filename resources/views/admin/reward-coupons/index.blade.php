@extends('layouts.admin')

@section('title', 'Ödül Kuponları')
@section('page-title', 'Ödül Kuponları')
@section('page-description', 'Ödül kuponlarını görüntüleyin ve yönetin')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Toplam Kupon</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Aktif</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kullanılmış</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['used'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Süresi Dolmuş</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['expired'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Coupons Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Ödül Kuponları</h6>
            <a href="{{ route('admin.reward-coupons.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Yeni Kupon
            </a>
        </div>
        <div class="card-body">
            <!-- Search and Filter Form -->
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Kupon kodu veya açıklama ara..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">Tüm Tipler</option>
                        <option value="percentage" {{ request('type') == 'percentage' ? 'selected' : '' }}>Yüzde</option>
                        <option value="fixed" {{ request('type') == 'fixed' ? 'selected' : '' }}>Sabit Tutar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="is_active" class="form-select">
                        <option value="">Tüm Durumlar</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Pasif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Ara
                    </button>
                    <a href="{{ route('admin.reward-coupons.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Sıfırla
                    </a>
                </div>
            </form>

            <!-- Coupons Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kod</th>
                            <th>Tip</th>
                            <th>Değer</th>
                            <th>Min. Alışveriş</th>
                            <th>Açıklama</th>
                            <th>Son Kullanma</th>
                            <th>Kullanım</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                        <tr>
                            <td>{{ $coupon->id }}</td>
                            <td><code>{{ $coupon->code }}</code></td>
                            <td>
                                @if($coupon->type === 'percentage')
                                    <span class="badge bg-info">Yüzde</span>
                                @else
                                    <span class="badge bg-success">Sabit</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->type === 'percentage')
                                    %{{ $coupon->value }}
                                @else
                                    ₺{{ number_format($coupon->value, 2) }}
                                @endif
                            </td>
                            <td>₺{{ number_format($coupon->min_purchase, 2) }}</td>
                            <td>{{ Str::limit($coupon->description, 50) }}</td>
                            <td>{{ \Carbon\Carbon::parse($coupon->expires_at)->format('d.m.Y') }}</td>
                            <td>
                                @if($coupon->usage_limit)
                                    {{ $coupon->times_used ?? 0 }} / {{ $coupon->usage_limit }}
                                @else
                                    {{ $coupon->times_used ?? 0 }} / ∞
                                @endif
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input toggle-status" type="checkbox" 
                                           data-id="{{ $coupon->id }}" 
                                           {{ $coupon->is_active ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.reward-coupons.usage', $coupon->id) }}" 
                                       class="btn btn-info" title="Kullanım Geçmişi">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                    <a href="{{ route('admin.reward-coupons.edit', $coupon->id) }}" 
                                       class="btn btn-warning" title="Düzenle">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-danger delete-coupon" 
                                            data-id="{{ $coupon->id }}" title="Sil">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Henüz ödül kuponu bulunmuyor</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $coupons->links() }}
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle status
    document.querySelectorAll('.toggle-status').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.dataset.id;
            fetch(`/admin/reward-coupons/${id}/toggle`, {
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
                } else {
                    alert('Hata: ' + data.error);
                    this.checked = !this.checked;
                }
            })
            .catch(error => {
                alert('Bir hata oluştu');
                this.checked = !this.checked;
            });
        });
    });

    // Delete coupon
    document.querySelectorAll('.delete-coupon').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Bu kuponu silmek istediğinizden emin misiniz?')) return;
            
            const id = this.dataset.id;
            fetch(`/admin/reward-coupons/${id}`, {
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
});
</script>
@endsection
@endsection

<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.text-xs { font-size: 0.7rem; }
.text-gray-800 { color: #5a5c69 !important; }
</style>

