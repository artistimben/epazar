@extends('layouts.admin')

@section('title', 'İçerik Yönetimi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-newspaper me-2"></i>İçerik Yönetimi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-file-text me-2"></i>Sayfa İçerikleri</h6>
                                <p class="card-text">Ana sayfa, hakkımızda, iletişim gibi sayfa içeriklerini yönetin.</p>
                                <button class="btn btn-primary btn-sm" onclick="managePageContent()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-image me-2"></i>Görsel Yönetimi</h6>
                                <p class="card-text">Site görsellerini, logoları ve medya dosyalarını yönetin.</p>
                                <button class="btn btn-success btn-sm" onclick="manageMedia()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-file-earmark-text me-2"></i>Blog Yönetimi</h6>
                                <p class="card-text">Blog yazıları, haberler ve makaleleri yönetin.</p>
                                <button class="btn btn-warning btn-sm" onclick="manageBlog()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-question-circle me-2"></i>SSS Yönetimi</h6>
                                <p class="card-text">Sık sorulan soruları ve cevaplarını yönetin.</p>
                                <button class="btn btn-info btn-sm" onclick="manageFAQ()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- İçerik İstatistikleri -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-graph-up me-2"></i>İçerik İstatistikleri</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-file-text" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">24</h4>
                                        <p class="mb-0">Toplam Sayfa</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-image" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">156</h4>
                                        <p class="mb-0">Toplam Görsel</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-file-earmark-text" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">48</h4>
                                        <p class="mb-0">Blog Yazısı</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-question-circle" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">12</h4>
                                        <p class="mb-0">SSS</p>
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
function managePageContent() {
    alert('Sayfa içerikleri yönetimi yakında aktif olacak!');
}

function manageMedia() {
    alert('Görsel yönetimi yakında aktif olacak!');
}

function manageBlog() {
    alert('Blog yönetimi yakında aktif olacak!');
}

function manageFAQ() {
    alert('SSS yönetimi yakında aktif olacak!');
}
</script>
@endsection


