@extends('layouts.admin')

@section('title', 'SEO Yönetimi')
@section('page-title', 'SEO Yönetimi')
@section('page-subtitle', 'Arama motoru optimizasyonu ve performans takibi')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Toplam Sayfa</h6>
                        <h3 class="mb-0">{{ number_format($seoStats['total_pages']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-files display-4"></i>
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
                        <h6 class="card-title">İndekslenen</h6>
                        <h3 class="mb-0">{{ number_format($seoStats['indexed_pages']) }}</h3>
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
                        <h6 class="card-title">Meta Başlık</h6>
                        <h3 class="mb-0">{{ number_format($seoStats['meta_titles']) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-tag display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Hatalı Link</h6>
                        <h3 class="mb-0">{{ $seoStats['broken_links'] }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-exclamation-triangle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Pages -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Sayfa SEO Durumu</h5>
            </div>
            <div class="card-body">
                @if($topPages->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>URL</th>
                                    <th>Başlık</th>
                                    <th>Durum</th>
                                    <th>Hız</th>
                                    <th>Mobil</th>
                                    <th>SEO Skoru</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topPages as $page)
                                <tr>
                                    <td>
                                        <a href="{{ $page['url'] }}" target="_blank" class="text-decoration-none">
                                            {{ Str::limit($page['url'], 30) }}
                                        </a>
                                    </td>
                                    <td>
                                        <strong>{{ Str::limit($page['title'], 40) }}</strong>
                                        @if($page['description'])
                                            <br><small class="text-muted">{{ Str::limit($page['description'], 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($page['status'] === 'good')
                                            <span class="badge bg-success">İyi</span>
                                        @elseif($page['status'] === 'warning')
                                            <span class="badge bg-warning">Uyarı</span>
                                        @else
                                            <span class="badge bg-danger">Hata</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($page['page_speed'] >= 80)
                                            <span class="badge bg-success">{{ $page['page_speed'] }}</span>
                                        @elseif($page['page_speed'] >= 60)
                                            <span class="badge bg-warning">{{ $page['page_speed'] }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $page['page_speed'] }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($page['mobile_friendly'])
                                            <span class="badge bg-success">✓</span>
                                        @else
                                            <span class="badge bg-danger">✗</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($page['meta_score'] >= 80)
                                            <span class="badge bg-success">{{ $page['meta_score'] }}</span>
                                        @elseif($page['meta_score'] >= 60)
                                            <span class="badge bg-warning">{{ $page['meta_score'] }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $page['meta_score'] }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" onclick="editPageSEO('{{ $page['url'] }}')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="viewPageDetails('{{ $page['url'] }}')">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-search display-1 text-muted"></i>
                        <h6 class="mt-3">Sayfa verisi bulunmuyor</h6>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Keywords & Actions -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Anahtar Kelimeler</h5>
            </div>
            <div class="card-body">
                @if($keywords->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($keywords as $keyword)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong>{{ $keyword['keyword'] }}</strong>
                                <br><small class="text-muted">Pozisyon: {{ $keyword['position'] }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-{{ $keyword['difficulty'] === 'hard' ? 'danger' : ($keyword['difficulty'] === 'medium' ? 'warning' : 'success') }}">
                                    {{ $keyword['difficulty'] === 'hard' ? 'Zor' : ($keyword['difficulty'] === 'medium' ? 'Orta' : 'Kolay') }}
                                </span>
                                <br><small class="text-muted">{{ number_format($keyword['search_volume']) }} arama</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="bi bi-keyboard display-1 text-muted"></i>
                        <h6 class="mt-3">Anahtar kelime bulunmuyor</h6>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">SEO İşlemleri</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="generateSitemap()">
                        <i class="bi bi-diagram-3 me-2"></i>Sitemap Oluştur
                    </button>
                    <button class="btn btn-outline-success" onclick="submitToSearchEngines()">
                        <i class="bi bi-send me-2"></i>Arama Motorlarına Gönder
                    </button>
                    <button class="btn btn-outline-info" onclick="runSEOAudit()">
                        <i class="bi bi-search me-2"></i>SEO Denetimi
                    </button>
                    <button class="btn btn-outline-warning" onclick="updateSEOSettings()">
                        <i class="bi bi-gear me-2"></i>SEO Ayarları
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function editPageSEO(url) {
    alert('Sayfa SEO düzenleme formu açılacak. URL: ' + url);
}

function viewPageDetails(url) {
    alert('Sayfa detayları görüntülenecek. URL: ' + url);
}

function generateSitemap() {
    fetch('/admin/seo/generate-sitemap', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Sitemap başarıyla oluşturuldu!');
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
}

function submitToSearchEngines() {
    fetch('/admin/seo/submit-to-search-engines', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Sitemap arama motorlarına başarıyla gönderildi!');
        } else {
            alert('Hata: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu');
    });
}

function runSEOAudit() {
    fetch('/admin/seo/audit')
        .then(response => response.json())
        .then(data => {
            let message = 'SEO Denetim Sonuçları:\n\n';
            Object.values(data).forEach(category => {
                message += `${category.title}: %${category.score}\n`;
                category.issues.forEach(issue => {
                    message += `- ${issue.message}\n`;
                });
                message += '\n';
            });
            alert(message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('SEO denetimi sırasında bir hata oluştu');
        });
}

function updateSEOSettings() {
    alert('SEO ayarları düzenleme formu açılacak...');
}
</script>
@endsection

