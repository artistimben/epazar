@extends('layouts.admin')

@section('title', 'Müşteri Hizmetleri')
@section('page-title', 'Müşteri Hizmetleri')
@section('page-subtitle', 'Müşteri destek taleplerini yönetin')

@section('content')
<!-- Support Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Ticket</h6>
                        <h3 class="mb-0">{{ number_format($supportStats['total_tickets']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-headset display-4"></i>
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
                        <h6 class="card-title">Açık Ticket</h6>
                        <h3 class="mb-0">{{ $supportStats['open_tickets'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-circle display-4"></i>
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
                        <h6 class="card-title">Çözülen</h6>
                        <h3 class="mb-0">{{ $supportStats['closed_tickets'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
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
                        <h6 class="card-title">Memnuniyet</h6>
                        <h3 class="mb-0">%{{ $supportStats['satisfaction_rate'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-star display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Support Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Hızlı İşlemler</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 mb-3">
                    <a href="{{ route('admin.customer-support.tickets') }}" class="btn btn-primary">
                        <i class="bi bi-list-ul me-2"></i>Tüm Ticketlar
                    </a>
                    <button class="btn btn-outline-success" onclick="createNewTicket()">
                        <i class="bi bi-plus-circle me-2"></i>Yeni Ticket
                    </button>
                    <button class="btn btn-outline-info" onclick="viewReports()">
                        <i class="bi bi-graph-up me-2"></i>Raporlar
                    </button>
                </div>
                
                <hr>
                
                <h6>Performans Metrikleri</h6>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-primary">{{ $supportStats['avg_response_time'] }}</h6>
                            <small class="text-muted">Ort. Yanıt</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-success">{{ $supportStats['first_response_time'] }}</h6>
                            <small class="text-muted">İlk Yanıt</small>
                        </div>
                    </div>
                </div>
                
                <div class="row text-center mt-2">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-info">%{{ $supportStats['resolution_rate'] }}</h6>
                            <small class="text-muted">Çözüm Oranı</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-warning">{{ $supportStats['pending_tickets'] }}</h6>
                            <small class="text-muted">Bekleyen</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Tickets -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Son Ticketlar</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshTickets()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="filterTickets()">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($recentTickets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Ticket No</th>
                                    <th>Müşteri</th>
                                    <th>Konu</th>
                                    <th>Öncelik</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTickets as $ticket)
                                <tr>
                                    <td>
                                        <code>{{ $ticket['ticket_number'] }}</code>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $ticket['customer_name'] }}</strong>
                                            <br><small class="text-muted">{{ $ticket['customer_email'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $ticket['subject'] }}
                                            <br><small class="text-muted">{{ ucfirst($ticket['category']) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($ticket['priority'] === 'critical')
                                            <span class="badge bg-danger">Kritik</span>
                                        @elseif($ticket['priority'] === 'high')
                                            <span class="badge bg-warning">Yüksek</span>
                                        @elseif($ticket['priority'] === 'medium')
                                            <span class="badge bg-info">Orta</span>
                                        @else
                                            <span class="badge bg-secondary">Düşük</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($ticket['status'] === 'open')
                                            <span class="badge bg-success">Açık</span>
                                        @elseif($ticket['status'] === 'pending')
                                            <span class="badge bg-warning">Beklemede</span>
                                        @else
                                            <span class="badge bg-secondary">Kapalı</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            {{ $ticket['created_at']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $ticket['created_at']->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.customer-support.showTicket', $ticket['id']) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-info" onclick="assignTicket({{ $ticket['id'] }})">
                                                <i class="bi bi-person-plus"></i>
                                            </button>
                                            @if($ticket['status'] !== 'closed')
                                                <button class="btn btn-sm btn-outline-success" onclick="closeTicket({{ $ticket['id'] }})">
                                                    <i class="bi bi-check"></i>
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
                        <i class="bi bi-headset display-1 text-muted"></i>
                        <h5 class="mt-3">Ticket bulunmuyor</h5>
                        <p class="text-muted">Henüz müşteri destek talebi oluşmamış.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function refreshTickets() {
    location.reload();
}

function filterTickets() {
    alert('Ticket filtreleme özelliği açılacak...');
}

function createNewTicket() {
    alert('Yeni ticket oluşturma formu açılacak...');
}

function viewReports() {
    alert('Destek raporları görüntülenecek...');
}

function assignTicket(id) {
    const agentId = prompt('Atanacak temsilci ID\'sini girin:');
    if (agentId) {
        fetch(`/admin/customer-support/assign/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                agent_id: agentId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Ticket başarıyla atandı!');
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

function closeTicket(id) {
    if (confirm('Bu ticket\'ı kapatmak istediğinizden emin misiniz?')) {
        fetch(`/admin/customer-support/status/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: 'closed'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Ticket başarıyla kapatıldı!');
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

