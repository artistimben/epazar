@extends('layouts.admin')

@section('title', 'Kupon Yönetimi')
@section('page-title', 'Kupon Yönetimi')
@section('page-subtitle', 'İndirim kuponlarını yönetin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Kuponlar</h5>
                <a href="{{ route('admin.coupons.create') }}" class="btn btn-trendyol">
                    <i class="bi bi-plus-circle me-2"></i>Yeni Kupon
                </a>
            </div>
            <div class="card-body">
                @if($coupons->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kupon Kodu</th>
                                    <th>İndirim</th>
                                    <th>Min. Sipariş</th>
                                    <th>Kullanım</th>
                                    <th>Durum</th>
                                    <th>Son Kullanma</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coupons as $coupon)
                                <tr>
                                    <td>
                                        <strong>{{ $coupon->code }}</strong>
                                        @if($coupon->description)
                                            <br><small class="text-muted">{{ Str::limit($coupon->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($coupon->discount_type === 'percentage')
                                            %{{ $coupon->discount_value }}
                                        @else
                                            ₺{{ number_format($coupon->discount_value, 2) }}
                                        @endif
                                        @if($coupon->max_discount_amount)
                                            <br><small class="text-muted">Max: ₺{{ number_format($coupon->max_discount_amount, 2) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($coupon->min_order_amount)
                                            ₺{{ number_format($coupon->min_order_amount, 2) }}
                                        @else
                                            <span class="text-muted">Yok</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $coupon->usage_count ?? 0 }}
                                        @if($coupon->usage_limit)
                                            / {{ $coupon->usage_limit }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($coupon->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Pasif</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($coupon->expires_at)
                                            {{ $coupon->expires_at->format('d.m.Y H:i') }}
                                        @else
                                            <span class="text-muted">Sınırsız</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Bu kuponu silmek istediğinizden emin misiniz?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center">
                        {{ $coupons->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-ticket-perforated display-1 text-muted"></i>
                        <h5 class="mt-3">Henüz kupon bulunmuyor</h5>
                        <p class="text-muted">İlk kuponunuzu oluşturmak için yukarıdaki butona tıklayın.</p>
                        <a href="{{ route('admin.coupons.create') }}" class="btn btn-trendyol">
                            <i class="bi bi-plus-circle me-2"></i>Kupon Oluştur
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

