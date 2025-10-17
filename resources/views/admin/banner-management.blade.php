@extends('layouts.admin')

@section('title', 'Banner Yönetimi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-megaphone me-2"></i>Banner Yönetimi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-image me-2"></i>Banner Yönetimi</h6>
                                <p class="card-text">Sayfa bannerları ve duyuru görsellerini yönetin.</p>
                                <button class="btn btn-info btn-sm" onclick="manageBanners()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-bullhorn me-2"></i>Duyurular</h6>
                                <p class="card-text">Site genelinde gösterilecek duyuruları yönetin.</p>
                                <button class="btn btn-success btn-sm" onclick="manageAnnouncements()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-tags me-2"></i>Kampanya Bannerları</h6>
                                <p class="card-text">Özel kampanya ve indirim bannerlarını yönetin.</p>
                                <button class="btn btn-warning btn-sm" onclick="manageCampaignBanners()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-calendar-event me-2"></i>Zamanlanmış İçerik</h6>
                                <p class="card-text">Belirli tarihlerde gösterilecek bannerları yönetin.</p>
                                <button class="btn btn-primary btn-sm" onclick="manageScheduledContent()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function manageBanners() {
    alert('Banner yönetimi yakında aktif olacak!');
}

function manageAnnouncements() {
    alert('Duyuru yönetimi yakında aktif olacak!');
}

function manageCampaignBanners() {
    alert('Kampanya banner yönetimi yakında aktif olacak!');
}

function manageScheduledContent() {
    alert('Zamanlanmış içerik yönetimi yakında aktif olacak!');
}
</script>
@endsection

