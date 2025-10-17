@extends('vendor.layout')

@section('title', 'Dil ve Para Birimi Ayarları')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Dil ve Para Birimi Ayarları</h2>

    <div class="row">
        <!-- Language Settings -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-language"></i> Dil Ayarları</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Mağazanızın varsayılan dilini ve desteklenen dilleri yönetin.</p>
                    
                    <h6 class="mb-3">Mevcut Dil:</h6>
                    <div class="mb-3">
                        @php
                            $currentLocale = app()->getLocale();
                            $locales = config('localization.supported_locales');
                        @endphp
                        <div class="alert alert-info">
                            <strong>{{ $locales[$currentLocale]['flag'] }} {{ $locales[$currentLocale]['name'] }}</strong>
                        </div>
                    </div>

                    <h6 class="mb-3">Desteklenen Diller:</h6>
                    <div class="list-group">
                        @foreach($locales as $code => $locale)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span style="font-size: 24px;">{{ $locale['flag'] }}</span>
                                <strong class="ms-2">{{ $locale['name'] }}</strong>
                                <span class="badge bg-secondary ms-2">{{ strtoupper($code) }}</span>
                            </div>
                            @if($currentLocale == $code)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <form method="POST" action="{{ route('language.switch') }}">
                                    @csrf
                                    <input type="hidden" name="locale" value="{{ $code }}">
                                    <button type="submit" class="btn btn-sm btn-primary">Kullan</button>
                                </form>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Currency Settings -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-coins"></i> Para Birimi Ayarları</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Mağazanızın para birimini ve döviz kurlarını yönetin.</p>
                    
                    <h6 class="mb-3">Mevcut Para Birimi:</h6>
                    <div class="mb-3">
                        @php
                            use App\Helpers\CurrencyHelper;
                            $currentCurrency = CurrencyHelper::getCurrentCurrency();
                            $symbol = CurrencyHelper::getSymbol($currentCurrency);
                        @endphp
                        <div class="alert alert-info">
                            <strong>{{ $symbol }} {{ $currentCurrency }}</strong>
                        </div>
                    </div>

                    <h6 class="mb-3">Desteklenen Para Birimleri:</h6>
                    <div class="list-group">
                        @foreach(config('localization.exchange_rates') as $currency => $rate)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ CurrencyHelper::getSymbol($currency) }} {{ $currency }}</strong>
                                <span class="badge bg-secondary ms-2">Kur: {{ $rate }}</span>
                            </div>
                            @if($currentCurrency == $currency)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <form method="POST" action="{{ route('currency.switch') }}">
                                    @csrf
                                    <input type="hidden" name="currency" value="{{ $currency }}">
                                    <button type="submit" class="btn btn-sm btn-primary">Kullan</button>
                                </form>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Not:</strong> Döviz kurları günlük olarak güncellenir. Gerçek zamanlı kurlar için API entegrasyonu yapılabilir.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Example Usage -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Kullanım Örneği</h5>
        </div>
        <div class="card-body">
            <p>Fiyatlar otomatik olarak seçilen para birimine çevrilir:</p>
            
            <div class="row">
                <div class="col-md-3">
                    <div class="card bg-light">
                        <div class="card-body">
                            <small class="text-muted">Örnek Fiyat (TRY)</small>
                            <h4>1.000,00 ₺</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-light">
                        <div class="card-body">
                            <small class="text-muted">USD Karşılığı</small>
                            <h4>{{ CurrencyHelper::format(1000, 'USD') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-light">
                        <div class="card-body">
                            <small class="text-muted">EUR Karşılığı</small>
                            <h4>{{ CurrencyHelper::format(1000, 'EUR') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-light">
                        <div class="card-body">
                            <small class="text-muted">SAR Karşılığı</small>
                            <h4>{{ CurrencyHelper::format(1000, 'SAR') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

