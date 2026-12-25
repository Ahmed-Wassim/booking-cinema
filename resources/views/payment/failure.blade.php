@extends('landlord.marketing.layout')

@section('title', 'Payment not completed')

@push('head')
    <style>
        .payment-result{max-width:760px;margin:0 auto;padding:70px 0 90px}
        .payment-result-mark{width:52px;height:52px;display:grid;place-items:center;margin-bottom:24px;border:1px solid var(--red);color:var(--red);font-size:25px}
        .payment-result .lede{max-width:620px}
        @media(max-width:600px){.payment-result{padding:48px 0 64px}}
    </style>
@endpush

@section('content')
    <section class="hero payment-result">
        <div class="payment-result-mark" aria-hidden="true">&times;</div>
        <p class="eyebrow">Payment not completed</p>
        <h1>Let’s try <em>again.</em></h1>
        <p class="lede">The payment provider didn’t confirm this payment. You can review your plan and try another payment method.</p>
        <a class="btn btn-primary" href="{{ route('payment.plans') }}">Back to plans</a>
    </section>
@endsection
