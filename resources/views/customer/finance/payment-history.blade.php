@extends('customer.layout')

@section('customer_content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-clock-history me-2"></i>Ödeme Geçmişi</h2>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Ödeme</h6>
                    <h4 class="mb-0">{{ $stats['total_payments'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title">Toplam Tutar</h6>
                    <h4 class="mb-0">{{ number_format($stats['total_amount'], 2) }} ₺</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h6 class="card-title">Başarısız</h6>
                    <h4 class="mb-0">{{ $stats['failed_payments'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title">İade Edilen</h6>
                    <h4 class="mb-0">{{ number_format($stats['refunded_amount'], 2) }} ₺</h4>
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
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Bekliyor</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Başarısız</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>İade</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Başlangıç</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bitiş</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary d-block w-100">Filtrele</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment List -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>İşlem No</th>
                            <th>Sipariş</th>
                            <th>Yöntem</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                            <td><small>{{ $payment->transaction_id }}</small></td>
                            <td>
                                @if($payment->order)
                                    <a href="{{ route('customer.orders.show', $payment->order_id) }}">
                                        #{{ $payment->order_id }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                {{ $payment->payment_method }}
                                @if($payment->card_last4)
                                    <br><small class="text-muted">**** {{ $payment->card_last4 }}</small>
                                @endif
                            </td>
                            <td><strong>{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</strong></td>
                            <td>
                                @php
                                    $badge = match($payment->status) {
                                        'completed' => 'bg-success',
                                        'pending' => 'bg-warning',
                                        'failed' => 'bg-danger',
                                        'refunded' => 'bg-info',
                                        'cancelled' => 'bg-secondary',
                                        default => 'bg-secondary'
                                    };
                                    $text = match($payment->status) {
                                        'completed' => 'Tamamlandı',
                                        'pending' => 'Bekliyor',
                                        'failed' => 'Başarısız',
                                        'refunded' => 'İade Edildi',
                                        'cancelled' => 'İptal',
                                        default => $payment->status
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $text }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Ödeme kaydı bulunmamaktadır.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
