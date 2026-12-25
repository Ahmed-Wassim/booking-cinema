@extends('landlord.layouts.app')

@section('title', 'Plans')

@section('page-title', 'Plans')
@section('page-subtitle', 'Subscription plans for your cinema tenants. Pick a plan, change it later, keep pricing clear.')

@section('page-actions')
    @can('create', \App\Models\Plan::class)
    <a href="{{ route('landlord.plans.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add plan
    </a>
    @endcan
@endsection

@section('content')
    <div class="plan-grid">
        @forelse($plans as $plan)
            <article class="plan-card">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                    <div>
                        <h2 class="plan-name">{{ $plan->name }}</h2>
                        <div class="plan-meta">{{ $plan->description ?: 'A clear plan for cinema operators.' }}</div>
                    </div>
                    <span class="badge text-bg-light border text-capitalize">{{ $plan->billing_interval }}</span>
                </div>

                <div class="plan-price">
                    {{ number_format($plan->price, 2) }} <small>{{ $plan->currency ?? '' }} / {{ $plan->billing_interval }}</small>
                </div>

                <ul class="plan-features">
                    <li>Own booking site per cinema</li>
                    <li>Seat selection and online payments</li>
                    <li>Manage tenants from landlord dashboard</li>
                </ul>

                <div class="plan-actions">
                    @can('update', $plan)
                    <a href="{{ route('landlord.plans.edit', $plan->id) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil-square me-1"></i> Edit
                    </a>
                    @endcan

                    @can('delete', $plan)
                    <form action="{{ route('landlord.plans.destroy', $plan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this plan?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </form>
                    @endcan
                </div>
            </article>
        @empty
            <div class="card">
                <div class="card-body text-muted">No plans found.</div>
            </div>
        @endforelse
    </div>
@endsection
