@extends('customer.layout')

@section('customer_content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-credit-card me-2"></i>Kredi Kartlarım</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCardModal">
            <i class="bi bi-plus-circle me-2"></i>Yeni Kart Ekle
        </button>
    </div>

    {{-- DEBUG INFO --}}
    <div class="alert alert-warning">
        <strong>Debug:</strong> 
        Giriş yapan: {{ Auth::user()->name }} ({{ Auth::user()->email }}, ID: {{ Auth::user()->id }})<br>
        Toplam kart sayısı: {{ Auth::user()->creditCards()->count() }}<br>
        Aktif kart sayısı: {{ Auth::user()->creditCards()->where('is_active', true)->count() }}<br>
        View'e gelen kart sayısı: {{ count($cards) }}
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($cards as $card)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 {{ $card->is_default ? 'border-primary' : '' }}">
                <div class="card-body">
                    @if($card->is_default)
                        <span class="badge bg-primary mb-2">Varsayılan</span>
                    @endif
                    <h5 class="card-title">{{ $card->card_name }}</h5>
                    <p class="card-text">
                        <i class="bi bi-credit-card-2-front me-2"></i>
                        {{ $card->card_number_masked }}
                    </p>
                    <p class="card-text">
                        <small class="text-muted">
                            {{ $card->card_type }} | 
                            Son Kullanma: {{ $card->expiry_month }}/{{ $card->expiry_year }}
                        </small>
                    </p>
                    @if($card->isExpired())
                        <span class="badge bg-danger">Süresi Dolmuş</span>
                    @endif
                </div>
                <div class="card-footer bg-transparent border-0">
                    <form action="{{ route('customer.credit-cards.delete', $card->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Bu kartı silmek istediğinizden emin misiniz?')">
                            <i class="bi bi-trash"></i> Sil
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Henüz kayıtlı kredi kartınız bulunmamaktadır.
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Add Card Modal -->
<div class="modal fade" id="addCardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Yeni Kredi Kartı Ekle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('customer.credit-cards.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kart Üzerindeki İsim</label>
                        <input type="text" name="card_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kart Numarası</label>
                        <input type="text" name="card_number" class="form-control" maxlength="16" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ay</label>
                            <input type="text" name="expiry_month" class="form-control" maxlength="2" placeholder="MM" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Yıl</label>
                            <input type="text" name="expiry_year" class="form-control" maxlength="4" placeholder="YYYY" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">CVV</label>
                            <input type="text" name="cvv" class="form-control" maxlength="3" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
