@extends('landlord.marketing.layout')

@section('title', 'Features')

@section('content')
<section class="hero">
    <p class="eyebrow">Features</p>
    <h1>Everything a cinema needs to <em>sell seats.</em></h1>
    <div class="hero-bottom">
        <p class="lede">CineBook covers the booking flow for customers and the control panel for operators.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('register') }}">Get started</a>
            <a class="btn btn-secondary" href="{{ route('landing.pricing') }}">See pricing</a>
        </div>
        <div class="muted" style="font-size:14px;color:var(--muted)">Built for one cinema or a whole network.</div>
    </div>
</section>

@include('landlord.marketing.partials.film-strip')

<section class="section">
    <div class="split">
        <div>
            <p class="section-label">For customers</p>
            <h2>A booking site that feels simple.</h2>
            <p class="lede">Customers browse movies, pick a showtime, choose seats, and pay online. No calls, no confusion.</p>
        </div>
        <div class="shot">
            <img src="https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=1200&q=80" alt="Film projector">
        </div>
    </div>
</section>

<section class="section">
    <p class="section-label">For cinema owners</p>
    <div class="features">
        <div class="feature">
            <div class="feature-num">Your space</div>
            <h3>Your own cinema site</h3>
            <p>Get your own subdomain, booking page, and dashboard for your cinema.</p>
        </div>
        <div class="feature">
            <div class="feature-num">Plans</div>
            <h3>Clear pricing</h3>
            <p>Pick a plan that fits your cinema and change it as you grow.</p>
        </div>
        <div class="feature">
            <div class="feature-num">Control</div>
            <h3>One dashboard</h3>
            <p>Manage movies, showtimes, halls, and bookings in one place.</p>
        </div>
    </div>
</section>

<section class="section" style="border-bottom:0;padding-bottom:0">
    <div class="split">
        <div class="shot">
            <img src="https://images.unsplash.com/photo-1595769816263-9b910be24d5f?auto=format&fit=crop&w=1200&q=80" alt="Cinema theatre">
        </div>
        <div>
            <p class="section-label">Ready to go</p>
            <h2>Set up a cinema in minutes.</h2>
            <p class="lede">Create the tenant, add the program, and share the booking link.</p>
            <a class="btn btn-primary" href="{{ route('register') }}">Create account</a>
        </div>
    </div>
</section>
@endsection
