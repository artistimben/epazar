@extends('layouts.admin')

@section('title', 'E-posta Şablonları')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>E-posta Şablonları</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-person-plus me-2"></i>Kayıt E-postaları</h6>
                                <p class="card-text">Kullanıcı kayıt onayı ve hoş geldin e-postalarını yönetin.</p>
                                <button class="btn btn-primary btn-sm" onclick="manageRegistrationEmails()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-cart-check me-2"></i>Sipariş E-postaları</h6>
                                <p class="card-text">Sipariş onayı, kargo ve teslimat e-postalarını yönetin.</p>
                                <button class="btn btn-success btn-sm" onclick="manageOrderEmails()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-shield-check me-2"></i>Güvenlik E-postaları</h6>
                                <p class="card-text">Şifre sıfırlama ve güvenlik uyarı e-postalarını yönetin.</p>
                                <button class="btn btn-warning btn-sm" onclick="manageSecurityEmails()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-megaphone me-2"></i>Pazarlama E-postaları</h6>
                                <p class="card-text">Kampanya, indirim ve pazarlama e-postalarını yönetin.</p>
                                <button class="btn btn-info btn-sm" onclick="manageMarketingEmails()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Mevcut Şablonlar -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-list me-2"></i>Mevcut E-posta Şablonları</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Şablon Adı</th>
                                        <th>Kategori</th>
                                        <th>Konu</th>
                                        <th>Durum</th>
                                        <th>Son Güncelleme</th>
                                        <th>İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Hoş Geldin E-postası</strong></td>
                                        <td><span class="badge bg-primary">Kayıt</span></td>
                                        <td>Boztech'e Hoş Geldiniz!</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                        <td>10.10.2025</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editTemplate('welcome')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="previewTemplate('welcome')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Sipariş Onayı</strong></td>
                                        <td><span class="badge bg-success">Sipariş</span></td>
                                        <td>Siparişiniz Onaylandı</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                        <td>09.10.2025</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editTemplate('order-confirmation')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="previewTemplate('order-confirmation')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Şifre Sıfırlama</strong></td>
                                        <td><span class="badge bg-warning">Güvenlik</span></td>
                                        <td>Şifrenizi Sıfırlayın</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                        <td>08.10.2025</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editTemplate('password-reset')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="previewTemplate('password-reset')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kampanya Duyurusu</strong></td>
                                        <td><span class="badge bg-info">Pazarlama</span></td>
                                        <td>Özel İndirim Fırsatı!</td>
                                        <td><span class="badge bg-warning">Beklemede</span></td>
                                        <td>07.10.2025</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editTemplate('campaign')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="previewTemplate('campaign')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- E-posta İstatistikleri -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-graph-up me-2"></i>E-posta İstatistikleri</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-envelope" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">1,245</h4>
                                        <p class="mb-0">Gönderilen E-posta</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-envelope-check" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">1,198</h4>
                                        <p class="mb-0">Teslim Edilen</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-envelope-open" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">856</h4>
                                        <p class="mb-0">Açılan E-posta</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-cursor" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">234</h4>
                                        <p class="mb-0">Tıklanan Link</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function manageRegistrationEmails() {
    alert('Kayıt e-posta yönetimi yakında aktif olacak!');
}

function manageOrderEmails() {
    alert('Sipariş e-posta yönetimi yakında aktif olacak!');
}

function manageSecurityEmails() {
    alert('Güvenlik e-posta yönetimi yakında aktif olacak!');
}

function manageMarketingEmails() {
    alert('Pazarlama e-posta yönetimi yakında aktif olacak!');
}

function editTemplate(templateId) {
    alert('Şablon düzenleme (ID: ' + templateId + ') yakında aktif olacak!');
}

function previewTemplate(templateId) {
    alert('Şablon önizleme (ID: ' + templateId + ') yakında aktif olacak!');
}
</script>
@endsection

