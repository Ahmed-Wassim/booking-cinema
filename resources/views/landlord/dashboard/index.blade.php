@extends('landlord.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Landlord dashboard')
@section('page-subtitle', 'Your cinemas, requests, and revenue at a glance.')

@section('content')
@php
    $tenantsCount = \App\Models\Tenant::count();
    $requestsCount = \App\Models\RegistrationRequest::where('status', 'pending')->count();
    $plansCount = \App\Models\Plan::count();
    $recentTenants = \App\Models\Tenant::with('domains')->latest()->take(5)->get();
    $recentRequests = \App\Models\RegistrationRequest::latest()->take(4)->get();
@endphp

<div class="stat-grid">
    <div class="stat-box">
        <div class="stat-label">Active cinemas</div>
        <div class="stat-value">{{ $tenantsCount }}</div>
        <div class="stat-note">Tenants on the platform</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Pending requests</div>
        <div class="stat-value">{{ $requestsCount }}</div>
        <div class="stat-note">Waiting for review</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Plans</div>
        <div class="stat-value">{{ $plansCount }}</div>
        <div class="stat-note">Available subscription plans</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">This view</div>
        <div class="stat-value" style="font-size:28px;line-height:1.2">Lobby<br>Poster</div>
        <div class="stat-note">Option 4 style</div>
    </div>
</div>

@if ($featuredMovies->isNotEmpty())
    <div class="panel movie-shelf">
        <h3 class="panel-title">From the film catalog</h3>
        <div class="movie-shelf-grid">
            @foreach ($featuredMovies as $movie)
                <figure class="movie-shelf-item">
                    <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }} poster" loading="lazy">
                    <figcaption>{{ $movie['title'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
@endif

<div class="panel-grid">
    <div class="panel">
        <h3 class="panel-title">Recent tenants</h3>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Cinema</th>
                        <th>Domain</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTenants as $tenant)
                        <tr>
                            <td>{{ $tenant->name ?? $tenant->id }}</td>
                            <td class="muted">{{ optional($tenant->domains->first())->domain ?? '—' }}</td>
                            <td class="muted">{{ optional($tenant->created_at)->format('d M Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="muted">No tenants yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <h3 class="panel-title">Registration requests</h3>
        @forelse($recentRequests as $req)
            <div class="list-row">
                <strong>{{ $req->company_name ?? $req->name ?? 'Cinema request' }}</strong>
                <span>{{ $req->domain ?? '' }} · {{ ucfirst($req->status->value ?? $req->status ?? 'pending') }}</span>
            </div>
        @empty
            <div class="muted">No requests yet.</div>
        @endforelse
    </div>
</div>
@endsection
