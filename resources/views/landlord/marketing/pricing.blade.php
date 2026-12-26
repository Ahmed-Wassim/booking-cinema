@extends('landlord.marketing.layout')

@section('title', 'Pricing')

@section('content')
<section class="hero">
    <p class="eyebrow">Pricing</p>
    <h1>Plans for one cinema or <em>many.</em></h1>
    <div class="hero-bottom">
        <p class="lede">Pick a plan for your cinema. Change it when you grow.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('register') }}">Get started</a>
        </div>
        <div style="font-size:14px;color:var(--muted)">All plans include a booking site, seat map, and online payments.</div>
    </div>
</section>

@include('landlord.marketing.partials.film-strip')

<section class="section" style="border-bottom:0;padding-bottom:0">
    <div class="plans">
        @forelse($plans as $plan)
            <article class="plan {{ $loop->iteration === 2 ? 'featured' : '' }}">
                <div class="plan-name">{{ $plan->name }}</div>
                <div class="plan-price">
                    {{ number_format($plan->price, 2) }} <small>{{ $plan->currency ?? '' }} / {{ $plan->billing_interval }}</small>
                </div>
                <p class="plan-desc">{{ $plan->description ?: 'A clear plan for cinema operators.' }}</p>
                <ul>
                    <li>Own booking site per cinema</li>
                    <li>Seat selection and online payments</li>
                    <li>Your cinema dashboard</li>
                    <li>{{ ucfirst($plan->billing_interval) }} billing</li>
                </ul>
                <a class="btn {{ $loop->iteration === 2 ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('register', ['plan_id' => $plan->id]) }}">Choose {{ $plan->name }}</a>
            </article>
        @empty
            <article class="plan">
                <div class="plan-name">Starter</div>
                <div class="plan-price">$29 <small>/ month</small></div>
                <p class="plan-desc">For a small cinema getting started.</p>
                <ul><li>1 tenant</li><li>Seat map and bookings</li><li>Email support</li></ul>
                <a class="btn btn-secondary" href="{{ route('register') }}">Choose Starter</a>
            </article>
            <article class="plan featured">
                <div class="plan-name">Growth</div>
                <div class="plan-price">$79 <small>/ month</small></div>
                <p class="plan-desc">For busy cinemas with staff.</p>
                <ul><li>Roles and reports</li><li>Priority support</li><li>Everything in Starter</li></ul>
                <a class="btn btn-primary" href="{{ route('register') }}">Choose Growth</a>
            </article>
            <article class="plan">
                <div class="plan-name">Enterprise</div>
                <div class="plan-price">$199 <small>/ month</small></div>
                <p class="plan-desc">For several locations.</p>
                <ul><li>Multiple locations</li><li>Onboarding</li><li>Dedicated support</li></ul>
                <a class="btn btn-secondary" href="{{ route('register') }}">Talk to us</a>
            </article>
        @endforelse
    </div>
</section>
@endsection
