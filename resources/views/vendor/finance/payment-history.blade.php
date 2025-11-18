@extends('vendor.layout')

@section('title', 'Ödeme Geçmişi')
@section('page-title', 'Ödeme Geçmişi')
@section('page-subtitle', 'Yapılan ödemelerin geçmişi')

@section('content')

<div class="card">
    <div class="card-body">
        @if($payments->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th class="text-end">Tutar</th>
                        <th>Durum</th>
                        <th>Ödeme Yöntemi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('d.m.Y H:i') }}</td>
                        <td class="text-end"><strong>₺{{ number_format($payment->amount, 2) }}</strong></td>
                        <td>
                            <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : 'warning' }}">
                                {{ $payment->status }}
                            </span>
                        </td>
                        <td>{{ $payment->payment_method ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $payments->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-wallet2 fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz ödeme geçmişi bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection

