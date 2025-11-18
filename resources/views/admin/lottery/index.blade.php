@extends('layouts.admin')

@section('title', 'Çekiliş Yönetimi')
@section('page-title', 'Çekiliş Yönetimi')
@section('page-description', 'Tüm çekiliş kampanyalarını görüntüleyin ve yönetin')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Toplam Çekiliş</div>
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
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Yaklaşan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['upcoming'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Tamamlanan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Çekiliş Kampanyaları</h6>
            <a href="{{ route('admin.lottery.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Yeni Çekiliş
            </a>
        </div>
        <div class="card-body">
            <!-- Search and Filter Form -->
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Başlık veya açıklama ara..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Tüm Durumlar</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Beklemede</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Ara
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.lottery.index') }}" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i>Sıfırla
                    </a>
                </div>
            </form>

            <!-- Campaigns Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Başlık</th>
                            <th>Ödül</th>
                            <th>Biletler</th>
                            <th>Min. Alışveriş</th>
                            <th>Başlangıç</th>
                            <th>Bitiş</th>
                            <th>Çekiliş Tarihi</th>
                            <th>Durum</th>
                            <th>Aktif</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campaigns as $campaign)
                        <tr>
                            <td>{{ $campaign->id }}</td>
                            <td>{{ $campaign->title }}</td>
                            <td>{{ $campaign->prize }}</td>
                            <td>{{ $campaign->tickets_used }} / {{ $campaign->total_tickets }}</td>
                            <td>₺{{ number_format($campaign->min_purchase, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($campaign->starts_at)->format('d.m.Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($campaign->ends_at)->format('d.m.Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($campaign->draw_date)->format('d.m.Y') }}</td>
                            <td>
                                @switch($campaign->status)
                                    @case('pending')
                                        <span class="badge bg-secondary">Beklemede</span>
                                        @break
                                    @case('active')
                                        <span class="badge bg-success">Aktif</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-primary">Tamamlandı</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">İptal</span>
                                        @break
                                @endswitch
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input toggle-status" type="checkbox" 
                                           data-id="{{ $campaign->id }}" 
                                           {{ $campaign->is_active ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.lottery.entries', $campaign->id) }}" class="btn btn-info" title="Katılımcılar">
                                        <i class="bi bi-people"></i>
                                    </a>
                                    @if($campaign->status === 'active')
                                    <button class="btn btn-success draw-lottery" data-id="{{ $campaign->id }}" title="Çekiliş Yap">
                                        <i class="bi bi-shuffle"></i>
                                    </button>
                                    @endif
                                    <a href="{{ route('admin.lottery.edit', $campaign->id) }}" class="btn btn-warning" title="Düzenle">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-danger delete-campaign" data-id="{{ $campaign->id }}" title="Sil">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Henüz çekiliş kampanyası bulunmuyor</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $campaigns->links() }}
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
            fetch(`/admin/lottery/${id}/toggle`, {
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

    // Delete campaign
    document.querySelectorAll('.delete-campaign').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Bu çekiliş kampanyasını silmek istediğinizden emin misiniz?')) return;
            
            const id = this.dataset.id;
            fetch(`/admin/lottery/${id}`, {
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

    // Draw lottery
    document.querySelectorAll('.draw-lottery').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Çekilişi yapmak istediğinizden emin misiniz? Bu işlem geri alınamaz!')) return;
            
            const id = this.dataset.id;
            fetch(`/admin/lottery/${id}/draw`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Çekiliş tamamlandı! Kazanan: ' + (data.winner.ticket_number || 'ID: ' + data.winner.id));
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

