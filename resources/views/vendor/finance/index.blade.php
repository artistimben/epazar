@extends('vendor.layout')

@section('title', 'Finans & Ödeme')
@section('page-title', 'Finans & Ödeme')
@section('page-subtitle', 'Finansal durumunuzu takip edin')

@section('content')

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Toplam Gelir</h6>
                <h3 class="mb-0">₺{{ number_format($finance['totalRevenue'], 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Bekleyen Ödemeler</h6>
                <h3 class="mb-0 text-warning">₺{{ number_format($finance['pendingPayouts'], 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Ödenen Tutar</h6>
                <h3 class="mb-0 text-success">₺{{ number_format($finance['paidAmount'], 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <p class="text-muted">Detaylı finans raporları için <a href="{{ route('vendor.revenue-reports') }}">Gelir Raporları</a> sayfasını ziyaret edin.</p>
    </div>
</div>

@endsection
