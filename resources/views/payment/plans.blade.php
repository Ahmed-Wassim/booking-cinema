@extends('landlord.marketing.layout')

@section('title', 'Choose a plan')

@section('content')
    <style>
        .payment-message {
            margin: 0 0 20px;
            padding: 14px 18px;
            border: 1px solid var(--line);
            background: var(--panel);
        }

        .payment-message.error { border-left: 3px solid var(--red); }
        .payment-message.success { border-left: 3px solid #56815e; }
        .payment-plan-selected { color: var(--red); font-size: 13px; }
        .payment-plan-form { margin-top: auto; }
        .payment-plan-form .btn { width: 100%; text-align: center; }
    </style>

    <section class="hero">
        <p class="eyebrow">Registration · Choose a plan</p>
        <h1>Choose a plan for your <em>cinema.</em></h1>
        <p class="lede">Review the available plans and continue to payment.</p>
    </section>

    @if (session('error'))
        <p class="payment-message error" role="alert">{{ session('error') }}</p>
    @endif
    @if (session('success'))
        <p class="payment-message success" role="status">{{ session('success') }}</p>
    @endif

    <section class="section" style="border-bottom:0;padding-top:24px">
        <div class="plans">
            @foreach ($plans as $plan)
                @php $isSelected = isset($selectedPlanId) && (int) $selectedPlanId === (int) $plan->id; @endphp
                <article class="plan {{ $isSelected ? 'featured' : '' }}">
                    @if ($isSelected)
                        <p class="payment-plan-selected">Selected plan</p>
                    @endif

                    <div class="plan-name">{{ $plan->name }}</div>
                    <div class="plan-price">
                        {{ number_format($plan->price, 2) }}
                        <small>{{ $plan->currency }} / {{ $plan->billing_interval }}</small>
                    </div>

                    @if ($plan->description)
                        <p class="plan-desc">{{ $plan->description }}</p>
                    @endif

                    <ul>
                        @foreach ($plan->features as $feature)
                            <li>
                                {{ ucwords(str_replace('_', ' ', $feature->feature_key->value ?? $feature->feature_key)) }}:
                                {{ $feature->feature_value }}
                            </li>
                        @endforeach
                    </ul>

                    <form class="payment-plan-form" action="{{ route('payment.pay', $plan) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn {{ $isSelected ? 'btn-primary' : 'btn-secondary' }}">
                            {{ $isSelected ? 'Continue to payment' : 'Choose this plan' }}
                        </button>
                    </form>
                </article>
            @endforeach
        </div>
    </section>
@endsection
