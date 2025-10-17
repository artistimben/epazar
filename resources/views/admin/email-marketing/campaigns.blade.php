@extends('layouts.admin')

@section('title', 'E-posta Kampanyaları')
@section('page-title', 'E-posta Kampanyaları')
@section('page-subtitle', 'Tüm e-posta kampanyalarını yönetin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">E-posta Kampanyaları</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary" onclick="createCampaign()">
                        <i class="bi bi-plus-circle me-2"></i>Yeni Kampanya
                    </button>
                    <button class="btn btn-outline-info" onclick="viewSubscribers()">
                        <i class="bi bi-people me-2"></i>Abone Listesi
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($campaigns->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kampanya</th>
                                    <th>Tür</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th>Alıcı</th>
                                    <th>Performans</th>
                                    <th>Oranlar</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($campaigns as $campaign)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $campaign['name'] }}</strong>
                                            <br><small class="text-muted">{{ $campaign['subject'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $campaign['type'])) }}</span>
                                    </td>
                                    <td>
                                        @if($campaign['status'] === 'sent')
                                            <span class="badge bg-success">Gönderildi</span>
                                        @elseif($campaign['status'] === 'draft')
                                            <span class="badge bg-secondary">Taslak</span>
                                        @elseif($campaign['status'] === 'scheduled')
                                            <span class="badge bg-warning">Planlandı</span>
                                        @else
                                            <span class="badge bg-info">{{ ucfirst($campaign['status']) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($campaign['sent_date'])
                                            <div>
                                                <strong>{{ $campaign['sent_date']->format('d.m.Y') }}</strong>
                                                <br><small class="text-muted">{{ $campaign['sent_date']->format('H:i') }}</small>
                                            </div>
                                        @elseif($campaign['scheduled_date'])
                                            <div>
                                                <strong>{{ $campaign['scheduled_date']->format('d.m.Y') }}</strong>
                                                <br><small class="text-muted">{{ $campaign['scheduled_date']->format('H:i') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ number_format($campaign['recipients']) }}</strong>
                                            <br><small class="text-muted">Teslim: {{ number_format($campaign['delivered']) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div class="d-flex justify-content-between">
                                                <span>Açılan:</span>
                                                <span class="text-primary">{{ number_format($campaign['opened']) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Tıklanan:</span>
                                                <span class="text-info">{{ number_format($campaign['clicked']) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Bounce:</span>
                                                <span class="text-danger">{{ number_format($campaign['bounced']) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Ayrılan:</span>
                                                <span class="text-warning">{{ number_format($campaign['unsubscribed']) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div class="d-flex justify-content-between">
                                                <span>Açılma:</span>
                                                <span class="badge bg-{{ $campaign['open_rate'] >= 25 ? 'success' : ($campaign['open_rate'] >= 15 ? 'warning' : 'danger') }}">
                                                    %{{ $campaign['open_rate'] }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Tıklama:</span>
                                                <span class="badge bg-{{ $campaign['click_rate'] >= 5 ? 'success' : ($campaign['click_rate'] >= 3 ? 'warning' : 'danger') }}">
                                                    %{{ $campaign['click_rate'] }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Bounce:</span>
                                                <span class="badge bg-{{ $campaign['bounce_rate'] <= 2 ? 'success' : ($campaign['bounce_rate'] <= 5 ? 'warning' : 'danger') }}">
                                                    %{{ $campaign['bounce_rate'] }}
                                                </span>
                                            </div>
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
                                            @if($campaign['status'] === 'scheduled')
                                                <button class="btn btn-sm btn-outline-warning" onclick="cancelScheduledCampaign({{ $campaign['id'] }})">
                                                    <i class="bi bi-x-circle"></i>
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
                    <div class="text-center py-5">
                        <i class="bi bi-envelope display-1 text-muted"></i>
                        <h5 class="mt-3">E-posta kampanyası bulunmuyor</h5>
                        <p class="text-muted">İlk e-posta kampanyanızı oluşturmak için yukarıdaki butona tıklayın.</p>
                        <button class="btn btn-primary" onclick="createCampaign()">
                            <i class="bi bi-plus-circle me-2"></i>Kampanya Oluştur
                        </button>
                    </div>
                @endif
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
            let message = `Kampanya Analitikleri:\n\n`;
            message += `Gönderilen: ${data.campaign.recipients}\n`;
            message += `Teslim Edilen: ${data.campaign.delivered}\n`;
            message += `Açılan: ${data.campaign.opened}\n`;
            message += `Tıklanan: ${data.campaign.clicked}\n`;
            message += `Bounce: ${data.campaign.bounced}\n`;
            message += `Ayrılan: ${data.campaign.unsubscribed}\n\n`;
            message += `Açılma Oranı: %${data.campaign.open_rate}\n`;
            message += `Tıklama Oranı: %${data.campaign.click_rate}\n`;
            message += `Bounce Oranı: %${data.campaign.bounce_rate}\n`;
            message += `Ayrılma Oranı: %${data.campaign.unsubscribe_rate}`;
            
            alert(message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Analitik verileri yüklenirken bir hata oluştu');
        });
}

function sendCampaign(id) {
    if (confirm('Bu kampanyayı göndermek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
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

function cancelScheduledCampaign(id) {
    if (confirm('Bu planlanmış kampanyayı iptal etmek istediğinizden emin misiniz?')) {
        alert('Kampanya iptal edildi. ID: ' + id);
        location.reload();
    }
}

function createCampaign() {
    alert('Yeni kampanya oluşturma formu açılacak...');
}

function viewSubscribers() {
    alert('Abone listesi görüntülenecek...');
}
</script>
@endsection

