@extends('vendor.layout')

@section('title', 'Yeni Kargo Kaydı')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Yeni Kargo Kaydı Oluştur</h2>
        <a href="{{ route('vendor.shipments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('vendor.shipments.store') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Sipariş <span class="text-danger">*</span></label>
                            <select name="order_id" class="form-control" required>
                                <option value="">Sipariş Seçin</option>
                                @foreach($orders as $order)
                                <option value="{{ $order->id }}">
                                    #{{ $order->id }} - {{ $order->customer->name }} - {{ number_format($order->total_amount, 2) }} ₺
                                </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Kargo kaydı olmayan siparişler listelenmektedir</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kargo Firması <span class="text-danger">*</span></label>
                            <select name="carrier" class="form-control" required>
                                <option value="">Seçin</option>
                                <option value="Aras Kargo">Aras Kargo</option>
                                <option value="MNG Kargo">MNG Kargo</option>
                                <option value="Yurtiçi Kargo">Yurtiçi Kargo</option>
                                <option value="PTT Kargo">PTT Kargo</option>
                                <option value="UPS">UPS</option>
                                <option value="DHL">DHL</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ağırlık (kg)</label>
                            <input type="number" name="weight" class="form-control" step="0.01" min="0" placeholder="Örn: 1.5">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Paket Boyutu</label>
                            <select name="package_size" class="form-control">
                                <option value="">Seçin</option>
                                <option value="small">Küçük</option>
                                <option value="medium">Orta</option>
                                <option value="large">Büyük</option>
                                <option value="extra_large">Çok Büyük</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notlar</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Kargo ile ilgili notlar..."></textarea>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Bilgi:</strong> Kargo kaydı oluşturulduğunda otomatik olarak takip numarası atanacaktır.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Kaydet
                            </button>
                            <a href="{{ route('vendor.shipments.index') }}" class="btn btn-secondary">
                                İptal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

