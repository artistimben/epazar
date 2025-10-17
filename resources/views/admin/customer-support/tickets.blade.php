@extends('layouts.admin')

@section('title', 'Destek Ticketları')
@section('page-title', 'Destek Ticketları')
@section('page-subtitle', 'Tüm müşteri destek taleplerini yönetin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Destek Ticketları</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshTickets()">
                        <i class="bi bi-arrow-clockwise"></i> Yenile
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="exportTickets()">
                        <i class="bi bi-download"></i> Dışa Aktar
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="bulkActions()">
                        <i class="bi bi-check2-square"></i> Toplu İşlem
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($tickets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                    </th>
                                    <th>Ticket No</th>
                                    <th>Müşteri</th>
                                    <th>Konu</th>
                                    <th>Öncelik</th>
                                    <th>Durum</th>
                                    <th>Atanan</th>
                                    <th>Mesaj</th>
                                    <th>Tarih</th>
                                    <th>Memnuniyet</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $ticket)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="ticket-checkbox" value="{{ $ticket['id'] }}">
                                    </td>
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
                                        @if($ticket['assigned_to'])
                                            <span class="badge bg-primary">{{ $ticket['assigned_to'] }}</span>
                                        @else
                                            <span class="text-muted">Atanmamış</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $ticket['messages_count'] }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $ticket['created_at']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $ticket['created_at']->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($ticket['customer_satisfaction'])
                                            <div class="d-flex">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star{{ $i <= $ticket['customer_satisfaction'] ? '-fill text-warning' : ' text-muted' }}"></i>
                                                @endfor
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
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

function exportTickets() {
    alert('Ticket\'lar dışa aktarılacak...');
}

function bulkActions() {
    const selectedTickets = Array.from(document.querySelectorAll('.ticket-checkbox:checked')).map(cb => cb.value);
    if (selectedTickets.length === 0) {
        alert('Lütfen işlem yapmak istediğiniz ticket\'ları seçin.');
        return;
    }
    
    const action = prompt(`Seçili ${selectedTickets.length} ticket için işlem seçin:\n1. Toplu kapat\n2. Toplu ata\n3. Toplu sil\n\nNumara girin (1-3):`);
    
    if (action && ['1', '2', '3'].includes(action)) {
        const actions = ['close', 'assign', 'delete'];
        const selectedAction = actions[parseInt(action) - 1];
        
        if (confirm(`${selectedAction} işlemini ${selectedTickets.length} ticket için gerçekleştirmek istediğinizden emin misiniz?`)) {
            alert(`${selectedAction} işlemi başlatıldı!`);
        }
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.ticket-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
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

