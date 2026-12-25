@extends('landlord.marketing.layout')

@section('title', 'Checking payment')

@push('head')
    <style>
        .payment-result{max-width:760px;margin:0 auto;padding:70px 0 90px}
        .payment-loader{width:44px;height:44px;margin-bottom:24px;border:2px solid var(--line);border-top-color:var(--red);border-radius:50%;animation:payment-spin .8s linear infinite}
        .payment-result .lede{max-width:620px}
        @keyframes payment-spin{to{transform:rotate(360deg)}}
        @media(max-width:600px){.payment-result{padding:48px 0 64px}}
        @media(prefers-reduced-motion:reduce){.payment-loader{animation:none}}
    </style>
@endpush

@section('content')
    <section class="hero payment-result" aria-live="polite">
        <div id="payment-checking">
            <div class="payment-loader" aria-hidden="true"></div>
            <p class="eyebrow">Checking payment</p>
            <h1>One moment, <em>please.</em></h1>
            <p class="lede">We’re waiting for the payment provider to confirm your result.</p>
        </div>
        <div id="payment-pending" hidden>
            <p class="eyebrow">Payment pending</p>
            <h1>Still waiting for <em>confirmation.</em></h1>
            <p class="lede">Your payment hasn’t reached a final status yet. Check again before starting another payment.</p>
            <button class="btn btn-primary" id="payment-check-again" type="button">Check again</button>
        </div>
    </section>

    <script>
        (() => {
            const statusUrl = @json(route('payment.status'));
            const resultUrl = @json(route('payment.success'));
            const checking = document.getElementById('payment-checking');
            const pending = document.getElementById('payment-pending');
            let startedAt = Date.now();

            async function checkPayment() {
                try {
                    const response = await fetch(statusUrl, {
                        headers: { Accept: 'application/json' },
                        cache: 'no-store',
                    });
                    const result = response.ok ? await response.json() : null;

                    if (result?.status === 'success' || result?.status === 'failed') {
                        window.location.replace(resultUrl);
                        return;
                    }
                } catch {}

                if (Date.now() - startedAt >= 30000) {
                    checking.hidden = true;
                    pending.hidden = false;
                    return;
                }

                window.setTimeout(checkPayment, 2000);
            }

            document.getElementById('payment-check-again').addEventListener('click', () => {
                startedAt = Date.now();
                pending.hidden = true;
                checking.hidden = false;
                void checkPayment();
            });

            void checkPayment();
        })();
    </script>
@endsection
