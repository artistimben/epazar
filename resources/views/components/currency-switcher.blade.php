<div class="dropdown">
    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="currencyDropdown" data-bs-toggle="dropdown">
        @php
            use App\Helpers\CurrencyHelper;
            $currentCurrency = CurrencyHelper::getCurrentCurrency();
            $symbol = CurrencyHelper::getSymbol($currentCurrency);
        @endphp
        {{ $symbol }} {{ $currentCurrency }}
    </button>
    <ul class="dropdown-menu" aria-labelledby="currencyDropdown">
        @foreach(config('localization.exchange_rates') as $currency => $rate)
        <li>
            <form method="POST" action="{{ route('currency.switch') }}">
                @csrf
                <input type="hidden" name="currency" value="{{ $currency }}">
                <button type="submit" class="dropdown-item {{ $currentCurrency == $currency ? 'active' : '' }}">
                    {{ CurrencyHelper::getSymbol($currency) }} {{ $currency }}
                </button>
            </form>
        </li>
        @endforeach
    </ul>
</div>

