@extends('layouts.admin')

@section('title', 'Mesajlaşma Konuşmaları')
@section('page-title', 'Mesajlaşma Konuşmaları')
@section('page-subtitle', 'Tüm müşteri mesajlaşma konuşmalarını yönetin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Mesajlaşma Konuşmaları</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshConversations()">
                        <i class="bi bi-arrow-clockwise"></i> Yenile
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="exportConversations()">
                        <i class="bi bi-download"></i> Dışa Aktar
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="bulkActions()">
                        <i class="bi bi-check2-square"></i> Toplu İşlem
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($conversations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                    </th>
                                    <th>Müşteri</th>
                                    <th>Konu</th>
                                    <th>Durum</th>
                                    <th>Öncelik</th>
                                    <th>Atanan</th>
                                    <th>Mesaj</th>
                                    <th>Son Mesaj</th>
                                    <th>Memnuniyet</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($conversations as $conversation)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="conversation-checkbox" value="{{ $conversation['id'] }}">
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $conversation['customer_name'] }}</strong>
                                            @if($conversation['unread_count'] > 0)
                                                <span class="badge bg-primary ms-1">{{ $conversation['unread_count'] }}</span>
                                            @endif
                                            <br><small class="text-muted">{{ $conversation['customer_email'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $conversation['subject'] }}
                                            <br><small class="text-muted">{{ $conversation['messages_count'] }} mesaj</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($conversation['status'] === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($conversation['status'] === 'pending')
                                            <span class="badge bg-warning">Beklemede</span>
                                        @else
                                            <span class="badge bg-secondary">Çözüldü</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($conversation['priority'] === 'high')
                                            <span class="badge bg-danger">Yüksek</span>
                                        @elseif($conversation['priority'] === 'medium')
                                            <span class="badge bg-warning">Orta</span>
                                        @else
                                            <span class="badge bg-secondary">Düşük</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($conversation['assigned_agent'])
                                            <span class="badge bg-primary">{{ $conversation['assigned_agent'] }}</span>
                                        @else
                                            <span class="text-muted">Atanmamış</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">{{ Str::limit($conversation['last_message'], 40) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $conversation['last_message_time']->format('d.m.Y') }}
                                            <br><small class="text-muted">{{ $conversation['last_message_time']->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($conversation['customer_satisfaction'])
                                            <div class="d-flex">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star{{ $i <= $conversation['customer_satisfaction'] ? '-fill text-warning' : ' text-muted' }}"></i>
                                                @endfor
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewConversation({{ $conversation['id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="assignConversation({{ $conversation['id'] }})">
                                                <i class="bi bi-person-plus"></i>
                                            </button>
                                            @if($conversation['status'] !== 'resolved')
                                                <button class="btn btn-sm btn-outline-success" onclick="resolveConversation({{ $conversation['id'] }})">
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
                        <i class="bi bi-chat-dots display-1 text-muted"></i>
                        <h5 class="mt-3">Konuşma bulunmuyor</h5>
                        <p class="text-muted">Henüz müşteri mesajlaşma konuşması oluşmamış.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function refreshConversations() {
    location.reload();
}

function exportConversations() {
    alert('Konuşmalar dışa aktarılacak...');
}

function bulkActions() {
    const selectedConversations = Array.from(document.querySelectorAll('.conversation-checkbox:checked')).map(cb => cb.value);
    if (selectedConversations.length === 0) {
        alert('Lütfen işlem yapmak istediğiniz konuşmaları seçin.');
        return;
    }
    
    const action = prompt(`Seçili ${selectedConversations.length} konuşma için işlem seçin:\n1. Toplu çöz\n2. Toplu ata\n3. Toplu arşivle\n\nNumara girin (1-3):`);
    
    if (action && ['1', '2', '3'].includes(action)) {
        const actions = ['resolve', 'assign', 'archive'];
        const selectedAction = actions[parseInt(action) - 1];
        
        if (confirm(`${selectedAction} işlemini ${selectedConversations.length} konuşma için gerçekleştirmek istediğinizden emin misiniz?`)) {
            alert(`${selectedAction} işlemi başlatıldı!`);
        }
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.conversation-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function viewConversation(id) {
    fetch(`/admin/messaging/conversation/${id}`)
        .then(response => response.json())
        .then(data => {
            let message = `Konuşma Detayları:\n\n`;
            message += `Müşteri: ${data.conversation.customer_name}\n`;
            message += `E-posta: ${data.conversation.customer_email}\n`;
            message += `Konu: ${data.conversation.subject}\n`;
            message += `Durum: ${data.conversation.status}\n`;
            message += `Atanan: ${data.conversation.assigned_agent || 'Atanmamış'}\n\n`;
            message += `Mesajlar (${data.messages.length}):\n`;
            data.messages.forEach((msg, index) => {
                message += `${index + 1}. ${msg.sender_name}: ${msg.message.substring(0, 50)}...\n`;
            });
            alert(message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Konuşma detayları yüklenirken bir hata oluştu');
        });
}

function assignConversation(id) {
    const agentId = prompt('Atanacak temsilci ID\'sini girin:');
    if (agentId) {
        fetch(`/admin/messaging/assign/${id}`, {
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
                alert('Konuşma başarıyla atandı!');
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

function resolveConversation(id) {
    if (confirm('Bu konuşmayı çözüldü olarak işaretlemek istediğinizden emin misiniz?')) {
        fetch(`/admin/messaging/resolve/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Konuşma başarıyla çözüldü olarak işaretlendi!');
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

