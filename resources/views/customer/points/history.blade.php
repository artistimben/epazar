@extends('customer.layout')

@section('title', 'Puan Geçmişi')

@section('customer_content')
<div class="container-fluid">
    <!-- Başlık -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Puan Geçmişi</h4>
                            <p class="text-muted mb-0">Tüm puan hareketlerinizi buradan takip edebilirsiniz</p>
                        </div>
                        <div>
                            <a href="{{ route('customer.elite') }}" class="btn btn-outline-primary">
                                <i class="bi bi-trophy me-2"></i>Elite Üyelik
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- İstatistikler -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-star-fill fs-1 mb-2"></i>
                    <h5 class="card-title">Toplam Kazanılan</h5>
                    <h3 class="mb-0">{{ $stats['total_earned'] }}</h3>
                    <small>Puan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle-fill fs-1 mb-2"></i>
                    <h5 class="card-title">Aktif Puan</h5>
                    <h3 class="mb-0">{{ $stats['active_points'] }}</h3>
                    <small>Puan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="bi bi-currency-exchange fs-1 mb-2"></i>
                    <h5 class="card-title">Kullanılan</h5>
                    <h3 class="mb-0">{{ $stats['total_used'] }}</h3>
                    <small>Puan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history fs-1 mb-2"></i>
                    <h5 class="card-title">Süresi Dolan</h5>
                    <h3 class="mb-0">{{ $stats['expired_points'] }}</h3>
                    <small>Puan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtreler -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="GET" action="{{ route('customer.points-history') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Kaynak</label>
                                <select name="source" class="form-select">
                                    <option value="">Tüm Kaynaklar</option>
                                    <option value="purchase" {{ request('source') == 'purchase' ? 'selected' : '' }}>Alışveriş</option>
                                    <option value="review" {{ request('source') == 'review' ? 'selected' : '' }}>Yorum</option>
                                    <option value="photo_review" {{ request('source') == 'photo_review' ? 'selected' : '' }}>Fotoğraflı Yorum</option>
                                    <option value="referral" {{ request('source') == 'referral' ? 'selected' : '' }}>Davet</option>
                                    <option value="birthday" {{ request('source') == 'birthday' ? 'selected' : '' }}>Doğum Günü</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Başlangıç Tarihi</label>
                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Bitiş Tarihi</label>
                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search me-1"></i>Filtrele
                                    </button>
                                    <a href="{{ route('customer.points-history') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise me-1"></i>Temizle
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Puan Hareketleri -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Puan Hareketleri</h5>
                </div>
                <div class="card-body p-0">
                    @if($points->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tarih</th>
                                        <th>Kaynak</th>
                                        <th>Açıklama</th>
                                        <th>Puan</th>
                                        <th>Durum</th>
                                        <th>Süre</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($points as $point)
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold">{{ $point->created_at->format('d.m.Y') }}</span>
                                                <small class="text-muted">{{ $point->created_at->format('H:i') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @switch($point->source)
                                                @case('purchase')
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-cart-check me-1"></i>Alışveriş
                                                    </span>
                                                    @break
                                                @case('review')
                                                    <span class="badge bg-info">
                                                        <i class="bi bi-star me-1"></i>Yorum
                                                    </span>
                                                    @break
                                                @case('photo_review')
                                                    <span class="badge bg-warning">
                                                        <i class="bi bi-camera me-1"></i>Fotoğraflı Yorum
                                                    </span>
                                                    @break
                                                @case('referral')
                                                    <span class="badge bg-purple">
                                                        <i class="bi bi-people me-1"></i>Davet
                                                    </span>
                                                    @break
                                                @case('birthday')
                                                    <span class="badge bg-pink">
                                                        <i class="bi bi-gift me-1"></i>Doğum Günü
                                                    </span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">
                                                        {{ ucfirst($point->source) }}
                                                    </span>
                                            @endswitch
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{ $point->description ?: 'Puan kazanımı' }}</span>
                                                @if($point->source_id)
                                                    <small class="text-muted">ID: {{ $point->source_id }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-success fw-bold fs-5">+{{ $point->points }}</span>
                                        </td>
                                        <td>
                                            @if($point->is_used)
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-check-circle me-1"></i>Kullanıldı
                                                </span>
                                                @if($point->used_at)
                                                    <br><small class="text-muted">{{ $point->used_at->format('d.m.Y') }}</small>
                                                @endif
                                            @elseif($point->isExpired())
                                                <span class="badge bg-warning">
                                                    <i class="bi bi-clock me-1"></i>Süresi Doldu
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($point->expires_at)
                                                <div class="d-flex flex-column">
                                                    <span class="small">{{ $point->expires_at->format('d.m.Y') }}</span>
                                                    @if($point->expires_at->isFuture())
                                                        <small class="text-success">
                                                            {{ $point->expires_at->diffForHumans() }} sonra
                                                        </small>
                                                    @else
                                                        <small class="text-danger">
                                                            {{ $point->expires_at->diffForHumans() }} önce
                                                        </small>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">Sınırsız</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center py-3">
                            {{ $points->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-star text-muted fs-1"></i>
                            <h5 class="text-muted mt-3">Puan hareketi bulunamadı</h5>
                            <p class="text-muted">
                                @if(request()->hasAny(['source', 'date_from', 'date_to']))
                                    Seçtiğiniz filtreye uygun puan hareketi bulunamadı.
                                    <a href="{{ route('customer.points-history') }}" class="text-decoration-none">Filtreleri temizle</a>
                                @else
                                    Henüz puan kazanımın yok. Alışveriş yaparak veya yorum yazarak puan kazanmaya başla!
                                @endif
                            </p>
                            @if(!request()->hasAny(['source', 'date_from', 'date_to']))
                                <a href="{{ route('home') }}" class="btn btn-primary">
                                    <i class="bi bi-cart me-2"></i>Alışverişe Başla
                                </a>
                            @endif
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
.bg-pink {
    background-color: #e91e63 !important;
}
</style>
@endsection
