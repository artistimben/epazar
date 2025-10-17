@extends('vendor.layout')

@section('title', 'İade Talepleri')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>İade Talepleri</h2>
        <div>
            <a href="{{ route('vendor.cancellations.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-ban"></i> İptal Talepleri
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Bekleyen İadeler</h6>
                    <h3 class="mb-0">{{ $pendingCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Onaylanan İadeler</h6>
                    <h3 class="mb-0">{{ $approvedCount }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Reddedilen İadeler</h6>
                    <h3 class="mb-0">{{ $rejectedCount }}</h3>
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
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Onaylandı</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Reddedildi</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>İşleniyor</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Tür</label>
                    <select name="type" class="form-control">
                        <option value="">Tümü</option>
                        <option value="full_return" {{ request('type') == 'full_return' ? 'selected' : '' }}>Tam İade</option>
                        <option value="partial_return" {{ request('type') == 'partial_return' ? 'selected' : '' }}>Kısmi İade</option>
                        <option value="exchange" {{ request('type') == 'exchange' ? 'selected' : '' }}>Değişim</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Returns Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>İade No</th>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Tür</th>
                            <th>Sebep</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $return)
                        <tr>
                            <td><strong>{{ $return->return_number }}</strong></td>
                            <td>#{{ $return->order_id }}</td>
                            <td>{{ $return->customer->name }}</td>
                            <td>
                                @if($return->type == 'full_return')
                                    <span class="badge bg-info">Tam İade</span>
                                @elseif($return->type == 'partial_return')
                                    <span class="badge bg-warning">Kısmi İade</span>
                                @else
                                    <span class="badge bg-secondary">Değişim</span>
                                @endif
                            </td>
                            <td>{{ $return->reason_label }}</td>
                            <td>{{ number_format($return->refund_amount, 2) }} ₺</td>
                            <td>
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
                            </td>
                            <td>{{ $return->created_at->format('d.m.Y') }}</td>
                            <td>
                                <a href="{{ route('vendor.returns.show', $return->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detay
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Henüz iade talebi bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $returns->links() }}
        </div>
    </div>
</div>
@endsection

