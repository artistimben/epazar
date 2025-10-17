@extends('vendor.layout')

@section('title', 'Ürün Yorumları')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Ürün Yorumları</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Bekleyen Yorumlar</h6>
                    <h3 class="mb-0">{{ $pendingCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Onaylanan Yorumlar</h6>
                    <h3 class="mb-0">{{ $approvedCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Ortalama Puan</h6>
                    <h3 class="mb-0">{{ number_format($avgRating, 1) ?? '0.0' }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Toplam Yorum</h6>
                    <h3 class="mb-0">{{ $totalReviews }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <label>Durum</label>
                    <select name="status" class="form-control">
                        <option value="">Tümü</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Beklemede</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Onaylandı</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Reddedildi</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Puan</label>
                    <select name="rating" class="form-control">
                        <option value="">Tümü</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Yıldız</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Yıldız</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Yıldız</option>
                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Yıldız</option>
                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Yıldız</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Yanıt Durumu</label>
                    <select name="has_response" class="form-control">
                        <option value="">Tümü</option>
                        <option value="yes" {{ request('has_response') == 'yes' ? 'selected' : '' }}>Yanıtlanmış</option>
                        <option value="no" {{ request('has_response') == 'no' ? 'selected' : '' }}>Yanıtlanmamış</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="card">
        <div class="card-body">
            @forelse($reviews as $review)
            <div class="review-item border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            <div class="text-warning me-2">
                                {!! str_repeat('<i class="fas fa-star"></i>', $review->rating) !!}
                                {!! str_repeat('<i class="far fa-star"></i>', 5 - $review->rating) !!}
                            </div>
                            <strong>{{ $review->user->name }}</strong>
                            @if($review->is_verified_purchase)
                                <span class="badge bg-success ms-2">Doğrulanmış Alım</span>
                            @endif
                            <span class="text-muted ms-2">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if($review->title)
                            <h6>{{ $review->title }}</h6>
                        @endif
                        <p class="mb-2">{{ $review->comment }}</p>
                        <small class="text-muted">
                            <i class="fas fa-box"></i> {{ $review->product->name }}
                        </small>
                        @if($review->vendor_response)
                            <div class="alert alert-info mt-2">
                                <strong>Satıcı Yanıtı:</strong><br>
                                {{ $review->vendor_response }}
                                <br><small class="text-muted">{{ $review->responded_at->diffForHumans() }}</small>
                            </div>
                        @endif
                    </div>
                    <div class="ms-3">
                        @if($review->status == 'pending')
                            <span class="badge bg-warning">Beklemede</span>
                        @elseif($review->status == 'approved')
                            <span class="badge bg-success">Onaylandı</span>
                        @else
                            <span class="badge bg-danger">Reddedildi</span>
                        @endif
                        <div class="mt-2">
                            <a href="{{ route('vendor.reviews.show', $review->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Detay
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center p-4">
                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                <p>Henüz yorum bulunmuyor.</p>
            </div>
            @endforelse
            
            <div class="mt-3">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    .review-item:last-child {
        border-bottom: none !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
</style>
@endsection

