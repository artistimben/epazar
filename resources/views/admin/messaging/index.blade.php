@extends('layouts.admin')

@section('title', 'Mesajlaşma')
@section('page-title', 'Mesajlaşma')
@section('page-subtitle', 'Müşteri mesajlaşma sistemini yönetin')

@section('content')
<!-- Messaging Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Konuşma</h6>
                        <h3 class="mb-0">{{ number_format($messagingStats['total_conversations']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-chat-dots display-4"></i>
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
                        <h6 class="card-title">Aktif Konuşma</h6>
                        <h3 class="mb-0">{{ $messagingStats['active_conversations'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-chat-square-text display-4"></i>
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
                        <h6 class="card-title">Okunmamış</h6>
                        <h3 class="mb-0">{{ $messagingStats['unread_messages'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-envelope display-4"></i>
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
                        <h3 class="mb-0">%{{ $messagingStats['customer_satisfaction'] }}</h3>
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
    <!-- Messaging Actions -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Hızlı İşlemler</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 mb-3">
                    <a href="{{ route('admin.messaging.conversations') }}" class="btn btn-primary">
                        <i class="bi bi-list-ul me-2"></i>Tüm Konuşmalar
                    </a>
                    <button class="btn btn-outline-success" onclick="startNewConversation()">
                        <i class="bi bi-plus-circle me-2"></i>Yeni Konuşma
                    </button>
                    <button class="btn btn-outline-info" onclick="viewAnalytics()">
                        <i class="bi bi-graph-up me-2"></i>Analitikler
                    </button>
                </div>
                
                <hr>
                
                <h6>Performans Metrikleri</h6>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-primary">{{ $messagingStats['avg_response_time'] }}</h6>
                            <small class="text-muted">Ort. Yanıt</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-success">{{ $messagingStats['resolved_conversations'] }}</h6>
                            <small class="text-muted">Çözülen</small>
                        </div>
                    </div>
                </div>
                
                <div class="row text-center mt-2">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-info">{{ $messagingStats['pending_conversations'] }}</h6>
                            <small class="text-muted">Bekleyen</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-warning">{{ $messagingStats['total_messages'] }}</h6>
                            <small class="text-muted">Toplam Mesaj</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Conversations -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Son Konuşmalar</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshConversations()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="filterConversations()">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($recentConversations->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentConversations as $conversation)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @if($conversation['unread_count'] > 0)
                                        <span class="badge bg-primary rounded-pill">{{ $conversation['unread_count'] }}</span>
                                    @else
                                        <div class="bg-secondary rounded-circle" style="width: 20px; height: 20px;"></div>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-1">
                                        {{ $conversation['customer_name'] }}
                                        @if($conversation['status'] === 'active')
                                            <span class="badge bg-success small">Aktif</span>
                                        @elseif($conversation['status'] === 'pending')
                                            <span class="badge bg-warning small">Beklemede</span>
                                        @else
                                            <span class="badge bg-secondary small">Çözüldü</span>
                                        @endif
                                    </h6>
                                    <p class="mb-1 text-muted">{{ $conversation['subject'] }}</p>
                                    <small class="text-muted">{{ Str::limit($conversation['last_message'], 50) }}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="small text-muted">
                                    {{ $conversation['last_message_time']->format('d.m H:i') }}
                                </div>
                                @if($conversation['assigned_agent'])
                                    <div class="small">
                                        <span class="badge bg-info">{{ $conversation['assigned_agent'] }}</span>
                                    </div>
                                @endif
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewConversation({{ $conversation['id'] }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if($conversation['status'] === 'pending')
                                        <button class="btn btn-sm btn-outline-success" onclick="assignConversation({{ $conversation['id'] }})">
                                            <i class="bi bi-person-plus"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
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

function filterConversations() {
    alert('Konuşma filtreleme özelliği açılacak...');
}

function startNewConversation() {
    alert('Yeni konuşma başlatma formu açılacak...');
}

function viewAnalytics() {
    alert('Mesajlaşma analitikleri görüntülenecek...');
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
</script>
@endsection

