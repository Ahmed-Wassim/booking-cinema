@extends('landlord.layouts.app')

@section('title', 'Wassimo Payments')

@section('page-title', 'Wassimo Payments')
@section('page-subtitle', 'Per-cinema Wassimo Application credentials')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <p class="text-muted">
                Tenant <strong>{{ $tenant->id }}</strong> ·
                Domain <strong>{{ $tenant->domains->first()->domain ?? 'N/A' }}</strong> ·
                Webhook URL to register in Wassimo:
                <code>https://{{ $tenant->domains->first()->domain ?? '{tenant-domain}' }}/api/webhooks/wassimo</code>
            </p>

            <dl class="row">
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ $account?->status ?? 'not configured' }}</dd>
                <dt class="col-sm-3">Provider account</dt>
                <dd class="col-sm-9">{{ $account?->provider_account_id ?? '—' }}</dd>
                <dt class="col-sm-3">Method</dt>
                <dd class="col-sm-9">{{ $account?->payment_method ?? '—' }}</dd>
                <dt class="col-sm-3">Currencies</dt>
                <dd class="col-sm-9">{{ collect($account?->supported_currencies ?? [])->implode(', ') ?: '—' }}</dd>
                <dt class="col-sm-3">Methods</dt>
                <dd class="col-sm-9">{{ collect($account?->supported_methods ?? [])->implode(', ') ?: '—' }}</dd>
            </dl>

            <form action="{{ route('landlord.tenants.wassimo-account.update', $tenant->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Environment</label>
                    <select name="environment" class="form-select">
                        <option value="test" @selected(old('environment', $account?->environment) === 'test')>test</option>
                        <option value="live" @selected(old('environment', $account?->environment ?? 'live') === 'live')>live</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">API token (wpk_…)</label>
                    <input type="password" name="api_token" class="form-control" autocomplete="off"
                        placeholder="{{ $account?->api_token ? 'Configured — leave blank to keep' : 'Paste token issued by Wassimo, shown once' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Webhook secret (whsec_…)</label>
                    <input type="password" name="webhook_secret" class="form-control" autocomplete="off"
                        placeholder="{{ $account?->webhook_secret ? 'Configured — leave blank to keep' : 'Paste webhook secret issued by Wassimo' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment method (optional)</label>
                    <input type="text" name="payment_method" class="form-control" value="{{ old('payment_method', $account?->payment_method) }}"
                        placeholder="Leave blank for the provider default">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="pending" @selected(old('status', $account?->status) === 'pending')>pending</option>
                        <option value="active" @selected(old('status', $account?->status) === 'active')>active</option>
                        <option value="disabled" @selected(old('status', $account?->status) === 'disabled')>disabled</option>
                    </select>
                </div>

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('landlord.tenants.index') }}" class="btn btn-light">Back</a>
            </form>
        </div>
    </div>
@endsection
