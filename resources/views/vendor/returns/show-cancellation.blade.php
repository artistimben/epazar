@extends('vendor.layout')

@section('title', 'İptal Detayı')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>İptal Detayı: {{ $cancellation->cancellation_number }}</h2>
        <a href="{{ route('vendor.cancellations.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <!-- Cancellation Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>İptal Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>İptal No:</strong> {{ $cancellation->cancellation_number }}
                        </div>
                        <div class="col-md-6">
                            <strong>Sipariş No:</strong> #{{ $cancellation->order_id }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Müşteri:</strong> {{ $cancellation->customer->name }}
                        </div>
                        <div class="col-md-6">
                            <strong>Tarih:</strong> {{ $cancellation->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Başlatan:</strong>
                            @if($cancellation->initiated_by == 'customer')
                                <span class="badge bg-info">Müşteri</span>
                            @elseif($cancellation->initiated_by == 'vendor')
                                <span class="badge bg-warning">Satıcı</span>
                            @else
                                <span class="badge bg-danger">Admin</span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <strong>Sebep:</strong> {{ $cancellation->reason_label }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Açıklama:</strong><br>
                            {{ $cancellation->reason_details ?? 'Belirtilmemiş' }}
                        </div>
                    </div>
                    @if($cancellation->customer_notes)
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Müşteri Notları:</strong><br>
                            {{ $cancellation->customer_notes }}
                        </div>
                    </div>
                    @endif
                    @if($cancellation->vendor_notes)
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Satıcı Notları:</strong><br>
                            {{ $cancellation->vendor_notes }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Details -->
            <div class="card">
                <div class="card-header">
                    <h5>Sipariş Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Sipariş Tutarı:</strong><br>
                            <h4>{{ number_format($cancellation->order->total_amount, 2) }} ₺</h4>
                        </div>
                        <div class="col-md-6">
                            <strong>Sipariş Tarihi:</strong><br>
                            {{ $cancellation->order->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Durum ve İşlemler</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Mevcut Durum:</strong><br>
                        @if($cancellation->status == 'pending')
                            <span class="badge bg-warning">Beklemede</span>
                        @elseif($cancellation->status == 'approved')
                            <span class="badge bg-success">Onaylandı</span>
                        @elseif($cancellation->status == 'rejected')
                            <span class="badge bg-danger">Reddedildi</span>
                        @else
                            <span class="badge bg-success">Tamamlandı</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>İade Tutarı:</strong><br>
                        <h4 class="text-danger">{{ number_format($cancellation->refund_amount ?? $cancellation->order->total_amount, 2) }} ₺</h4>
                    </div>

                    @if($cancellation->status == 'pending')
                    <hr>
                    <form method="POST" action="{{ route('vendor.cancellations.approve', $cancellation->id) }}" class="mb-2">
                        @csrf
                        <div class="mb-3">
                            <label>Notlar</label>
                            <textarea name="vendor_notes" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check"></i> İptal Talebini Onayla
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

