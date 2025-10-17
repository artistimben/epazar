@extends('layouts.admin')

@section('title', 'Ticket Detayı - ' . $ticket['ticket_number'])
@section('page-title', 'Ticket Detayı')
@section('page-subtitle', $ticket['ticket_number'] . ' - ' . $ticket['subject'])

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Konuşma Geçmişi</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshMessages()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="addNote()">
                        <i class="bi bi-sticky"></i>
                    </button>
                </div>
            </div>
            <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                @if($messages->count() > 0)
                    @foreach($messages as $message)
                    <div class="d-flex mb-3 {{ $message['sender_type'] === 'customer' ? 'justify-content-end' : 'justify-content-start' }}">
                        <div class="card {{ $message['sender_type'] === 'customer' ? 'bg-primary text-white' : 'bg-light' }}" style="max-width: 70%;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>{{ $message['sender_name'] }}</strong>
                                    <small class="text-muted">{{ $message['created_at']->format('d.m.Y H:i') }}</small>
                                </div>
                                <div class="message-content">
                                    {{ nl2br($message['message']) }}
                                </div>
                                @if(!empty($message['attachments']))
                                    <div class="mt-2">
                                        <small class="text-muted">Ekler:</small>
                                        @foreach($message['attachments'] as $attachment)
                                            <a href="#" class="btn btn-sm btn-outline-secondary ms-1">
                                                <i class="bi bi-paperclip"></i> {{ $attachment['name'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-chat-dots display-1 text-muted"></i>
                        <h6 class="mt-3">Mesaj bulunmuyor</h6>
                        <p class="text-muted small">Bu ticket için henüz mesaj yok.</p>
                    </div>
                @endif
            </div>
            <div class="card-footer">
                <form id="replyForm">
                    <input type="hidden" name="ticket_id" value="{{ $ticket['id'] }}">
                    <div class="mb-3">
                        <label for="reply_message" class="form-label">Yanıt</label>
                        <textarea class="form-control" id="reply_message" name="message" rows="4" placeholder="Müşteriye yanıtınızı yazın..." required></textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div>
                            <select name="status" class="form-select form-select-sm" style="width: auto;">
                                <option value="open">Açık</option>
                                <option value="pending">Beklemede</option>
                                <option value="closed">Kapalı</option>
                            </select>
                        </div>
                        <div>
                            <button type="button" class="btn btn-outline-secondary me-2" onclick="addAttachment()">
                                <i class="bi bi-paperclip"></i> Ekle
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Yanıt Gönder
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Ticket Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Ticket Bilgileri</h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-5"><strong>Ticket No:</strong></div>
                    <div class="col-7"><code>{{ $ticket['ticket_number'] }}</code></div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Müşteri:</strong></div>
                    <div class="col-7">{{ $ticket['customer_name'] }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>E-posta:</strong></div>
                    <div class="col-7">{{ $ticket['customer_email'] }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Öncelik:</strong></div>
                    <div class="col-7">
                        @if($ticket['priority'] === 'critical')
                            <span class="badge bg-danger">Kritik</span>
                        @elseif($ticket['priority'] === 'high')
                            <span class="badge bg-warning">Yüksek</span>
                        @elseif($ticket['priority'] === 'medium')
                            <span class="badge bg-info">Orta</span>
                        @else
                            <span class="badge bg-secondary">Düşük</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Durum:</strong></div>
                    <div class="col-7">
                        @if($ticket['status'] === 'open')
                            <span class="badge bg-success">Açık</span>
                        @elseif($ticket['status'] === 'pending')
                            <span class="badge bg-warning">Beklemede</span>
                        @else
                            <span class="badge bg-secondary">Kapalı</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Kategori:</strong></div>
                    <div class="col-7">{{ ucfirst($ticket['category']) }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Oluşturulma:</strong></div>
                    <div class="col-7">{{ $ticket['created_at']->format('d.m.Y H:i') }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-5"><strong>Atanan:</strong></div>
                    <div class="col-7">
                        @if($ticket['assigned_to'])
                            <span class="badge bg-primary">{{ $ticket['assigned_to'] }}</span>
                        @else
                            <span class="text-muted">Atanmamış</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Hızlı İşlemler</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="assignTicket()">
                        <i class="bi bi-person-plus me-2"></i>Ticket Ata
                    </button>
                    <button class="btn btn-outline-success" onclick="closeTicket()">
                        <i class="bi bi-check me-2"></i>Ticket Kapat
                    </button>
                    <button class="btn btn-outline-info" onclick="escalateTicket()">
                        <i class="bi bi-arrow-up me-2"></i>Üst Seviyeye Çıkar
                    </button>
                    <button class="btn btn-outline-warning" onclick="addInternalNote()">
                        <i class="bi bi-sticky me-2"></i>İç Not Ekle
                    </button>
                    <button class="btn btn-outline-secondary" onclick="viewCustomerHistory()">
                        <i class="bi bi-clock-history me-2"></i>Müşteri Geçmişi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('replyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(`/admin/customer-support/reply/{{ $ticket['id'] }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            message: formData.get('message'),
            status: formData.get('status')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Yanıt başarıyla gönderildi!');
            location.reload();
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
});

function refreshMessages() {
    location.reload();
}

function addNote() {
    alert('İç not ekleme formu açılacak...');
}

function addAttachment() {
    alert('Ek dosya yükleme formu açılacak...');
}

function assignTicket() {
    const agentId = prompt('Atanacak temsilci ID\'sini girin:');
    if (agentId) {
        fetch(`/admin/customer-support/assign/{{ $ticket['id'] }}`, {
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

function closeTicket() {
    if (confirm('Bu ticket\'ı kapatmak istediğinizden emin misiniz?')) {
        fetch(`/admin/customer-support/status/{{ $ticket['id'] }}`, {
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

function escalateTicket() {
    if (confirm('Bu ticket\'ı üst seviyeye çıkarmak istediğinizden emin misiniz?')) {
        alert('Ticket üst seviyeye çıkarıldı!');
    }
}

function addInternalNote() {
    alert('İç not ekleme formu açılacak...');
}

function viewCustomerHistory() {
    alert('Müşteri geçmişi görüntülenecek...');
}
</script>
@endsection

