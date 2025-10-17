@extends('vendor.layout')

@section('title', 'Ödeme Talepleri')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Ödeme Talepleri</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Balance Info -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Mevcut Bakiye</h6>
                    <h3>{{ number_format($availableBalance, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Çekilebilir Bakiye</h6>
                    <h3>{{ number_format($withdrawableBalance, 2) }} ₺</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#payoutModal">
                        <i class="fas fa-money-bill-wave"></i> Ödeme Talebi Oluştur
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payout History -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Ödeme Geçmişi</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Referans No</th>
                            <th>Tutar</th>
                            <th>Yöntem</th>
                            <th>Durum</th>
                            <th>İşlem Tarihi</th>
                            <th>Notlar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payouts as $payout)
                        <tr>
                            <td>{{ $payout->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ $payout->reference_number }}</td>
                            <td class="fw-bold">{{ number_format($payout->amount, 2) }} ₺</td>
                            <td>{{ $payout->payout_method }}</td>
                            <td>
                                @if($payout->status == 'completed')
                                    <span class="badge bg-success">Tamamlandı</span>
                                @elseif($payout->status == 'processing')
                                    <span class="badge bg-info">İşleniyor</span>
                                @elseif($payout->status == 'pending')
                                    <span class="badge bg-warning">Beklemede</span>
                                @elseif($payout->status == 'failed')
                                    <span class="badge bg-danger">Başarısız</span>
                                @else
                                    <span class="badge bg-secondary">İptal</span>
                                @endif
                            </td>
                            <td>
                                @if($payout->processed_at)
                                    {{ $payout->processed_at->format('d.m.Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $payout->notes }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Henüz ödeme talebi bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{ $payouts->links() }}
        </div>
    </div>
</div>

<!-- Payout Request Modal -->
<div class="modal fade" id="payoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('vendor.finance.request-payout') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Ödeme Talebi Oluştur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Çekilebilir Bakiye</label>
                        <input type="text" class="form-control" value="{{ number_format($withdrawableBalance, 2) }} ₺" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Çekim Tutarı <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control" min="100" max="{{ $withdrawableBalance }}" required>
                        <small class="text-muted">Minimum çekim tutarı: 100 ₺</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ödeme Yöntemi <span class="text-danger">*</span></label>
                        <select name="payout_method" class="form-control" required>
                            <option value="bank_transfer">Banka Havalesi</option>
                            <option value="eft">EFT</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notlar</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle"></i> 
                            Ödeme talebiniz 2-3 iş günü içerisinde işleme alınacaktır.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Talep Oluştur</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

