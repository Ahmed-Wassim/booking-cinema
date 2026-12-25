@extends('landlord.marketing.layout')

@section('title', 'Payment confirmed')

@push('head')
    <style>
        .payment-result{max-width:760px;margin:0 auto;padding:70px 0 90px}
        .payment-result-mark{width:52px;height:52px;display:grid;place-items:center;margin-bottom:24px;border:1px solid #56815e;color:#56815e;font-size:25px}
        .payment-result .lede{max-width:620px}
        @media(max-width:600px){.payment-result{padding:48px 0 64px}}
    </style>
@endpush

@section('content')
    <section class="hero payment-result">
        <div class="payment-result-mark" aria-hidden="true">&#10003;</div>
        <p class="eyebrow">Payment confirmed</p>
        <h1>Your payment is <em>in.</em></h1>
        <p class="lede">Your cinema registration is now with our team for setup. We’ll email you with the next steps.</p>
        <a class="btn btn-primary" href="{{ route('landing') }}">Return to CineBook</a>
    </section>
@endsection
