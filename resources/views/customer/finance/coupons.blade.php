@extends('customer.layout')

@section('customer_content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-ticket-perforated me-2"></i>Kuponlarım</h2>

    <!-- Active Coupons -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Aktif Kuponlar ({{ $activeCoupons->count() }})</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($activeCoupons as $coupon)
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card border-success">
                        <div class="card-body">
                            <h5 class="card-title">{{ $coupon->title }}</h5>
                            <p class="card-text">{{ $coupon->description }}</p>
                            <div class="mb-2">
                                <strong>Kupon Kodu:</strong>
                                <code class="bg-light p-2 d-inline-block">{{ $coupon->code }}</code>
                            </div>
                            <div class="mb-2">
                                <strong>İndirim:</strong>
                                @if($coupon->type == 'percentage')
                                    %{{ $coupon->value }} İndirim
                                @elseif($coupon->type == 'fixed')
                                    {{ number_format($coupon->value, 2) }} ₺ İndirim
                                @else
                                    Ücretsiz Kargo
                                @endif
                            </div>
                            @if($coupon->min_purchase > 0)
                                <div class="mb-2">
                                    <small class="text-muted">Min. Alışveriş: {{ number_format($coupon->min_purchase, 2) }} ₺</small>
                                </div>
                            @endif
                            @if($coupon->valid_until)
                                <div class="text-muted">
                                    <small><i class="bi bi-clock"></i> Son Kullanma: {{ $coupon->valid_until->format('d.m.Y') }}</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <p class="text-muted text-center">Aktif kuponunuz bulunmamaktadır.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Used Coupons -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Kullanılmış Kuponlar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Kupon</th>
                            <th>Kod</th>
                            <th>Kullanım Tarihi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usedCoupons as $coupon)
                        <tr>
                            <td>{{ $coupon->title }}</td>
                            <td><code>{{ $coupon->code }}</code></td>
                            <td>{{ $coupon->used_at?->format('d.m.Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Kullanılmış kupon bulunmamaktadır.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Expired Coupons -->
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Süresi Dolmuş Kuponlar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Kupon</th>
                            <th>Kod</th>
                            <th>Son Kullanma</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expiredCoupons as $coupon)
                        <tr>
                            <td>{{ $coupon->title }}</td>
                            <td><code>{{ $coupon->code }}</code></td>
                            <td>{{ $coupon->valid_until?->format('d.m.Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Süresi dolmuş kupon bulunmamaktadır.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
