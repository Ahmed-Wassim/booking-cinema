@php
    use App\Http\Controllers\Landlord\LocaleController;
    $locales  = LocaleController::locales();
    $current  = collect($locales)->firstWhere('active', true);
@endphp

<div class="dropdown lang-switcher">
    <button
        class="lang-switcher-btn"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        aria-label="{{ __('landlord.Language') }}"
        id="langDropdown">
        <i class="bi bi-translate"></i>
        <span class="lang-code">{{ strtoupper($current['code'] ?? 'EN') }}</span>
        <i class="bi bi-chevron-down lang-chevron"></i>
    </button>

    <ul class="dropdown-menu dropdown-menu-end lang-dropdown shadow-sm" aria-labelledby="langDropdown">
        <li class="lang-dropdown-header">{{ __('landlord.Select Language') }}</li>
        @foreach ($locales as $locale)
            <li>
                <a href="{{ $locale['url'] }}"
                   class="lang-option {{ $locale['active'] ? 'active' : '' }}"
                   dir="{{ $locale['rtl'] ? 'rtl' : 'ltr' }}">
                    <span class="lang-option-text">
                        <span class="lang-option-native">{{ $locale['native'] }}</span>
                        <span class="lang-option-name">{{ $locale['name'] }}</span>
                    </span>
                    @if($locale['active'])
                        <i class="bi bi-check2 lang-option-check ms-auto"></i>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</div>
