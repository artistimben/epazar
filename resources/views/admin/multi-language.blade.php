@extends('layouts.admin')

@section('title', 'Çoklu Dil Yönetimi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-translate me-2"></i>Çoklu Dil Yönetimi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-globe me-2"></i>Dil Ayarları</h6>
                                <p class="card-text">Site desteklenen dilleri ve varsayılan dili ayarlayın.</p>
                                <button class="btn btn-primary btn-sm" onclick="manageLanguages()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-file-text me-2"></i>Çeviri Yönetimi</h6>
                                <p class="card-text">Site metinlerini farklı dillere çevirin ve düzenleyin.</p>
                                <button class="btn btn-success btn-sm" onclick="manageTranslations()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-upload me-2"></i>Çeviri İçe Aktarma</h6>
                                <p class="card-text">Hazır çeviri dosyalarını sisteme içe aktarın.</p>
                                <button class="btn btn-warning btn-sm" onclick="importTranslations()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-download me-2"></i>Çeviri Dışa Aktarma</h6>
                                <p class="card-text">Mevcut çevirileri dosya olarak dışa aktarın.</p>
                                <button class="btn btn-info btn-sm" onclick="exportTranslations()">
                                    <i class="bi bi-gear me-1"></i>Yönet
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Desteklenen Diller -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-globe me-2"></i>Desteklenen Diller</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Dil</th>
                                        <th>Kod</th>
                                        <th>Varsayılan</th>
                                        <th>Çeviri Oranı</th>
                                        <th>Durum</th>
                                        <th>İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="me-2">
                                            <strong>Türkçe</strong>
                                        </td>
                                        <td><span class="badge bg-primary">tr</span></td>
                                        <td><span class="badge bg-success">✓</span></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" style="width: 100%">100%</div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editLanguage('tr')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="translateLanguage('tr')">
                                                <i class="bi bi-translate"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="me-2">
                                            <strong>İngilizce</strong>
                                        </td>
                                        <td><span class="badge bg-info">en</span></td>
                                        <td><span class="badge bg-secondary">-</span></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-warning" style="width: 75%">75%</div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editLanguage('en')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="translateLanguage('en')">
                                                <i class="bi bi-translate"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <img src="https://flagcdn.com/w20/de.png" alt="DE" class="me-2">
                                            <strong>Almanca</strong>
                                        </td>
                                        <td><span class="badge bg-warning">de</span></td>
                                        <td><span class="badge bg-secondary">-</span></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-danger" style="width: 45%">45%</div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-warning">Beklemede</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editLanguage('de')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="translateLanguage('de')">
                                                <i class="bi bi-translate"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <img src="https://flagcdn.com/w20/fr.png" alt="FR" class="me-2">
                                            <strong>Fransızca</strong>
                                        </td>
                                        <td><span class="badge bg-secondary">fr</span></td>
                                        <td><span class="badge bg-secondary">-</span></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-danger" style="width: 20%">20%</div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-danger">Pasif</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" onclick="editLanguage('fr')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="translateLanguage('fr')">
                                                <i class="bi bi-translate"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Yeni Dil Ekleme -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-plus-circle me-2"></i>Yeni Dil Ekle</h6>
                        <div class="card">
                            <div class="card-body">
                                <form>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Dil Adı</label>
                                                <input type="text" class="form-control" placeholder="Örn: İspanyolca">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Dil Kodu</label>
                                                <input type="text" class="form-control" placeholder="Örn: es" maxlength="2">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Bayrak</label>
                                                <select class="form-select">
                                                    <option value="es">🇪🇸 İspanya</option>
                                                    <option value="it">🇮🇹 İtalya</option>
                                                    <option value="ru">🇷🇺 Rusya</option>
                                                    <option value="ar">🇸🇦 Arapça</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="setDefault">
                                                    <label class="form-check-label" for="setDefault">
                                                        Varsayılan dil olarak ayarla
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="autoTranslate" checked>
                                                    <label class="form-check-label" for="autoTranslate">
                                                        Otomatik çeviri kullan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-plus me-1"></i>Dil Ekle
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Çeviri İstatistikleri -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bi bi-graph-up me-2"></i>Çeviri İstatistikleri</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-globe" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">4</h4>
                                        <p class="mb-0">Desteklenen Dil</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-file-text" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">2,456</h4>
                                        <p class="mb-0">Toplam Metin</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-translate" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">1,834</h4>
                                        <p class="mb-0">Çevrilen Metin</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <i class="bi bi-percent" style="font-size: 2rem;"></i>
                                        <h4 class="mt-2">75%</h4>
                                        <p class="mb-0">Ortalama Çeviri</p>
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
function manageLanguages() {
    alert('Dil ayarları yönetimi yakında aktif olacak!');
}

function manageTranslations() {
    alert('Çeviri yönetimi yakında aktif olacak!');
}

function importTranslations() {
    alert('Çeviri içe aktarma yakında aktif olacak!');
}

function exportTranslations() {
    alert('Çeviri dışa aktarma yakında aktif olacak!');
}

function editLanguage(langCode) {
    alert('Dil düzenleme (' + langCode + ') yakında aktif olacak!');
}

function translateLanguage(langCode) {
    alert('Dil çevirisi (' + langCode + ') yakında aktif olacak!');
}
</script>
@endsection

