@extends('layouts.admin')

@section('title', 'Kampanya Yönetimi')
@section('page-title', 'Kampanya Yönetimi')
@section('page-subtitle', 'Pazarlama kampanyalarını yönetin ve takip edin')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Kampanya</h6>
                        <h3 class="mb-0">{{ $stats['total_campaigns'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-megaphone display-4"></i>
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
                        <h6 class="card-title">Aktif Kampanya</h6>
                        <h3 class="mb-0">{{ $stats['active_campaigns'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-play-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Bütçe</h6>
                        <h3 class="mb-0">₺{{ number_format($stats['total_budget'], 0) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cash-stack display-4"></i>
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
                        <h6 class="card-title">Harcanan</h6>
                        <h3 class="mb-0">₺{{ number_format($stats['total_spent'], 0) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-graph-up display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Kampanyalar</h5>
                <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Yeni Kampanya
                </a>
            </div>
            <div class="card-body">
                @if($campaigns->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kampanya Adı</th>
                                    <th>Tür</th>
                                    <th>Durum</th>
                                    <th>İndirim</th>
                                    <th>Tarih Aralığı</th>
                                    <th>Bütçe</th>
                                    <th>Performans</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($campaigns as $campaign)
                                <tr>
                                    <td>
                                        <strong>{{ $campaign['name'] }}</strong>
                                        <br><small class="text-muted">{{ $campaign['description'] }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($campaign['type']) }}</span>
                                    </td>
                                    <td>
                                        @if($campaign['status'] === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($campaign['status'] === 'scheduled')
                                            <span class="badge bg-warning">Planlandı</span>
                                        @else
                                            <span class="badge bg-secondary">Tamamlandı</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($campaign['discount_type'] === 'percentage')
                                            <strong>%{{ $campaign['discount_value'] }}</strong>
                                        @else
                                            <strong>₺{{ number_format($campaign['discount_value'], 2) }}</strong>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $campaign['start_date']->format('d.m.Y') }}</small>
                                        <br><small class="text-muted">{{ $campaign['end_date']->format('d.m.Y') }}</small>
                                    </td>
                                    <td>
                                        <strong>₺{{ number_format($campaign['budget'], 2) }}</strong>
                                        <br><small class="text-muted">Harcanan: ₺{{ number_format($campaign['spent'], 2) }}</small>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div class="d-flex justify-content-between">
                                                <span>Gösterim:</span>
                                                <span>{{ number_format($campaign['impressions']) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Tıklama:</span>
                                                <span>{{ number_format($campaign['clicks']) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Dönüşüm:</span>
                                                <span>{{ number_format($campaign['conversions']) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.campaigns.edit', $campaign['id']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-info" onclick="viewCampaignAnalytics({{ $campaign['id'] }})">
                                                <i class="bi bi-graph-up"></i>
                                            </button>
                                            @if($campaign['status'] !== 'completed')
                                                <button class="btn btn-sm btn-outline-{{ $campaign['status'] === 'active' ? 'warning' : 'success' }}" 
                                                        onclick="toggleCampaignStatus({{ $campaign['id'] }}, '{{ $campaign['status'] }}')">
                                                    <i class="bi bi-{{ $campaign['status'] === 'active' ? 'pause' : 'play' }}"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteCampaign({{ $campaign['id'] }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-megaphone display-1 text-muted"></i>
                        <h5 class="mt-3">Kampanya bulunmuyor</h5>
                        <p class="text-muted">İlk kampanyanızı oluşturmak için yukarıdaki butona tıklayın.</p>
                        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Kampanya Oluştur
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewCampaignAnalytics(id) {
    alert('Kampanya analitikleri görüntülenecek. ID: ' + id);
}

function toggleCampaignStatus(id, currentStatus) {
    const action = currentStatus === 'active' ? 'durdurmak' : 'başlatmak';
    if (confirm(`Bu kampanyayı ${action} istediğinizden emin misiniz?`)) {
        fetch(`/admin/campaigns/${id}/toggle-status`, {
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

function deleteCampaign(id) {
    if (confirm('Bu kampanyayı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
        fetch(`/admin/campaigns/${id}`, {
            method: 'DELETE',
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
</script>
@endsection

