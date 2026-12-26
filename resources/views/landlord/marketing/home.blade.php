@extends('landlord.marketing.layout')

@section('title', 'Cinema booking platform')

@section('content')
<section class="hero">
    <p class="eyebrow">The booking system behind your cinema</p>
    <h1>Your screens deserve a <em>full house.</em></h1>
    <div class="hero-bottom">
        <p class="lede">Give your cinema its own booking site. Set up your halls and showtimes, let customers pick seats, and take payments online.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-start">
            <a class="btn btn-primary" href="{{ route('register') }}">Start with a demo</a>
            <a class="btn btn-secondary" href="{{ route('landing.pricing') }}">See plans</a>
        </div>
        <ul style="list-style:none;margin:0;padding:0">
            <li style="padding:8px 0;border-bottom:1px solid var(--line);font-size:14px">One domain per cinema</li>
            <li style="padding:8px 0;border-bottom:1px solid var(--line);font-size:14px">Live seat selection before payment</li>
            <li style="padding:8px 0;font-size:14px">Plans and access controlled by you</li>
        </ul>
    </div>
    <div class="photo">
        <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1600&q=80" alt="Cinema auditorium">
    </div>
</section>

@include('landlord.marketing.partials.film-strip')

<section class="section">
    <p class="section-label">What the platform handles</p>
    <div class="features">
        <div class="feature">
            <div class="feature-num">Booking</div>
            <h3>A site for every cinema</h3>
            <p>Your cinema gets its own domain, showtimes, and seat map so customers can book without calling.</p>
        </div>
        <div class="feature">
            <div class="feature-num">Payments</div>
            <h3>Customers pay online</h3>
            <p>Checkout, confirmation, and booking records stay connected for every cinema.</p>
        </div>
        <div class="feature">
            <div class="feature-num">Control</div>
            <h3>Everything in one place</h3>
            <p>Manage movies, showtimes, halls, and bookings from a simple dashboard made for your cinema.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="split">
        <div class="shot">
            <img src="https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=1200&q=80" alt="Cinema seats">
        </div>
        <div>
            <p class="section-label">Built around the cinema floor</p>
            <h2>The booking flow matches how people choose seats.</h2>
            <p class="lede">Customers browse movies, pick a showtime, choose seats from the hall map, and pay. The cinema gets a clear record of every booking.</p>
            <a class="btn btn-secondary" href="{{ route('landing.features') }}">See features</a>
        </div>
    </div>
</section>

<section class="section">
    <p class="section-label">The journey</p>
    <h2 style="max-width:760px;margin-bottom:14px">From signup to your cinema, <em style="font-style:italic;color:var(--red)">live.</em></h2>
    <p class="lede" style="margin-bottom:30px">A clear path for every new cinema owner.</p>

    <div class="signup-path">
        <svg viewBox="0 0 920 560" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Tenant signup journey">
            <path d="M96 82 V108 H 700 C 790 108 790 180 700 180 H 210 C 120 180 120 290 210 290 H 700 C 790 290 790 400 700 400 H 210 C 120 400 120 500 210 500 H 640" stroke="var(--line)" stroke-width="6" stroke-linecap="round"/>
            <path d="M96 82 V108 H 700 C 790 108 790 180 700 180 H 210 C 120 180 120 290 210 290 H 700 C 790 290 790 400 700 400 H 210 C 120 400 120 500 210 500 H 640" pathLength="1" stroke="var(--red)" stroke-width="6" stroke-linecap="round" stroke-dasharray="1" stroke-dashoffset="1">
                <animate attributeName="stroke-dashoffset" values="1;0;0" keyTimes="0;.8333;1" dur="12s" repeatCount="indefinite"/>
                <animate attributeName="opacity" values="0;1;1;0;0" keyTimes="0;.025;.8333;.8583;1" dur="12s" repeatCount="indefinite"/>
            </path>

            <circle r="18" fill="var(--red)" opacity=".10"><animateMotion calcMode="linear" keyPoints="0;1;1" keyTimes="0;.8083;1" dur="12s" repeatCount="indefinite" path="M96 82 V108 H 700 C 790 108 790 180 700 180 H 210 C 120 180 120 290 210 290 H 700 C 790 290 790 400 700 400 H 210 C 120 400 120 500 210 500 H 640"/><animate attributeName="opacity" values="0;.10;.10;0;0" keyTimes="0;.025;.8333;.8583;1" dur="12s" repeatCount="indefinite"/></circle>
            <circle r="8" fill="var(--red)" opacity=".85"><animateMotion calcMode="linear" keyPoints="0;1;1" keyTimes="0;.8083;1" dur="12s" repeatCount="indefinite" path="M96 82 V108 H 700 C 790 108 790 180 700 180 H 210 C 120 180 120 290 210 290 H 700 C 790 290 790 400 700 400 H 210 C 120 400 120 500 210 500 H 640"/><animate attributeName="opacity" values="0;.85;.85;0;0" keyTimes="0;.025;.8333;.8583;1" dur="12s" repeatCount="indefinite"/></circle>

            <g transform="translate(96,56)"><circle r="26" fill="var(--panel)" stroke="var(--ink)" stroke-width="1.8"/><path d="M-8 10V-2l8-6 8 6v12" stroke="var(--ink)" stroke-width="1.6"/><path d="M-3 10v-5h6v5" stroke="var(--ink)" stroke-width="1.6"/></g>
            <text x="140" y="52" font-family="Fraunces, serif" font-size="28" fill="var(--ink)">1. Create your account</text>
            <text x="140" y="78" font-family="Public Sans, sans-serif" font-size="14" fill="var(--muted)">Cinema name, subdomain, your email and password.</text>

            <g transform="translate(740,180)"><circle r="26" fill="var(--panel)" stroke="var(--ink)" stroke-width="1.8"/><rect x="-11" y="-8" width="22" height="16" rx="2" stroke="var(--ink)" stroke-width="1.6"/><path d="M-11 -2h22" stroke="var(--ink)" stroke-width="1.6"/><path d="M4 4h4" stroke="var(--red)" stroke-width="1.6" stroke-linecap="round"/></g>
            <text x="400" y="232" font-family="Fraunces, serif" font-size="28" fill="var(--ink)">2. Choose a plan &amp; pay</text>
            <text x="400" y="258" font-family="Public Sans, sans-serif" font-size="14" fill="var(--muted)">Pick the plan that fits and complete payment.</text>

            <g transform="translate(150,400)"><circle r="26" fill="var(--panel)" stroke="var(--ink)" stroke-width="1.8"/><path d="M-10 -6h20v16h-20z" stroke="var(--ink)" stroke-width="1.6"/><path d="M-5 1l3 3 7-8" stroke="var(--red)" stroke-width="1.6" stroke-linecap="round"/></g>
            <text x="194" y="452" font-family="Fraunces, serif" font-size="28" fill="var(--ink)">3. We review and approve</text>
            <text x="194" y="478" font-family="Public Sans, sans-serif" font-size="14" fill="var(--muted)">Your request is checked and your cinema space is created.</text>

            <g transform="translate(660,500)"><circle r="28" fill="var(--soft)" stroke="var(--red)" stroke-width="1.8"/><path d="M-10 -8h20v16h-20z" stroke="var(--red)" stroke-width="1.6"/><path d="M-4 0h8M0 -4v8" stroke="var(--red)" stroke-width="1.6" stroke-linecap="round"/></g>
            <text x="430" y="548" font-family="Fraunces, serif" font-size="28" fill="var(--red)">4. Your cinema goes live</text>
        </svg>
    </div>

    <div class="journey-steps-mobile">
        <div class="journey-step"><div class="journey-step-n">1</div><div><h3>Create your account</h3><p>Cinema name, subdomain, your email and password.</p></div></div>
        <div class="journey-step"><div class="journey-step-n">2</div><div><h3>Choose a plan &amp; pay</h3><p>Pick the plan that fits and complete payment.</p></div></div>
        <div class="journey-step"><div class="journey-step-n">3</div><div><h3>We review and approve</h3><p>Your request is checked and your cinema space is created.</p></div></div>
        <div class="journey-step"><div class="journey-step-n">4</div><div><h3>Your cinema goes live</h3><p>Sign in, add movies and showtimes, and start selling tickets.</p></div></div>
    </div>

    <div class="joy-banner">
        <p><strong>Simple for customers. Calm for operators.</strong><br><span style="color:var(--muted)">One platform, from first click to the final credits.</span></p>
        <a class="btn btn-primary" href="{{ route('register') }}">Start the journey</a>
    </div>
</section>

<section class="section">
    <p class="section-label">At a glance</p>
    <div class="stats">
        <div class="stat"><div class="stat-value">Own</div><div class="stat-label">Booking site for your cinema</div></div>
        <div class="stat"><div class="stat-value">Live</div><div class="stat-label">Seat selection and checkout</div></div>
        <div class="stat"><div class="stat-value">Easy</div><div class="stat-label">Movies, halls, and showtimes</div></div>
        <div class="stat"><div class="stat-value">Fast</div><div class="stat-label">From signup to go-live</div></div>
    </div>
</section>

<section class="section" style="border-bottom:0;padding-bottom:0">
    <div class="cta">
        <div>
            <p class="section-label">Ready when you are</p>
            <h2>Start with one cinema. Add more later.</h2>
            <p>Create your account, choose a plan, and let customers book from your own cinema site.</p>
        </div>
        <div>
            <a class="btn btn-primary" href="{{ route('register') }}">Create account</a>
        </div>
    </div>
</section>
@endsection
