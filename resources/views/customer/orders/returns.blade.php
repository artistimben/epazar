@extends('customer.layout')

@section('customer_content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-arrow-return-left me-2"></i>İade & İptal Taleplerim</h2>

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#returns">
                <i class="bi bi-box-seam me-2"></i>İadeler ({{ $returns->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#cancellations">
                <i class="bi bi-x-circle me-2"></i>İptaller ({{ $cancellations->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Returns Tab -->
        <div class="tab-pane fade show active" id="returns">
            @forelse($returns as $return)
            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>İade Talebi #{{ $return->id }}</span>
                        @php
                            $badge = match($return->status) {
                                'pending' => 'bg-warning',
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger',
                                'processing' => 'bg-info',
                                'completed' => 'bg-success',
                                default => 'bg-secondary'
                            };
                            $text = match($return->status) {
                                'pending' => 'Bekliyor',
                                'approved' => 'Onaylandı',
                                'rejected' => 'Reddedildi',
                                'processing' => 'İşleniyor',
                                'completed' => 'Tamamlandı',
                                default => $return->status
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ $text }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p class="mb-2">
                                <strong>Sipariş:</strong> 
                                <a href="{{ route('customer.orders.show', $return->order_id) }}">#{{ $return->order_id }}</a>
                            </p>
                            <p class="mb-2">
                                <strong>Talep Tarihi:</strong> {{ $return->created_at->format('d.m.Y H:i') }}
                            </p>
                            <p class="mb-2">
                                <strong>Sebep:</strong> {{ $return->reason }}
                            </p>
                            @if($return->notes)
                                <p class="mb-0">
                                    <strong>Notlar:</strong> {{ $return->notes }}
                                </p>
                            @endif
                        </div>
                        <div class="col-md-4 text-md-end">
                            @if($return->refund_amount)
                                <h5 class="text-success">{{ number_format($return->refund_amount, 2) }} ₺</h5>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Henüz iade talebiniz bulunmamaktadır.
            </div>
            @endforelse
        </div>

        <!-- Cancellations Tab -->
        <div class="tab-pane fade" id="cancellations">
            @forelse($cancellations as $cancellation)
            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>İptal Talebi #{{ $cancellation->id }}</span>
                        @php
                            $badge = match($cancellation->status) {
                                'pending' => 'bg-warning',
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                            $text = match($cancellation->status) {
                                'pending' => 'Bekliyor',
                                'approved' => 'Onaylandı',
                                'rejected' => 'Reddedildi',
                                default => $cancellation->status
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ $text }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p class="mb-2">
                                <strong>Sipariş:</strong> 
                                <a href="{{ route('customer.orders.show', $cancellation->order_id) }}">#{{ $cancellation->order_id }}</a>
                            </p>
                            <p class="mb-2">
                                <strong>Talep Tarihi:</strong> {{ $cancellation->created_at->format('d.m.Y H:i') }}
                            </p>
                            <p class="mb-2">
                                <strong>Sebep:</strong> {{ $cancellation->reason }}
                            </p>
                            @if($cancellation->notes)
                                <p class="mb-0">
                                    <strong>Notlar:</strong> {{ $cancellation->notes }}
                                </p>
                            @endif
                        </div>
                        <div class="col-md-4 text-md-end">
                            @if($cancellation->refund_amount)
                                <h5 class="text-success">{{ number_format($cancellation->refund_amount, 2) }} ₺</h5>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Henüz iptal talebiniz bulunmamaktadır.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
