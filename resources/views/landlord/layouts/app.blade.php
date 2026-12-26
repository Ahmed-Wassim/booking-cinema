@php
    $locale = app()->getLocale();
    $isRtl  = in_array($locale, ['ar']);
    $dir    = $isRtl ? 'rtl' : 'ltr';
    $pendingRegistrationRequestsCount = \App\Models\RegistrationRequest::query()
        ->where('status', \App\Domain\Landlord\Enums\RegistrationRequestStatusEnum::PENDING->value)
        ->count();
    $pendingThemeRequestsCount = \App\Models\TenantThemeChangeRequest::query()
        ->where('status', \App\Domain\Landlord\Enums\ThemeChangeRequestStatusEnum::PENDING->value)
        ->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $dir }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <title>@yield('title', config('app.name', 'Dashboard'))</title>

    {{-- Bootstrap CSS (swap to RTL build when Arabic is active) --}}
    @if ($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Arabic: use a proper Arabic UI font --}}
    @if ($isRtl)
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @endif

    <link href="{{ asset('landlord/css/dashboard.css') }}?v={{ filemtime(public_path('landlord/css/dashboard.css')) }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="{{ $isRtl ? 'rtl' : '' }}">

    {{-- SIDEBAR --}}
    <div class="sidebar" id="sidebar">
        @include('landlord.layouts.partials.sidebar')
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- MAIN WRAPPER --}}
    <div class="main-wrapper" id="mainWrapper">

        <header class="topbar d-flex justify-content-between align-items-center px-3">
            @include('landlord.layouts.partials.header')
        </header>

        <nav class="board-nav" id="boardNav">
            <a href="{{ route('landlord.tenants.index') }}" class="{{ request()->routeIs('landlord.tenants.*') ? 'active' : '' }}">{{ __('landlord.Tenants') }}</a>
            <a href="{{ route('landlord.registration-requests.index') }}" class="{{ request()->routeIs('landlord.registration-requests.*') ? 'active' : '' }}">
                {{ __('landlord.Registration Requests') }}
                @if ($pendingRegistrationRequestsCount > 0)<span class="nav-badge">{{ $pendingRegistrationRequestsCount }}</span>@endif
            </a>
            <a href="{{ route('landlord.plans.index') }}" class="{{ request()->routeIs('landlord.plans.*') ? 'active' : '' }}">{{ __('landlord.Plans') }}</a>
            <a href="{{ route('landlord.payments.index') }}" class="{{ request()->routeIs('landlord.payments.*') ? 'active' : '' }}">{{ __('landlord.Payments') ?? 'Payments' }}</a>
            <a href="{{ route('landlord.users.index') }}" class="{{ request()->routeIs('landlord.users.*') ? 'active' : '' }}">{{ __('landlord.Users') }}</a>
            @can('viewAny', \App\Models\Template::class)
                <a href="{{ route('landlord.templates.index') }}" class="{{ request()->routeIs('landlord.templates.*') ? 'active' : '' }}">Templates</a>
            @endcan
            @can('viewAny', \App\Models\TenantThemeChangeRequest::class)
                <a href="{{ route('landlord.theme-change-requests.index') }}" class="{{ request()->routeIs('landlord.theme-change-requests.*') ? 'active' : '' }}">
                    Theme Requests
                    @if($pendingThemeRequestsCount > 0)
                        <span class="badge bg-warning text-dark ms-1">{{ $pendingThemeRequestsCount }}</span>
                    @endif
                </a>
            @endcan
        </nav>

        <main class="page-content">
            @foreach (['success', 'error', 'warning'] as $msg)
                @if(session($msg))
                    <div class="alert alert-{{ $msg === 'error' ? 'danger' : $msg }} alert-dismissible fade show">
                        <i class="bi bi-info-circle me-2"></i>{{ session($msg) }}
                        <button class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            @endforeach

            <div class="board-shell">
                <aside class="board-aside">
                    <h3>{{ config('app.name') }}</h3>
                    <p>{{ __('landlord.Landlord control room') ?? 'Landlord control room' }}</p>
                    <div class="meta"><span>{{ __('landlord.Tenants') }}</span><span>{{ request()->routeIs('landlord.tenants.*') ? '●' : '' }}</span></div>
                    <div class="meta"><span>{{ __('landlord.Plans') }}</span><span>{{ request()->routeIs('landlord.plans.*') ? '●' : '' }}</span></div>
                    <div class="meta"><span>{{ __('landlord.Registration Requests') }}</span><span>{{ $pendingRegistrationRequestsCount ?: (request()->routeIs('landlord.registration-requests.*') ? '●' : '') }}</span></div>
                    <div class="meta"><span>{{ __('landlord.Payments') ?? 'Payments' }}</span><span>{{ request()->routeIs('landlord.payments.*') ? '●' : '' }}</span></div>
                    <div class="meta"><span>{{ __('landlord.Users') }}</span><span>{{ request()->routeIs('landlord.users.*') ? '●' : '' }}</span></div>
                    @can('viewAny', \App\Models\Template::class)
                        <div class="meta"><span>Templates</span><span>{{ request()->routeIs('landlord.templates.*') ? '●' : '' }}</span></div>
                    @endcan
                    @can('viewAny', \App\Models\TenantThemeChangeRequest::class)
                        <div class="meta"><span>Theme Requests</span><span>{{ request()->routeIs('landlord.theme-change-requests.*') ? '●' : ($pendingThemeRequestsCount > 0 ? $pendingThemeRequestsCount : '') }}</span></div>
                    @endcan
                </aside>
                <div class="board-main">
                    @yield('content')
                </div>
            </div>
        </main>

        <footer class="page-footer d-flex justify-content-between px-3 py-2">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'AdminKit') }}</span>
            <span>Version 1.0.0</span>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="{{ asset('landlord/js/dashboard.js') }}"></script>

    @stack('scripts')
</body>

</html>
