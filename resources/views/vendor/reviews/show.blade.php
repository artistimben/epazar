@extends('vendor.layout')

@section('title', 'Yorum Detayı')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Yorum Detayı</h2>
        <a href="{{ route('vendor.reviews.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Review Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Yorum Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="text-warning me-3" style="font-size: 24px;">
                            {!! str_repeat('<i class="fas fa-star"></i>', $review->rating) !!}
                            {!! str_repeat('<i class="far fa-star"></i>', 5 - $review->rating) !!}
                        </div>
                        @if($review->is_verified_purchase)
                            <span class="badge bg-success">Doğrulanmış Alım</span>
                        @endif
                    </div>
                    
                    @if($review->title)
                        <h5>{{ $review->title }}</h5>
                    @endif
                    
                    <p>{{ $review->comment }}</p>
                    
                    @if($review->images)
                        <div class="row mt-3">
                            @foreach($review->images as $image)
                            <div class="col-md-3 mb-2">
                                <img src="{{ asset('storage/' . $image) }}" class="img-fluid" alt="Review Image">
                            </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Müşteri:</strong><br>
                            {{ $review->user->name }}
                        </div>
                        <div class="col-md-6">
                            <strong>Tarih:</strong><br>
                            {{ $review->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <strong>Ürün:</strong><br>
                            {{ $review->product->name }}
                        </div>
                        @if($review->order_id)
                        <div class="col-md-6">
                            <strong>Sipariş No:</strong><br>
                            #{{ $review->order_id }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Vendor Response -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Satıcı Yanıtı</h5>
                </div>
                <div class="card-body">
                    @if($review->vendor_response)
                        <div class="alert alert-info">
                            <p>{{ $review->vendor_response }}</p>
                            <small class="text-muted">{{ $review->responded_at->format('d.m.Y H:i') }}</small>
                        </div>
                        <form method="POST" action="{{ route('vendor.reviews.delete-response', $review->id) }}" onsubmit="return confirm('Yanıtı silmek istediğinizden emin misiniz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Yanıtı Sil
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('vendor.reviews.respond', $review->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Yanıtınız</label>
                                <textarea name="response" class="form-control" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Yanıt Gönder
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Durum ve İşlemler</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Mevcut Durum:</strong><br>
                        @if($review->status == 'pending')
                            <span class="badge bg-warning fs-6">Beklemede</span>
                        @elseif($review->status == 'approved')
                            <span class="badge bg-success fs-6">Onaylandı</span>
                        @else
                            <span class="badge bg-danger fs-6">Reddedildi</span>
                        @endif
                    </div>

                    @if($review->status == 'pending')
                    <hr>
                    <form method="POST" action="{{ route('vendor.reviews.approve', $review->id) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check"></i> Yorumu Onayla
                        </button>
                    </form>
                    
                    <form method="POST" action="{{ route('vendor.reviews.reject', $review->id) }}" onsubmit="return confirm('Yorumu reddetmek istediğinizden emin misiniz?')">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-times"></i> Yorumu Reddet
                        </button>
                    </form>
                    @endif
                    
                    <hr>
                    
                    <div class="mb-2">
                        <strong>Yardımcı Bulundu:</strong><br>
                        {{ $review->helpful_count }} kişi
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

