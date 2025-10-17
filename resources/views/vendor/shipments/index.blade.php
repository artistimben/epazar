@extends('vendor.layout')

@section('title', 'Kargo Yönetimi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kargo Yönetimi</h2>
        <a href="{{ route('vendor.shipments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Yeni Kargo Kaydı
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Bekleyen Gönderi</h6>
                    <h3 class="mb-0">{{ $pendingCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Yoldaki Gönderi</h6>
                    <h3 class="mb-0">{{ $inTransitCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Teslim Edilen</h6>
                    <h3 class="mb-0">{{ $deliveredCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3">
                    <label>Durum</label>
                    <select name="status" class="form-control">
                        <option value="">Tümü</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Beklemede</option>
                        <option value="picked_up" {{ request('status') == 'picked_up' ? 'selected' : '' }}>Toplandı</option>
                        <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>Yolda</option>
                        <option value="out_for_delivery" {{ request('status') == 'out_for_delivery' ? 'selected' : '' }}>Dağıtımda</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Teslim Edildi</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Kargo Firması</label>
                    <select name="carrier" class="form-control">
                        <option value="">Tümü</option>
                        <option value="Aras Kargo" {{ request('carrier') == 'Aras Kargo' ? 'selected' : '' }}>Aras Kargo</option>
                        <option value="MNG Kargo" {{ request('carrier') == 'MNG Kargo' ? 'selected' : '' }}>MNG Kargo</option>
                        <option value="Yurtiçi Kargo" {{ request('carrier') == 'Yurtiçi Kargo' ? 'selected' : '' }}>Yurtiçi Kargo</option>
                        <option value="PTT Kargo" {{ request('carrier') == 'PTT Kargo' ? 'selected' : '' }}>PTT Kargo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Takip No</label>
                    <input type="text" name="tracking_number" class="form-control" value="{{ request('tracking_number') }}" placeholder="Takip numarası">
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Shipments Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Takip No</th>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Kargo Firması</th>
                            <th>Durum</th>
                            <th>Gönderi Tarihi</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                        <tr>
                            <td><strong>{{ $shipment->tracking_number }}</strong></td>
                            <td>#{{ $shipment->order_id }}</td>
                            <td>{{ $shipment->order->customer->name ?? 'N/A' }}</td>
                            <td>{{ $shipment->carrier }}</td>
                            <td>
                                <span class="badge bg-{{ $shipment->status_color }}">
                                    {{ $shipment->status_label }}
                                </span>
                            </td>
                            <td>
                                @if($shipment->shipped_at)
                                    {{ $shipment->shipped_at->format('d.m.Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('vendor.shipments.show', $shipment->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detay
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Henüz kargo kaydı bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $shipments->links() }}
        </div>
    </div>
</div>
@endsection

