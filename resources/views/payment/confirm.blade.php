@extends('landlord.marketing.layout')

@section('title', 'Review your plan')

@section('content')
    <section class="hero">
        <p class="eyebrow">Registration · Review before payment</p>
        <h1>Review your <em>plan.</em></h1>
        <p class="lede">Confirm the amount before continuing to the payment provider.</p>
    </section>

    <section class="section" style="border-bottom:0;padding-top:24px;max-width:680px">
        <article class="plan featured">
            <div class="plan-name">{{ $plan->name }}</div>
            @if ($plan->description)
                <p class="plan-desc">{{ $plan->description }}</p>
            @endif

            <p class="section-label">Due today</p>
            <div class="plan-price">
                {{ number_format($plan->price, 2) }}
                <small>{{ $plan->currency ?? config('wassimo-payment.default_currency', 'AED') }}</small>
            </div>
            <p class="lede">Billed {{ $plan->billing_interval }}.</p>

            <form action="{{ route('payment.pay', $plan) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">Continue to secure payment</button>
                <a href="{{ route('payment.plans') }}" class="btn btn-secondary">Choose another plan</a>
            </form>
        </article>
    </section>
@endsection
