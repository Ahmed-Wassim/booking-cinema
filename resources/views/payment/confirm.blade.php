@extends('landlord.marketing.layout')

@section('title', 'Review your plan')

@push('head')
    <style>
        .section.payment-confirm { max-width: 680px; margin: 0 auto; padding: 24px 0 52px; border-bottom: 0; }
        .payment-confirm .plan { padding: 36px; }
        .payment-confirm .section-label { margin-top: 28px; margin-bottom: 8px; }
        .payment-confirm .plan-price { font-size: clamp(38px, 7vw, 52px); }
        .payment-confirm form { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        @media (max-width: 600px) {
            .section.payment-confirm { padding-top: 16px; }
            .payment-confirm .plan { padding: 24px; }
            .payment-confirm form .btn { width: 100%; text-align: center; }
        }
    </style>
@endpush

@section('content')
    <section class="hero">
        <p class="eyebrow">Registration · Review before payment</p>
        <h1>Review your <em>plan.</em></h1>
        <p class="lede">Confirm the amount before continuing to the payment provider.</p>
    </section>

    <section class="section payment-confirm">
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
