@extends('vendor.layout')

@section('title', 'İptal Talepleri')
@section('page-title', 'İptal Talepleri')
@section('page-subtitle', 'Sipariş iptal taleplerini yönetin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <div>
        <a href="{{ route('vendor.returns.index') }}" class="btn btn-outline-brand">
            <i class="bi bi-arrow-return-left"></i> İade Talepleri
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Toplam İptaller</h6>
                <h3 class="mb-0">{{ $stats['total'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-warning">
            <div class="card-body">
                <h6 class="text-muted mb-2">Bekleyen İptaller</h6>
                <h3 class="mb-0 text-warning">{{ $stats['pending'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-success">
            <div class="card-body">
                <h6 class="text-muted mb-2">Onaylanan İptaller</h6>
                <h3 class="mb-0 text-success">{{ $stats['approved'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-danger">
            <div class="card-body">
                <h6 class="text-muted mb-2">Reddedilen İptaller</h6>
                <h3 class="mb-0 text-danger">{{ $stats['rejected'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Durum</label>
                <select name="status" class="form-select">
                    <option value="">Tümü</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Beklemede</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Onaylandı</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Reddedildi</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-brand form-control">Filtrele</button>
            </div>
        </form>
    </div>
</div>

<!-- Cancellations Table -->
<div class="card">
    <div class="card-body">
        @if($cancellations->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Sipariş No</th>
                        <th>Müşteri</th>
                        <th>Sebep</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cancellations as $cancellation)
                    <tr>
                        <td><strong>#{{ $cancellation->order_number ?? '-' }}</strong></td>
                        <td>{{ $cancellation->customer_name ?? '-' }}</td>
                        <td>{{ $cancellation->reason ?? '-' }}</td>
                        <td>
                            @if($cancellation->status == 'pending')
                                <span class="badge bg-warning">Beklemede</span>
                            @elseif($cancellation->status == 'approved')
                                <span class="badge bg-success">Onaylandı</span>
                            @elseif($cancellation->status == 'rejected')
                                <span class="badge bg-danger">Reddedildi</span>
                            @else
                                <span class="badge bg-secondary">{{ $cancellation->status }}</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($cancellation->created_at)->format('d.m.Y') }}</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-brand">
                                <i class="bi bi-eye"></i> Detay
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $cancellations->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-x-circle fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz iptal talebi bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection

