@extends('customer.layout')

@section('customer_content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-wallet2 me-2"></i>Krediler & Puanlar</h2>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Kullanılabilir Bakiye</h6>
                    <h3 class="mb-0">{{ number_format($credit->balance, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Kazanılan</h6>
                    <h3 class="mb-0">{{ number_format($credit->total_earned, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Harcanan</h6>
                    <h3 class="mb-0">{{ number_format($credit->total_spent, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title">Puan Bakiyesi</h6>
                    <h3 class="mb-0">{{ number_format($credit->points) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">İşlem Geçmişi</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Açıklama</th>
                            <th>Tip</th>
                            <th>Tutar</th>
                            <th>Puan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ $transaction->description }}</td>
                            <td>
                                @php
                                    $badge = match($transaction->type) {
                                        'earned' => 'bg-success',
                                        'spent' => 'bg-danger',
                                        'refund' => 'bg-info',
                                        'expired' => 'bg-secondary',
                                        default => 'bg-secondary'
                                    };
                                    $text = match($transaction->type) {
                                        'earned' => 'Kazanılan',
                                        'spent' => 'Harcanan',
                                        'refund' => 'İade',
                                        'expired' => 'Süresi Dolmuş',
                                        default => $transaction->type
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $text }}</span>
                            </td>
                            <td class="{{ $transaction->type == 'earned' || $transaction->type == 'refund' ? 'text-success' : 'text-danger' }}">
                                {{ $transaction->type == 'earned' || $transaction->type == 'refund' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }} ₺
                            </td>
                            <td>{{ $transaction->points > 0 ? '+'.$transaction->points : '' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Henüz işlem bulunmamaktadır.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
