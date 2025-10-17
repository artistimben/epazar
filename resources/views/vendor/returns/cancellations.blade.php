@extends('vendor.layout')

@section('title', 'İptal Talepleri')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>İptal Talepleri</h2>
        <a href="{{ route('vendor.returns.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-undo"></i> İade Talepleri
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Bekleyen İptaller</h6>
                    <h3 class="mb-0">{{ $pendingCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Onaylanan İptaller</h6>
                    <h3 class="mb-0">{{ $approvedCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-4">
                    <label>Durum</label>
                    <select name="status" class="form-control">
                        <option value="">Tümü</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Beklemede</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Onaylandı</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Reddedildi</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cancellations Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>İptal No</th>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Başlatan</th>
                            <th>Sebep</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cancellations as $cancellation)
                        <tr>
                            <td><strong>{{ $cancellation->cancellation_number }}</strong></td>
                            <td>#{{ $cancellation->order_id }}</td>
                            <td>{{ $cancellation->customer->name }}</td>
                            <td>
                                @if($cancellation->initiated_by == 'customer')
                                    <span class="badge bg-info">Müşteri</span>
                                @elseif($cancellation->initiated_by == 'vendor')
                                    <span class="badge bg-warning">Satıcı</span>
                                @else
                                    <span class="badge bg-danger">Admin</span>
                                @endif
                            </td>
                            <td>{{ $cancellation->reason_label }}</td>
                            <td>{{ number_format($cancellation->refund_amount, 2) }} ₺</td>
                            <td>
                                @if($cancellation->status == 'pending')
                                    <span class="badge bg-warning">Beklemede</span>
                                @elseif($cancellation->status == 'approved')
                                    <span class="badge bg-success">Onaylandı</span>
                                @elseif($cancellation->status == 'rejected')
                                    <span class="badge bg-danger">Reddedildi</span>
                                @else
                                    <span class="badge bg-success">Tamamlandı</span>
                                @endif
                            </td>
                            <td>{{ $cancellation->created_at->format('d.m.Y') }}</td>
                            <td>
                                <a href="{{ route('vendor.cancellations.show', $cancellation->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detay
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Henüz iptal talebi bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $cancellations->links() }}
        </div>
    </div>
</div>
@endsection

