@extends('layouts.admin')

@section('title', 'E-posta Pazarlama')
@section('page-title', 'E-posta Pazarlama')
@section('page-subtitle', 'E-posta kampanyalarını yönetin ve takip edin')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Abone</h6>
                        <h3 class="mb-0">{{ number_format($stats['total_subscribers']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people display-4"></i>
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
                        <h6 class="card-title">Açılma Oranı</h6>
                        <h3 class="mb-0">%{{ $stats['open_rate'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-envelope-open display-4"></i>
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
                        <h6 class="card-title">Tıklama Oranı</h6>
                        <h3 class="mb-0">%{{ $stats['click_rate'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-cursor display-4"></i>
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
                        <h6 class="card-title">Toplam Gönderilen</h6>
                        <h3 class="mb-0">{{ number_format($stats['sent_emails']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-send display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Email Stats -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Son Kampanyalar</h5>
            </div>
            <div class="card-body">
                @if($recentCampaigns->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kampanya</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th>Alıcı</th>
                                    <th>Açılma</th>
                                    <th>Tıklama</th>
                                    <th>Oranlar</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentCampaigns as $campaign)
                                <tr>
                                    <td>
                                        <strong>{{ $campaign['name'] }}</strong>
                                        <br><small class="text-muted">{{ $campaign['subject'] }}</small>
                                    </td>
                                    <td>
                                        @if($campaign['status'] === 'sent')
                                            <span class="badge bg-success">Gönderildi</span>
                                        @elseif($campaign['status'] === 'draft')
                                            <span class="badge bg-secondary">Taslak</span>
                                        @else
                                            <span class="badge bg-warning">Planlandı</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($campaign['sent_date'])
                                            {{ $campaign['sent_date']->format('d.m.Y H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($campaign['recipients']) }}</td>
                                    <td>{{ number_format($campaign['opened']) }}</td>
                                    <td>{{ number_format($campaign['clicked']) }}</td>
                                    <td>
                                        <div class="small">
                                            <div>Açılma: %{{ $campaign['open_rate'] }}</div>
                                            <div>Tıklama: %{{ $campaign['click_rate'] }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewCampaignDetails({{ $campaign['id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="viewCampaignAnalytics({{ $campaign['id'] }})">
                                                <i class="bi bi-graph-up"></i>
                                            </button>
                                            @if($campaign['status'] === 'draft')
                                                <button class="btn btn-sm btn-outline-success" onclick="sendCampaign({{ $campaign['id'] }})">
                                                    <i class="bi bi-send"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-envelope display-1 text-muted"></i>
                        <h6 class="mt-3">Kampanya bulunmuyor</h6>
                        <p class="text-muted small">E-posta kampanyaları burada görünecek.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Hızlı İşlemler</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.email-marketing.campaigns') }}" class="btn btn-outline-primary">
                        <i class="bi bi-envelope me-2"></i>Tüm Kampanyalar
                    </a>
                    <button class="btn btn-outline-success" onclick="createCampaign()">
                        <i class="bi bi-plus-circle me-2"></i>Yeni Kampanya
                    </button>
                    <button class="btn btn-outline-info" onclick="viewSubscribers()">
                        <i class="bi bi-people me-2"></i>Abone Listesi
                    </button>
                    <button class="btn btn-outline-warning" onclick="exportData()">
                        <i class="bi bi-download me-2"></i>Veri Dışa Aktar
                    </button>
                </div>
                
                <hr>
                
                <h6>Abone İstatistikleri</h6>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-success">{{ number_format($stats['active_subscribers']) }}</h6>
                            <small class="text-muted">Aktif</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-danger">{{ number_format($stats['unsubscribed']) }}</h6>
                            <small class="text-muted">Ayrılan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewCampaignDetails(id) {
    alert('Kampanya detayları görüntülenecek. ID: ' + id);
}

function viewCampaignAnalytics(id) {
    fetch(`/admin/email-marketing/analytics/${id}`)
        .then(response => response.json())
        .then(data => {
            alert(`Kampanya Analitikleri:\n\nGönderilen: ${data.campaign.recipients}\nAçılan: ${data.campaign.opened}\nTıklanan: ${data.campaign.clicked}\nAçılma Oranı: %${data.campaign.open_rate}\nTıklama Oranı: %${data.campaign.click_rate}`);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Analitik verileri yüklenirken bir hata oluştu');
        });
}

function sendCampaign(id) {
    if (confirm('Bu kampanyayı göndermek istediğinizden emin misiniz?')) {
        fetch(`/admin/email-marketing/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                campaign_id: id
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Kampanya başarıyla gönderildi!');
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

function createCampaign() {
    alert('Yeni kampanya oluşturma formu açılacak...');
}

function viewSubscribers() {
    alert('Abone listesi görüntülenecek...');
}

function exportData() {
    alert('E-posta pazarlama verileri dışa aktarılacak...');
}
</script>
@endsection

