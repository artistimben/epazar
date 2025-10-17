@extends('customer.layout')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-heart me-2"></i>Takip Ettiğim Satıcılar</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($follows as $follow)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        @if($follow->vendor->logo)
                            <img src="{{ asset('storage/' . $follow->vendor->logo) }}" 
                                 alt="{{ $follow->vendor->business_name }}" 
                                 class="rounded-circle me-3"
                                 style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width: 60px; height: 60px; font-size: 24px;">
                                {{ strtoupper(substr($follow->vendor->business_name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ $follow->vendor->business_name }}</h5>
                            <small class="text-muted">
                                {{ $follow->created_at->diffForHumans() }} takip edildi
                            </small>
                        </div>
                    </div>

                    @if($follow->vendor->description)
                        <p class="text-muted small mb-3">
                            {{ Str::limit($follow->vendor->description, 100) }}
                        </p>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-center">
                            <strong class="d-block">{{ $follow->vendor->products()->count() }}</strong>
                            <small class="text-muted">Ürün</small>
                        </div>
                        <div class="text-center">
                            <strong class="d-block">{{ $follow->vendor->rating ?? '0.0' }}</strong>
                            <small class="text-muted">Puan</small>
                        </div>
                        <div class="text-center">
                            <strong class="d-block">{{ $follow->vendor->orders()->count() }}</strong>
                            <small class="text-muted">Sipariş</small>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" 
                               id="notify_{{ $follow->id }}" 
                               {{ $follow->notifications_enabled ? 'checked' : '' }}>
                        <label class="form-check-label" for="notify_{{ $follow->id }}">
                            Bildirimler
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('vendor.products.index', $follow->vendor->id) }}" 
                           class="btn btn-sm btn-primary flex-grow-1">
                            <i class="bi bi-shop me-2"></i>Mağazayı Ziyaret Et
                        </a>
                        <form action="{{ route('customer.follows.toggle', $follow->vendor->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Takipten çıkmak istediğinizden emin misiniz?')">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Henüz takip ettiğiniz satıcı bulunmamaktadır. 
                Beğendiğiniz satıcıları takip ederek yeni ürünlerinden haberdar olabilirsiniz.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
