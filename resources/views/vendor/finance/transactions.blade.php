@extends('vendor.layout')

@section('title', 'İşlem Geçmişi')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">İşlem Geçmişi</h2>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('vendor.finance.transactions') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label>Tür</label>
                        <select name="type" class="form-control">
                            <option value="">Tümü</option>
                            <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Gelir</option>
                            <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Gider</option>
                            <option value="refund" {{ request('type') == 'refund' ? 'selected' : '' }}>İade</option>
                            <option value="commission" {{ request('type') == 'commission' ? 'selected' : '' }}>Komisyon</option>
                            <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Çekim</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Durum</label>
                        <select name="status" class="form-control">
                            <option value="">Tümü</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Beklemede</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Tamamlandı</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Başarısız</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>İptal</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Başlangıç</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label>Bitiş</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary form-control">Filtrele</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Referans No</th>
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
                            <td><small>{{ $transaction->reference_number }}</small></td>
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
                            <td>-{{ number_format($transaction->commission_amount, 2) }} ₺</td>
                            <td class="{{ $transaction->net_amount >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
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
                            <td colspan="8" class="text-center">Henüz işlem bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection

