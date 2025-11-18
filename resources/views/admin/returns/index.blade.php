@extends('admin.layout')

@section('title', 'İade Yönetimi')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-3"><i class="bi bi-arrow-return-left"></i> İade Yönetimi</h1>
        </div>
    </div>

    <!-- İstatistikler -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Toplam İade</h5>
                    <h2 class="text-primary">{{ number_format($stats['total']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Bekleyen</h5>
                    <h2 class="text-warning">{{ number_format($stats['pending']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Onaylanan</h5>
                    <h2 class="text-success">{{ number_format($stats['approved']) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>İade Tutarı</h5>
                    <h2 class="text-danger">{{ number_format($stats['total_refund_amount'], 2) }} ₺</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- İade Listesi -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>İade No</th>
                            <th>Sipariş No</th>
                            <th>Sebep</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $return)
                        <tr>
                            <td><strong>{{ $return->return_number }}</strong></td>
                            <td>{{ $return->order_number }}</td>
                            <td>{{ \Str::limit($return->reason, 50) }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'received' => 'info',
                                        'refunded' => 'primary',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Beklemede',
                                        'approved' => 'Onaylandı',
                                        'rejected' => 'Reddedildi',
                                        'received' => 'Alındı',
                                        'refunded' => 'İade Yapıldı',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$return->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$return->status] ?? $return->status }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($return->created_at)->format('d.m.Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.returns.show', $return->id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detay
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">İade talebi bulunamadı.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($returns->hasPages())
            <div class="mt-3">
                {{ $returns->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

