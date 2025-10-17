@extends('vendor.layout')

@section('title', 'Finans ve Ödemeler')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Finans ve Ödemeler</h2>
        <a href="{{ route('vendor.finance.payouts') }}" class="btn btn-primary">
            <i class="fas fa-money-bill-wave"></i> Ödeme Talebi
        </a>
    </div>

    <!-- Balance Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Mevcut Bakiye</h6>
                    <h3 class="mb-0">{{ number_format($balance, 2) }} ₺</h3>
                    <small>Çekilebilir bakiye</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Bekleyen Bakiye</h6>
                    <h3 class="mb-0">{{ number_format($pendingBalance, 2) }} ₺</h3>
                    <small>İşlemde olan tutar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Aylık Gelir</h6>
                    <h3 class="mb-0">{{ number_format($monthlyIncome, 2) }} ₺</h3>
                    <small>Bu ayki net gelir</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Komisyon</h6>
                    <h3 class="mb-0">{{ number_format($monthlyCommissions, 2) }} ₺</h3>
                    <small>Bu ayki komisyon</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Payouts -->
    @if($pendingPayouts->count() > 0)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Bekleyen Ödeme Talepleri</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Referans No</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingPayouts as $payout)
                        <tr>
                            <td>{{ $payout->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ number_format($payout->amount, 2) }} ₺</td>
                            <td>
                                @if($payout->status == 'pending')
                                    <span class="badge bg-warning">Beklemede</span>
                                @else
                                    <span class="badge bg-info">İşleniyor</span>
                                @endif
                            </td>
                            <td>{{ $payout->reference_number }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Transactions -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Son İşlemler</h5>
            <a href="{{ route('vendor.finance.transactions') }}" class="btn btn-sm btn-outline-primary">
                Tümünü Gör
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Tür</th>
                            <th>Açıklama</th>
                            <th>Tutar</th>
                            <th>Komisyon</th>
                            <th>Net Tutar</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                @if($transaction->type == 'income')
                                    <span class="badge bg-success">Gelir</span>
                                @elseif($transaction->type == 'expense')
                                    <span class="badge bg-danger">Gider</span>
                                @elseif($transaction->type == 'refund')
                                    <span class="badge bg-warning">İade</span>
                                @elseif($transaction->type == 'commission')
                                    <span class="badge bg-info">Komisyon</span>
                                @elseif($transaction->type == 'withdrawal')
                                    <span class="badge bg-primary">Çekim</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($transaction->type) }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $transaction->description }}
                                @if($transaction->order_id)
                                    <br><small class="text-muted">Sipariş #{{ $transaction->order_id }}</small>
                                @endif
                            </td>
                            <td>{{ number_format($transaction->amount, 2) }} ₺</td>
                            <td>{{ number_format($transaction->commission_amount, 2) }} ₺</td>
                            <td class="{{ $transaction->net_amount >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($transaction->net_amount, 2) }} ₺
                            </td>
                            <td>
                                @if($transaction->status == 'completed')
                                    <span class="badge bg-success">Tamamlandı</span>
                                @elseif($transaction->status == 'pending')
                                    <span class="badge bg-warning">Beklemede</span>
                                @elseif($transaction->status == 'failed')
                                    <span class="badge bg-danger">Başarısız</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($transaction->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Henüz işlem bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $transactions->links() }}
        </div>
    </div>
</div>

<style>
    .card {
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        border-radius: 10px;
        border: none;
    }
</style>
@endsection

