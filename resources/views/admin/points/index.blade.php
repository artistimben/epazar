@extends('layouts.admin')

@section('title', 'Puan Sistemi Yönetimi')
@section('page-title', 'Puan Sistemi')
@section('page-description', 'Müşteri puanlarını görüntüleyin ve yönetin')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Toplam Puan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_awarded']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Aktif Puan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_active']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kullanılan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_used']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Süresi Dolmuş</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_expired']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group">
                <a href="{{ route('admin.points.settings') }}" class="btn btn-primary">
                    <i class="bi bi-gear me-1"></i>Ayarlar
                </a>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#awardPointsModal">
                    <i class="bi bi-plus-circle me-1"></i>Puan Ver
                </button>
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deductPointsModal">
                    <i class="bi bi-dash-circle me-1"></i>Puan Düş
                </button>
                <a href="{{ route('admin.points.statistics') }}" class="btn btn-info">
                    <i class="bi bi-graph-up me-1"></i>İstatistikler
                </a>
            </div>
        </div>
    </div>

    <!-- Points Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Puan İşlemleri</h6>
        </div>
        <div class="card-body">
            <!-- Search and Filter Form -->
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Kullanıcı ara..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="source" class="form-select">
                        <option value="">Tüm Kaynaklar</option>
                        <option value="purchase" {{ request('source') == 'purchase' ? 'selected' : '' }}>Alışveriş</option>
                        <option value="bonus" {{ request('source') == 'bonus' ? 'selected' : '' }}>Bonus</option>
                        <option value="admin" {{ request('source') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="referral" {{ request('source') == 'referral' ? 'selected' : '' }}>Tavsiye</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="is_used" class="form-select">
                        <option value="">Tüm Durumlar</option>
                        <option value="0" {{ request('is_used') === '0' ? 'selected' : '' }}>Aktif</option>
                        <option value="1" {{ request('is_used') === '1' ? 'selected' : '' }}>Kullanılmış</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Ara
                    </button>
                    <a href="{{ route('admin.points.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Sıfırla
                    </a>
                </div>
            </form>

            <!-- Points Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kullanıcı</th>
                            <th>Puan</th>
                            <th>Kaynak</th>
                            <th>Açıklama</th>
                            <th>Durum</th>
                            <th>Son Kullanma</th>
                            <th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($points as $point)
                        <tr>
                            <td>{{ $point->id }}</td>
                            <td>
                                <div>{{ $point->user_name }}</div>
                                <small class="text-muted">{{ $point->user_email }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $point->points > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $point->points > 0 ? '+' : '' }}{{ $point->points }}
                                </span>
                            </td>
                            <td>
                                @switch($point->source)
                                    @case('purchase')
                                        <span class="badge bg-primary">Alışveriş</span>
                                        @break
                                    @case('bonus')
                                        <span class="badge bg-success">Bonus</span>
                                        @break
                                    @case('admin')
                                        <span class="badge bg-warning">Admin</span>
                                        @break
                                    @case('referral')
                                        <span class="badge bg-info">Tavsiye</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $point->source }}</span>
                                @endswitch
                            </td>
                            <td>{{ $point->description ?: '-' }}</td>
                            <td>
                                @if($point->is_used)
                                    <span class="badge bg-secondary">Kullanılmış</span>
                                @elseif($point->expires_at && \Carbon\Carbon::parse($point->expires_at)->isPast())
                                    <span class="badge bg-danger">Süresi Dolmuş</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </td>
                            <td>{{ $point->expires_at ? \Carbon\Carbon::parse($point->expires_at)->format('d.m.Y') : '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($point->created_at)->format('d.m.Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Henüz puan işlemi bulunmuyor</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $points->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Award Points Modal -->
<div class="modal fade" id="awardPointsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Puan Ver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="awardPointsForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kullanıcı ID</label>
                        <input type="number" class="form-control" name="user_id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Puan Miktarı</label>
                        <input type="number" class="form-control" name="points" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea class="form-control" name="description" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Son Kullanma Tarihi (Opsiyonel)</label>
                        <input type="date" class="form-control" name="expires_at">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-success">Puan Ver</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Deduct Points Modal -->
<div class="modal fade" id="deductPointsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Puan Düş</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="deductPointsForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kullanıcı ID</label>
                        <input type="number" class="form-control" name="user_id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Puan Miktarı</label>
                        <input type="number" class="form-control" name="points" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea class="form-control" name="description" rows="2" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-danger">Puan Düş</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Award points
    document.getElementById('awardPointsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('{{ route("admin.points.award") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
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

    // Deduct points
    document.getElementById('deductPointsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('{{ route("admin.points.deduct") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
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

