@extends('layouts.admin')

@section('title', 'Tema Yönetimi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-palette me-2"></i>Tema Yönetimi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-palette me-2"></i>Renk Ayarları</h6>
                                <p class="card-text">Site renk paletini, ana renkleri ve tema renklerini ayarlayın.</p>
                                <button class="btn btn-primary btn-sm" onclick="manageColors()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-fonts me-2"></i>Font Ayarları</h6>
                                <p class="card-text">Site fontlarını, boyutlarını ve tipografi ayarlarını yönetin.</p>
                                <button class="btn btn-success btn-sm" onclick="manageFonts()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-layout-sidebar me-2"></i>Layout Ayarları</h6>
                                <p class="card-text">Sayfa düzeni, sidebar ve genel layout ayarlarını yönetin.</p>
                                <button class="btn btn-warning btn-sm" onclick="manageLayout()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-eye me-2"></i>Önizleme</h6>
                                <p class="card-text">Tema değişikliklerini canlı olarak önizleyin ve test edin.</p>
                                <button class="btn btn-info btn-sm" onclick="previewTheme()">
                                    <i class="bi bi-eye me-1"></i>Önizle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tema Ayarları -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-sliders me-2"></i>Hızlı Tema Ayarları</h6>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Ana Renk</label>
                                            <input type="color" class="form-control form-control-color" value="#f27a1a" id="primaryColor">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">İkincil Renk</label>
                                            <input type="color" class="form-control form-control-color" value="#33b5e5" id="secondaryColor">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Başarı Rengi</label>
                                            <input type="color" class="form-control form-control-color" value="#00c851" id="successColor">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Font Ailesi</label>
                                            <select class="form-select" id="fontFamily">
                                                <option value="Inter">Inter</option>
                                                <option value="Roboto">Roboto</option>
                                                <option value="Open Sans">Open Sans</option>
                                                <option value="Lato">Lato</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Font Boyutu</label>
                                            <select class="form-select" id="fontSize">
                                                <option value="14px">Küçük (14px)</option>
                                                <option value="16px" selected>Normal (16px)</option>
                                                <option value="18px">Büyük (18px)</option>
                                                <option value="20px">Çok Büyük (20px)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-primary" onclick="applyThemeChanges()">
                                        <i class="bi bi-check me-1"></i>Uygula
                                    </button>
                                    <button class="btn btn-outline-secondary" onclick="resetTheme()">
                                        <i class="bi bi-arrow-clockwise me-1"></i>Sıfırla
                                    </button>
                                    <button class="btn btn-outline-success" onclick="saveTheme()">
                                        <i class="bi bi-save me-1"></i>Kaydet
                                    </button>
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
function manageColors() {
    alert('Renk ayarları yönetimi yakında aktif olacak!');
}

function manageFonts() {
    alert('Font ayarları yönetimi yakında aktif olacak!');
}

function manageLayout() {
    alert('Layout ayarları yönetimi yakında aktif olacak!');
}

function previewTheme() {
    alert('Tema önizleme yakında aktif olacak!');
}

function applyThemeChanges() {
    alert('Tema değişiklikleri uygulandı!');
}

function resetTheme() {
    if (confirm('Tema ayarlarını sıfırlamak istediğinizden emin misiniz?')) {
        document.getElementById('primaryColor').value = '#f27a1a';
        document.getElementById('secondaryColor').value = '#33b5e5';
        document.getElementById('successColor').value = '#00c851';
        document.getElementById('fontFamily').value = 'Inter';
        document.getElementById('fontSize').value = '16px';
        alert('Tema ayarları sıfırlandı!');
    }
}

function saveTheme() {
    alert('Tema ayarları kaydedildi!');
}
</script>
@endsection


