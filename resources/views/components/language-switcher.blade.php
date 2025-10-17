<div class="dropdown">
    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown">
        @php
            $currentLocale = app()->getLocale();
            $locales = config('localization.supported_locales');
        @endphp
        {{ $locales[$currentLocale]['flag'] }} {{ $locales[$currentLocale]['name'] }}
    </button>
    <ul class="dropdown-menu" aria-labelledby="languageDropdown">
        @foreach($locales as $code => $locale)
        <li>
            <form method="POST" action="{{ route('language.switch') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $code }}">
                <button type="submit" class="dropdown-item {{ $currentLocale == $code ? 'active' : '' }}">
                    {{ $locale['flag'] }} {{ $locale['name'] }}
                </button>
            </form>
        </li>
        @endforeach
    </ul>
</div>

