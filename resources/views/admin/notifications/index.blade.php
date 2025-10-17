@extends('layouts.admin')

@section('title', 'Bildirim Yönetimi')
@section('page-title', 'Bildirim Yönetimi')
@section('page-subtitle', 'Sistem bildirimlerini yönetin ve gönderin')

@section('content')
<!-- Notification Statistics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Bildirim</h6>
                        <h3 class="mb-0">{{ number_format($notificationStats['total_notifications']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-bell display-4"></i>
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
                        <h6 class="card-title">Bugün Gönderilen</h6>
                        <h3 class="mb-0">{{ $notificationStats['sent_today'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-send display-4"></i>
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
                        <h6 class="card-title">Teslimat Oranı</h6>
                        <h3 class="mb-0">%{{ $notificationStats['delivery_rate'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-4"></i>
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
                        <h6 class="card-title">Açılma Oranı</h6>
                        <h3 class="mb-0">%{{ $notificationStats['open_rate'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-eye display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Send Notification -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Bildirim Gönder</h5>
            </div>
            <div class="card-body">
                <form id="notificationForm">
                    <div class="mb-3">
                        <label for="type" class="form-label">Bildirim Türü</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Tür seçin</option>
                            <option value="order">Sipariş Bildirimi</option>
                            <option value="campaign">Kampanya Duyurusu</option>
                            <option value="inventory">Stok Uyarısı</option>
                            <option value="system">Sistem Bildirimi</option>
                            <option value="custom">Özel Bildirim</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="recipient_type" class="form-label">Alıcı Türü</label>
                        <select class="form-select" id="recipient_type" name="recipient_type" required>
                            <option value="">Alıcı seçin</option>
                            <option value="all">Tüm Kullanıcılar</option>
                            <option value="customers">Sadece Müşteriler</option>
                            <option value="vendors">Sadece Satıcılar</option>
                            <option value="admins">Sadece Yöneticiler</option>
                            <option value="specific">Belirli Kullanıcılar</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Konu</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">İçerik</label>
                        <textarea class="form-control" id="content" name="content" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="send_immediately" name="send_immediately" checked>
                            <label class="form-check-label" for="send_immediately">
                                Hemen gönder
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="scheduleSection" style="display: none;">
                        <label for="scheduled_at" class="form-label">Zamanlanmış Gönderim</label>
                        <input type="datetime-local" class="form-control" id="scheduled_at" name="scheduled_at">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>Bildirim Gönder
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="testNotification()">
                            <i class="bi bi-bug me-2"></i>Test Gönder
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Recent Notifications -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Son Bildirimler</h5>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshNotifications()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="viewAnalytics()">
                        <i class="bi bi-graph-up"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($recentNotifications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Bildirim</th>
                                    <th>Tür</th>
                                    <th>Alıcı</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                    <th>Performans</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentNotifications as $notification)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $notification['title'] }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        @if($notification['type'] === 'order')
                                            <span class="badge bg-primary">Sipariş</span>
                                        @elseif($notification['type'] === 'campaign')
                                            <span class="badge bg-success">Kampanya</span>
                                        @elseif($notification['type'] === 'inventory')
                                            <span class="badge bg-warning">Stok</span>
                                        @elseif($notification['type'] === 'system')
                                            <span class="badge bg-info">Sistem</span>
                                        @else
                                            <span class="badge bg-secondary">Özel</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            {{ $notification['recipient'] }}
                                            <br><small class="text-muted">{{ $notification['recipient_email'] }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($notification['status'] === 'sent')
                                            <span class="badge bg-success">Gönderildi</span>
                                        @elseif($notification['status'] === 'pending')
                                            <span class="badge bg-warning">Beklemede</span>
                                        @else
                                            <span class="badge bg-danger">Hatalı</span>
                                        @endif
                                        <br><small class="text-muted">{{ ucfirst($notification['delivery_status']) }}</small>
                                    </td>
                                    <td>
                                        @if($notification['sent_at'])
                                            <div>
                                                {{ $notification['sent_at']->format('d.m.Y') }}
                                                <br><small class="text-muted">{{ $notification['sent_at']->format('H:i') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div class="d-flex justify-content-between">
                                                <span>Açıldı:</span>
                                                <span class="{{ $notification['opened'] ? 'text-success' : 'text-muted' }}">
                                                    {{ $notification['opened'] ? '✓' : '✗' }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Tıklandı:</span>
                                                <span class="{{ $notification['clicked'] ? 'text-success' : 'text-muted' }}">
                                                    {{ $notification['clicked'] ? '✓' : '✗' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-info" onclick="viewNotificationDetails({{ $notification['id'] }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="resendNotification({{ $notification['id'] }})">
                                                <i class="bi bi-arrow-repeat"></i>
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
                        <i class="bi bi-bell display-1 text-muted"></i>
                        <h5 class="mt-3">Bildirim bulunmuyor</h5>
                        <p class="text-muted">Henüz sistem bildirimi gönderilmemiş.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Templates Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Bildirim Şablonları</h5>
            </div>
            <div class="card-body">
                @if($notificationTemplates->count() > 0)
                    <div class="row">
                        @foreach($notificationTemplates as $template)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $template['name'] }}</h6>
                                    <p class="card-text small text-muted">{{ $template['subject'] }}</p>
                                    <div class="mb-2">
                                        @if($template['active'])
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Pasif</span>
                                        @endif
                                    </div>
                                    <div class="small">
                                        <strong>Değişkenler:</strong>
                                        <br>{{ implode(', ', $template['variables']) }}
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-sm btn-outline-primary" onclick="useTemplate({{ $template['id'] }})">
                                        <i class="bi bi-check"></i> Kullan
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="editTemplate({{ $template['id'] }})">
                                        <i class="bi bi-pencil"></i> Düzenle
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-file-text display-1 text-muted"></i>
                        <h6 class="mt-3">Şablon bulunmuyor</h6>
                        <p class="text-muted small">Henüz bildirim şablonu oluşturulmamış.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('send_immediately').addEventListener('change', function() {
    const scheduleSection = document.getElementById('scheduleSection');
    if (this.checked) {
        scheduleSection.style.display = 'none';
    } else {
        scheduleSection.style.display = 'block';
    }
});

document.getElementById('notificationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const sendImmediately = formData.get('send_immediately') === 'on';
    
    const requestData = {
        type: formData.get('type'),
        recipient_type: formData.get('recipient_type'),
        subject: formData.get('subject'),
        content: formData.get('content'),
        send_immediately: sendImmediately,
        scheduled_at: sendImmediately ? null : formData.get('scheduled_at')
    };
    
    fetch('/admin/notifications/send', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Bildirim gönderim işlemi başlatıldı!\n\nTahmini alıcı: ${data.estimated_recipients}\nGönderim zamanı: ${data.scheduled_time}`);
            this.reset();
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

function testNotification() {
    const testEmail = prompt('Test e-postası girin:');
    const subject = document.getElementById('subject').value;
    const content = document.getElementById('content').value;
    
    if (testEmail && subject && content) {
        fetch('/admin/notifications/test', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                test_email: testEmail,
                subject: subject,
                content: content
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Test bildirimi başarıyla gönderildi!\n\nGönderilen: ${data.sent_to}`);
            } else {
                alert('Hata: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu');
        });
    } else {
        alert('Test için e-posta, konu ve içerik alanlarını doldurun!');
    }
}

function refreshNotifications() {
    location.reload();
}

function viewAnalytics() {
    fetch('/admin/notifications/stats')
        .then(response => response.json())
        .then(data => {
            let message = 'Bildirim İstatistikleri:\n\n';
            message += `Bugün: ${data.today.sent} gönderildi, ${data.today.opened} açıldı\n`;
            message += `Bu Hafta: ${data.this_week.sent} gönderildi, ${data.this_week.opened} açıldı\n`;
            message += `Bu Ay: ${data.this_month.sent} gönderildi, ${data.this_month.opened} açıldı\n\n`;
            message += `Toplam Başarısız: ${data.this_month.failed}`;
            alert(message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('İstatistikler yüklenirken bir hata oluştu');
        });
}

function viewNotificationDetails(id) {
    alert('Bildirim detayları görüntülenecek. ID: ' + id);
}

function resendNotification(id) {
    if (confirm('Bu bildirimi tekrar göndermek istediğinizden emin misiniz?')) {
        alert('Bildirim tekrar gönderildi! ID: ' + id);
    }
}

function useTemplate(id) {
    fetch('/admin/notifications/templates')
        .then(response => response.json())
        .then(data => {
            const template = data.find(t => t.id === id);
            if (template) {
                document.getElementById('subject').value = template.subject;
                document.getElementById('content').value = template.content;
                alert('Şablon form alanlarına yüklendi!');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Şablon yüklenirken bir hata oluştu');
        });
}

function editTemplate(id) {
    alert('Şablon düzenleme formu açılacak. ID: ' + id);
}
</script>
@endsection

