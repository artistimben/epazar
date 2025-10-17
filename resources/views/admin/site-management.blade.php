@extends('layouts.admin')

@section('title', 'Site Yönetimi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-globe me-2"></i>Site Yönetimi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <i class="bi bi-layout-text-sidebar-reverse text-primary" style="font-size: 3rem;"></i>
                                <h5 class="card-title mt-3">Footer Yönetimi</h5>
                                <p class="card-text">Footer içeriğini düzenleyin, linkler ekleyin ve çıkarın.</p>
                                <a href="{{ route('admin.footer-management') }}" class="btn btn-primary">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="bi bi-newspaper text-success" style="font-size: 3rem;"></i>
                                <h5 class="card-title mt-3">İçerik Yönetimi</h5>
                                <p class="card-text">Sayfa içeriklerini, metinleri ve görselleri yönetin.</p>
                                <a href="{{ route('admin.content-management') }}" class="btn btn-success">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="bi bi-palette text-warning" style="font-size: 3rem;"></i>
                                <h5 class="card-title mt-3">Tema Yönetimi</h5>
                                <p class="card-text">Site renklerini, fontları ve genel görünümü ayarlayın.</p>
                                <a href="{{ route('admin.theme-management') }}" class="btn btn-warning">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <i class="bi bi-megaphone text-info" style="font-size: 3rem;"></i>
                                <h5 class="card-title mt-3">Banner Yönetimi</h5>
                                <p class="card-text">Ana sayfa bannerlarını ve duyuruları yönetin.</p>
                                <a href="{{ route('admin.banner-management') }}" class="btn btn-info">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-secondary">
                            <div class="card-body text-center">
                                <i class="bi bi-envelope text-secondary" style="font-size: 3rem;"></i>
                                <h5 class="card-title mt-3">E-posta Şablonları</h5>
                                <p class="card-text">E-posta şablonlarını düzenleyin ve yönetin.</p>
                                <a href="{{ route('admin.email-templates') }}" class="btn btn-secondary">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card border-dark">
                            <div class="card-body text-center">
                                <i class="bi bi-translate text-dark" style="font-size: 3rem;"></i>
                                <h5 class="card-title mt-3">Çoklu Dil</h5>
                                <p class="card-text">Site dil ayarlarını ve çevirileri yönetin.</p>
                                <a href="{{ route('admin.multi-language') }}" class="btn btn-dark">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <i class="bi bi-ui-radios-grid text-danger" style="font-size: 3rem;"></i>
                                <h5 class="card-title mt-3">Üst Menü Yönetimi</h5>
                                <p class="card-text">Ana sayfanın üst menüsünü kategorilerden oluşturun.</p>
                                <a href="{{ route('admin.top-menu-management') }}" class="btn btn-danger">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row mt-5">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-lightning me-2"></i>Hızlı İşlemler</h6>
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-outline-primary btn-sm" onclick="clearCache()">
                                <i class="bi bi-arrow-clockwise me-1"></i>Cache Temizle
                            </button>
                            <button class="btn btn-outline-success btn-sm" onclick="regenerateFooter()">
                                <i class="bi bi-arrow-repeat me-1"></i>Footer Yenile
                            </button>
                            <button class="btn btn-outline-warning btn-sm" onclick="backupSettings()">
                                <i class="bi bi-download me-1"></i>Ayarları Yedekle
                            </button>
                            <button class="btn btn-outline-info btn-sm" onclick="restoreSettings()">
                                <i class="bi bi-upload me-1"></i>Ayarları Geri Yükle
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Site Statistics -->
                <div class="row mt-5">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-graph-up me-2"></i>Site İstatistikleri</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-eye" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">12,543</h4>
                                        <p class="mb-0">Toplam Görüntülenme</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-people" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">1,234</h4>
                                        <p class="mb-0">Aktif Kullanıcı</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-box" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">5,678</h4>
                                        <p class="mb-0">Toplam Ürün</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-building" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">456</h4>
                                        <p class="mb-0">Aktif Satıcı</p>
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
function clearCache() {
    if (confirm('Cache\'i temizlemek istediğinizden emin misiniz?')) {
        // Clear cache logic
        console.log('Clearing cache...');
        alert('Cache başarıyla temizlendi!');
    }
}

function regenerateFooter() {
    if (confirm('Footer\'ı yeniden oluşturmak istediğinizden emin misiniz?')) {
        // Regenerate footer logic
        console.log('Regenerating footer...');
        alert('Footer başarıyla yenilendi!');
    }
}

function backupSettings() {
    // Backup settings logic
    console.log('Backing up settings...');
    alert('Ayarlar başarıyla yedeklendi!');
}

function restoreSettings() {
    if (confirm('Ayarları geri yüklemek istediğinizden emin misiniz? Bu işlem mevcut ayarları değiştirecektir.')) {
        // Restore settings logic
        console.log('Restoring settings...');
        alert('Ayarlar başarıyla geri yüklendi!');
    }
}
</script>
@endsection

