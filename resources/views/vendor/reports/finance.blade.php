@extends('vendor.layout')

@section('title', 'Finans Raporu')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Finans Raporu</h2>
        <div>
            <form method="GET" action="{{ route('vendor.reports.export-finance') }}" class="d-inline">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">
                <button type="submit" class="btn btn-success me-2">
                    <i class="fas fa-download"></i> CSV İndir
                </button>
            </form>
            <a href="{{ route('vendor.reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Geri
            </a>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-4">
                    <label>Başlangıç Tarihi</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label>Bitiş Tarihi</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date', now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Toplam Gelir</h6>
                    <h3>{{ number_format($totalIncome, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6>Toplam Gider</h6>
                    <h3>{{ number_format($totalExpenses, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Komisyonlar</h6>
                    <h3>{{ number_format($totalCommissions, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card {{ $netProfit >= 0 ? 'bg-primary' : 'bg-danger' }} text-white">
                <div class="card-body">
                    <h6>Net Kar</h6>
                    <h3>{{ number_format($netProfit, 2) }} ₺</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6>İadeler</h6>
                    <h3 class="text-danger">{{ number_format($totalRefunds, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6>Kar Marjı</h6>
                    <h3>{{ $totalIncome > 0 ? number_format(($netProfit / $totalIncome) * 100, 2) : 0 }}%</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Breakdown -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">İşlem Dağılımı</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>İşlem Türü</th>
                            <th>İşlem Sayısı</th>
                            <th>Toplam Tutar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactionsByType as $transaction)
                        <tr>
                            <td>
                                @if($transaction->type == 'income')
                                    <span class="badge bg-success">Gelir</span>
                                @elseif($transaction->type == 'expense')
                                    <span class="badge bg-danger">Gider</span>
                                @elseif($transaction->type == 'refund')
                                    <span class="badge bg-warning">İade</span>
                                @elseif($transaction->type == 'commission')
                                    <span class="badge bg-info">Komisyon</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($transaction->type) }}</span>
                                @endif
                            </td>
                            <td>{{ $transaction->count }}</td>
                            <td class="{{ $transaction->total >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
                                {{ number_format($transaction->total, 2) }} ₺
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Bu tarih aralığında işlem bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

