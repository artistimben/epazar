@extends('vendor.layout')

@section('title', 'İade Detayı')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>İade Detayı: {{ $return->return_number }}</h2>
        <a href="{{ route('vendor.returns.index') }}" class="btn btn-secondary">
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
        <!-- Return Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>İade Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>İade No:</strong> {{ $return->return_number }}
                        </div>
                        <div class="col-md-6">
                            <strong>Sipariş No:</strong> #{{ $return->order_id }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Müşteri:</strong> {{ $return->customer->name }}
                        </div>
                        <div class="col-md-6">
                            <strong>Tarih:</strong> {{ $return->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Tür:</strong>
                            @if($return->type == 'full_return')
                                Tam İade
                            @elseif($return->type == 'partial_return')
                                Kısmi İade
                            @else
                                Değişim
                            @endif
                        </div>
                        <div class="col-md-6">
                            <strong>Sebep:</strong> {{ $return->reason_label }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Açıklama:</strong><br>
                            {{ $return->reason_details }}
                        </div>
                    </div>
                    @if($return->customer_notes)
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Müşteri Notları:</strong><br>
                            {{ $return->customer_notes }}
                        </div>
                    </div>
                    @endif
                    @if($return->vendor_notes)
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Satıcı Notları:</strong><br>
                            {{ $return->vendor_notes }}
                        </div>
                    </div>
                    @endif
                    @if($return->images)
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Resimler:</strong><br>
                            <div class="row mt-2">
                                @foreach($return->images as $image)
                                <div class="col-md-3 mb-2">
                                    <img src="{{ asset('storage/' . $image) }}" class="img-fluid" alt="Return Image">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            @if($return->orderItem)
            <div class="card">
                <div class="card-header">
                    <h5>İade Edilen Ürün</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6>{{ $return->orderItem->product_name }}</h6>
                            <p class="mb-0">Miktar: {{ $return->orderItem->quantity }}</p>
                        </div>
                        <div>
                            <strong>{{ number_format($return->orderItem->price, 2) }} ₺</strong>
                        </div>
                    </div>
                </div>
            </div>
            @endif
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
                        @if($return->status == 'pending')
                            <span class="badge bg-warning">Beklemede</span>
                        @elseif($return->status == 'approved')
                            <span class="badge bg-success">Onaylandı</span>
                        @elseif($return->status == 'rejected')
                            <span class="badge bg-danger">Reddedildi</span>
                        @elseif($return->status == 'processing')
                            <span class="badge bg-info">İşleniyor</span>
                        @else
                            <span class="badge bg-success">Tamamlandı</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>İade Tutarı:</strong><br>
                        <h4 class="text-danger">{{ number_format($return->refund_amount ?? $return->order->total_amount, 2) }} ₺</h4>
                    </div>

                    @if($return->status == 'pending')
                    <hr>
                    <form method="POST" action="{{ route('vendor.returns.approve', $return->id) }}" class="mb-2">
                        @csrf
                        <div class="mb-3">
                            <label>İade Tutarı</label>
                            <input type="number" name="refund_amount" class="form-control" 
                                   value="{{ $return->order->total_amount }}" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label>Notlar</label>
                            <textarea name="vendor_notes" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check"></i> İade Talebini Onayla
                        </button>
                    </form>
                    
                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times"></i> İade Talebini Reddet
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('vendor.returns.reject', $return->id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">İade Talebini Reddet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Red Sebebi <span class="text-danger">*</span></label>
                        <textarea name="vendor_notes" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-danger">Reddet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

