@extends('customer.layout')

@section('title', 'Elite Üyelik')

@section('customer_content')
<div class="container-fluid">
    <!-- Elite Üyelik Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 bg-gradient-primary text-white rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2">
                                <i class="bi bi-trophy-fill me-3"></i>
                                {{ $membership->getTierName() }} Üyelik
                            </h2>
                            <p class="mb-0 opacity-90">
                                Elite ayrıcalıklarından yararlan!
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="tier-badge">
                                <i class="bi bi-star-fill fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Elite Avantajları -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Elite Üyelik Avantajları</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-success rounded-circle p-3">
                                        <i class="bi bi-truck text-white fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Ücretsiz Kargo</h6>
                                    <p class="text-muted mb-0 small">
                                        @if($benefits['free_shipping_threshold'] == 0)
                                            Tüm siparişlerde ücretsiz kargo
                                        @else
                                            {{ $benefits['free_shipping_threshold'] }}₺ ve üzeri alışverişlerde ücretsiz kargo
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-warning rounded-circle p-3">
                                        <i class="bi bi-percent text-white fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Özel İndirimler</h6>
                                    <p class="text-muted mb-0 small">
                                        @if($benefits['discount_percentage'] > 0)
                                            %{{ $benefits['discount_percentage'] }} ek indirim fırsatları
                                        @else
                                            Standart fiyatlardan alışveriş
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-info rounded-circle p-3">
                                        <i class="bi bi-headset text-white fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Öncelikli Destek</h6>
                                    <p class="text-muted mb-0 small">
                                        @if($benefits['priority_support'])
                                            Öncelikli müşteri hizmetleri
                                        @else
                                            Standart müşteri hizmetleri
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($membership->tier === 'elite')
                    <div class="row mt-3">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-purple rounded-circle p-3">
                                        <i class="bi bi-person-check text-white fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Kişisel Alışveriş Asistanı</h6>
                                    <p class="text-muted mb-0 small">Özel alışveriş danışmanı</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-danger rounded-circle p-3">
                                        <i class="bi bi-star-fill text-white fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Özel Ürünler</h6>
                                    <p class="text-muted mb-0 small">Sadece Elite üyelere özel ürünler</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Puan Durumu -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Puan Durumun</h5>
                        <a href="{{ route('customer.points-history') }}" class="btn btn-outline-primary btn-sm">
                            Puan Geçmişi <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-primary rounded-circle p-3">
                                        <i class="bi bi-star-fill text-white fs-4"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0">{{ $totalActivePoints }} Puan</h4>
                                    <p class="text-muted mb-0">Toplam aktif puanın</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-end">
                                <small class="text-muted">
                                    Son güncelleme: {{ now()->format('d.m.Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>

                    @if($membership->getNextTier())
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">Sonraki Seviye: {{ ucfirst($membership->getNextTier()) }}</h6>
                            <span class="badge bg-secondary">{{ $nextTierRequirements['points'] }} Puan Gerekli</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ $progress['points_progress'] }}%" 
                                 aria-valuenow="{{ $progress['points_progress'] }}" 
                                 aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                        <small class="text-muted">
                            {{ $progress['points_remaining'] }} puan daha kazanman gerekiyor
                        </small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Puan Kazanım Yöntemleri -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Nasıl Puan Kazanırım?</h5>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            Örnek Hesaplama <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <div class="text-center p-3 border rounded">
                                <div class="bg-success rounded-circle p-3 d-inline-flex mb-3">
                                    <i class="bi bi-cart-check text-white fs-4"></i>
                                </div>
                                <h6 class="mb-1">Alışveriş Yap</h6>
                                <p class="text-muted mb-2 small">Her 100₺ alışverişte</p>
                                <span class="badge bg-success">10 Puan</span>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="text-center p-3 border rounded">
                                <div class="bg-info rounded-circle p-3 d-inline-flex mb-3">
                                    <i class="bi bi-star text-white fs-4"></i>
                                </div>
                                <h6 class="mb-1">Yorum Yap</h6>
                                <p class="text-muted mb-2 small">Her yorum için</p>
                                <span class="badge bg-info">10 Puan</span>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="text-center p-3 border rounded">
                                <div class="bg-warning rounded-circle p-3 d-inline-flex mb-3">
                                    <i class="bi bi-camera text-white fs-4"></i>
                                </div>
                                <h6 class="mb-1">Fotoğraflı Yorum</h6>
                                <p class="text-muted mb-2 small">Fotoğraflı yorum için</p>
                                <span class="badge bg-warning">20 Puan</span>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="text-center p-3 border rounded">
                                <div class="bg-purple rounded-circle p-3 d-inline-flex mb-3">
                                    <i class="bi bi-people text-white fs-4"></i>
                                </div>
                                <h6 class="mb-1">Arkadaş Davet Et</h6>
                                <p class="text-muted mb-2 small">Her davet için</p>
                                <span class="badge bg-purple">50 Puan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Son Puan Hareketleri -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Son Puan Hareketleri</h5>
                </div>
                <div class="card-body p-0">
                    @if($pointsHistory->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tarih</th>
                                        <th>Kaynak</th>
                                        <th>Açıklama</th>
                                        <th>Puan</th>
                                        <th>Durum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pointsHistory as $point)
                                    <tr>
                                        <td>{{ $point->created_at->format('d.m.Y H:i') }}</td>
                                        <td>
                                            @switch($point->source)
                                                @case('purchase')
                                                    <span class="badge bg-success">Alışveriş</span>
                                                    @break
                                                @case('review')
                                                    <span class="badge bg-info">Yorum</span>
                                                    @break
                                                @case('photo_review')
                                                    <span class="badge bg-warning">Fotoğraflı Yorum</span>
                                                    @break
                                                @case('referral')
                                                    <span class="badge bg-purple">Davet</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($point->source) }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $point->description ?: 'Puan kazanımı' }}</td>
                                        <td>
                                            <span class="text-success fw-bold">+{{ $point->points }}</span>
                                        </td>
                                        <td>
                                            @if($point->is_used)
                                                <span class="badge bg-danger">Kullanıldı</span>
                                            @elseif($point->isExpired())
                                                <span class="badge bg-warning">Süresi Doldu</span>
                                            @else
                                                <span class="badge bg-success">Aktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-star text-muted fs-1"></i>
                            <h5 class="text-muted mt-3">Henüz puan kazanımın yok</h5>
                            <p class="text-muted">Alışveriş yaparak veya yorum yazarak puan kazanmaya başla!</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">
                                <i class="bi bi-cart me-2"></i>Alışverişe Başla
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-purple {
    background-color: #6f42c1 !important;
}
</style>
@endsection