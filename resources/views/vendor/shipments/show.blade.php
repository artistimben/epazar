@extends('vendor.layout')

@section('title', 'Kargo Detayı')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kargo Detayı: {{ $shipment->tracking_number }}</h2>
        <a href="{{ route('vendor.shipments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Shipment Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Kargo Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Takip No:</strong><br>
                            <h4>{{ $shipment->tracking_number }}</h4>
                        </div>
                        <div class="col-md-6">
                            <strong>Durum:</strong><br>
                            <span class="badge bg-{{ $shipment->status_color }} fs-6">
                                {{ $shipment->status_label }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Kargo Firması:</strong><br>
                            {{ $shipment->carrier }}
                        </div>
                        <div class="col-md-6">
                            <strong>Sipariş No:</strong><br>
                            #{{ $shipment->order_id }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Müşteri:</strong><br>
                            {{ $shipment->order->customer->name ?? 'N/A' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Oluşturma Tarihi:</strong><br>
                            {{ $shipment->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>
                    @if($shipment->weight)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Ağırlık:</strong><br>
                            {{ $shipment->weight }} kg
                        </div>
                        <div class="col-md-6">
                            <strong>Paket Boyutu:</strong><br>
                            {{ ucfirst($shipment->package_size) }}
                        </div>
                    </div>
                    @endif
                    @if($shipment->notes)
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Notlar:</strong><br>
                            {{ $shipment->notes }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tracking History -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Kargo Takip Geçmişi</h5>
                </div>
                <div class="card-body">
                    @if($shipment->tracking_history)
                        <div class="timeline">
                            @foreach(array_reverse($shipment->tracking_history) as $history)
                            <div class="timeline-item mb-3">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <span class="badge bg-primary">{{ \Carbon\Carbon::parse($history['timestamp'])->format('d.m.Y H:i') }}</span>
                                    </div>
                                    <div>
                                        <strong>{{ ucfirst($history['status']) }}</strong>
                                        <p class="mb-0">{{ $history['description'] }}</p>
                                        @if(isset($history['location']))
                                            <small class="text-muted"><i class="fas fa-map-marker-alt"></i> {{ $history['location'] }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Henüz takip geçmişi bulunmuyor.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Durum Güncelle</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('vendor.shipments.update-status', $shipment->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Durum <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="pending" {{ $shipment->status == 'pending' ? 'selected' : '' }}>Beklemede</option>
                                <option value="picked_up" {{ $shipment->status == 'picked_up' ? 'selected' : '' }}>Toplandı</option>
                                <option value="in_transit" {{ $shipment->status == 'in_transit' ? 'selected' : '' }}>Yolda</option>
                                <option value="out_for_delivery" {{ $shipment->status == 'out_for_delivery' ? 'selected' : '' }}>Dağıtımda</option>
                                <option value="delivered" {{ $shipment->status == 'delivered' ? 'selected' : '' }}>Teslim Edildi</option>
                                <option value="failed" {{ $shipment->status == 'failed' ? 'selected' : '' }}>Başarısız</option>
                                <option value="returned" {{ $shipment->status == 'returned' ? 'selected' : '' }}>İade Edildi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklama <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konum</label>
                            <input type="text" name="location" class="form-control" placeholder="Örn: İstanbul Şubesi">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> Güncelle
                        </button>
                    </form>
                </div>
            </div>

            <!-- Shipping Address -->
            @if($shipment->shipping_address)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Teslimat Adresi</h5>
                </div>
                <div class="card-body">
                    @foreach($shipment->shipping_address as $key => $value)
                        <p class="mb-1"><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</p>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .timeline-item {
        border-left: 2px solid #007bff;
        padding-left: 20px;
    }
</style>
@endsection

