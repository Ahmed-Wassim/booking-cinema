@extends('landlord.marketing.layout')

@section('title', 'Register your cinema')

@push('head')
    @foreach ($templates as $tpl)
        <link href="{{ $tpl->google_fonts_url }}" rel="stylesheet">
    @endforeach
@endpush

@section('content')
    <style>
        .registration-page {
            --bg-color: var(--paper);
            --surface-color: var(--panel);
            --surface-border: var(--line);
            --text-primary: var(--ink);
            --text-muted: var(--muted);
            --accent-primary: var(--red);
            --radius-md: 0px;
        }

        .auth-container {
            min-height: 0;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 32px 0 72px;
            background: transparent;
        }

        .wizard-wrap {
            width: 100%;
            max-width: 1180px;
            transition: max-width 0.3s ease;
        }

        .wizard-wrap.step-1 {
            max-width: 560px;
        }

        .auth-card {
            width: 100%;
            padding: 36px;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .auth-logo {
            font-size: 2rem;
            margin-bottom: 6px;
            display: inline-block;
        }

        .auth-subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .stepper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 0 auto 28px;
            max-width: 420px;
        }

        .step-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: var(--text-muted);
            background: rgba(255, 255, 255, 0.04);
            cursor: pointer;
            transition: all 0.2s;
        }

        .step-pill.active {
            color: #fff;
            border-color: var(--accent-primary);
            background: rgba(139, 92, 246, 0.22);
        }

        .step-pill.done {
            color: #86efac;
            border-color: rgba(134, 239, 172, 0.4);
            background: rgba(34, 197, 94, 0.12);
        }

        .step-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            background: rgba(255, 255, 255, 0.12);
        }

        .step-line {
            width: 32px;
            height: 1px;
            background: rgba(255, 255, 255, 0.18);
        }

        .step-pane {
            display: none;
        }

        .step-pane.active {
            display: block;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
        }

        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            margin-bottom: 7px;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-primary);
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-md);
            color: white;
            font-family: inherit;
            font-size: 0.96rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.25);
        }

        .form-control::placeholder { color: rgba(255, 255, 255, 0.32); }

        .domain-input-group { display: flex; align-items: center; }
        .domain-input-group .form-control { border-top-right-radius: 0; border-bottom-right-radius: 0; }
        .domain-suffix {
            padding: 11px 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--surface-border);
            border-left: none;
            border-top-right-radius: var(--radius-md);
            border-bottom-right-radius: var(--radius-md);
            color: var(--text-muted);
            font-size: 0.92rem;
            white-space: nowrap;
        }

        .alert {
            padding: 14px 16px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            font-size: 0.88rem;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #FCA5A5;
        }

        .alert-error ul { margin-top: 6px; margin-left: 18px; list-style-type: disc; }

        /* ── Step 2: Filter bar & Template Grid ── */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            margin-bottom: 24px;
        }

        .filter-btn {
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-muted);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-btn:hover { color: #fff; border-color: rgba(255, 255, 255, 0.35); }
        .filter-btn.active {
            background: var(--accent-primary);
            border-color: var(--accent-primary);
            color: #fff;
        }

        .tpl-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .tpl-card {
            border-radius: 14px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
        }

        .tpl-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.28);
        }

        .tpl-card.selected {
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3), 0 18px 34px rgba(0, 0, 0, 0.35);
        }

        /* Mini live-rendered template preview using real CSS vars + fonts */
        .tpl-preview {
            height: 185px;
            padding: 12px;
            background: var(--t-bg);
            color: var(--t-ink);
            font-family: var(--t-font-body), sans-serif;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .tpl-preview-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--t-line);
            font-size: 10px;
        }

        .tpl-preview-brand {
            font-family: var(--t-font-display), serif;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--t-accent);
        }

        .tpl-preview-nav {
            display: flex;
            gap: 6px;
            font-size: 8px;
            color: var(--t-muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .tpl-preview-hero {
            padding: 8px 0;
        }

        .tpl-preview-title {
            font-family: var(--t-font-display), serif;
            font-size: 18px;
            line-height: 1.05;
            font-weight: 700;
            color: var(--t-ink);
            margin-bottom: 5px;
        }

        .tpl-preview-cta {
            display: inline-block;
            background: var(--t-accent);
            color: var(--t-accent-ink);
            font-size: 8px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 3px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .tpl-preview-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
        }

        .tpl-mini-card {
            background: var(--t-surface);
            border: 1px solid var(--t-line-soft);
            border-radius: 4px;
            padding: 6px;
            height: 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .tpl-mini-bar {
            height: 4px;
            border-radius: 2px;
            background: var(--t-accent-2);
            opacity: 0.75;
        }

        .tpl-mini-bar.short {
            width: 60%;
            background: var(--t-muted);
            opacity: 0.5;
        }

        .tpl-selected-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #22c55e;
            color: #052e16;
            font-size: 10px;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            display: none;
        }

        .tpl-card.selected .tpl-selected-badge { display: inline-flex; }

        .tpl-body {
            padding: 14px 16px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        .tpl-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .tpl-name { font-size: 1rem; font-weight: 700; color: #fff; }
        .tpl-meta {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            padding: 2px 7px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .tpl-desc {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.45;
            flex: 1;
        }

        .swatch-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .swatch-btn {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.25);
            padding: 0;
            cursor: pointer;
            transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s;
        }

        .swatch-btn:hover { transform: scale(1.12); }
        .swatch-btn.active {
            border-color: #fff;
            transform: scale(1.14);
            box-shadow: 0 0 0 2px var(--accent-primary);
        }

        .swatch-label {
            font-size: 0.76rem;
            color: #e2e8f0;
            margin-left: auto;
        }

        .tpl-actions {
            display: flex;
            gap: 8px;
            margin-top: 2px;
        }

        .btn-sm-ghost {
            flex: 1;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.04);
            color: #fff;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-sm-ghost:hover { border-color: rgba(255, 255, 255, 0.45); }

        .btn-sm-select {
            flex: 1;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid var(--accent-primary);
            background: rgba(139, 92, 246, 0.22);
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }

        .tpl-card.selected .btn-sm-select {
            background: var(--accent-primary);
        }

        /* Sticky footer action bar on Step 2 */
        .wizard-bar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 40;
            background: rgba(15, 23, 42, 0.94);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            padding: 14px 20px;
            display: none;
        }

        .wizard-bar.visible { display: block; }

        .wizard-bar-inner {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .selection-summary {
            font-size: 0.9rem;
            color: #e2e8f0;
        }

        .selection-summary strong { color: #fff; }

        .bar-actions { display: flex; gap: 10px; }

        .btn-secondary {
            padding: 11px 20px;
            border-radius: var(--radius-md);
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        /* Preview Modal */
        .preview-modal {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(2, 6, 23, 0.8);
            backdrop-filter: blur(6px);
        }

        .preview-modal.open { display: flex; }

        .preview-dialog {
            width: 100%;
            max-width: 820px;
            border-radius: 16px;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.15);
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.6);
        }

        .preview-dialog-head {
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            gap: 10px;
            flex-wrap: wrap;
        }

        .preview-tabs { display: flex; gap: 6px; }
        .preview-tab {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: transparent;
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }
        .preview-tab.active { background: var(--accent-primary); border-color: var(--accent-primary); color: #fff; }

        .preview-canvas {
            padding: 26px;
            background: var(--t-bg);
            color: var(--t-ink);
            font-family: var(--t-font-body), sans-serif;
            min-height: 360px;
        }

        .preview-canvas h2 {
            font-family: var(--t-font-display), serif;
            color: var(--t-ink);
        }

        .preview-dash-shell {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 14px;
            min-height: 280px;
        }

        .preview-dash-side {
            background: var(--t-surface);
            border: 1px solid var(--t-line);
            border-radius: 8px;
            padding: 12px;
        }

        .preview-dash-main {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .preview-stat-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .preview-stat {
            background: var(--t-surface);
            border: 1px solid var(--t-line-soft);
            border-radius: 8px;
            padding: 12px;
        }

        .auth-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .auth-footer a { color: var(--accent-primary); font-weight: 500; }

        .registration-page .auth-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 0;
            box-shadow: none;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }
        .registration-page .auth-card:hover { transform: none; border-color: var(--line); box-shadow: none; }
        .registration-page .auth-header { text-align: left; }
        .registration-page .auth-logo {
            color: var(--ink);
            font-family: "Fraunces", Georgia, serif;
            font-size: 2rem;
            font-weight: 700;
            text-decoration: none;
        }
        .registration-page .auth-logo em { color: var(--red); font-style: normal; }
        .registration-page .logo-icon { display: none; }
        .registration-page .auth-subtitle, .registration-page .auth-footer { color: var(--muted); }
        .registration-page .form-label { color: var(--ink); }
        .registration-page .form-control {
            background: var(--paper);
            border-color: var(--line);
            border-radius: 0;
            color: var(--ink);
        }
        .registration-page .form-control:focus { border-color: var(--red); box-shadow: 0 0 0 2px rgba(216, 95, 76, .14); }
        .registration-page .form-control::placeholder { color: #9b9994; }
        .registration-page .domain-suffix { background: var(--soft); border-color: var(--line); color: var(--muted); }
        .registration-page .step-pill {
            border-radius: 0;
            border-color: var(--line);
            color: var(--muted);
            background: var(--paper);
        }
        .registration-page .step-pill.active { color: var(--ink); border-color: var(--red); background: var(--soft); }
        .registration-page .step-pill.done { color: #42684a; border-color: #b7cdb9; background: #eef5ee; }
        .registration-page .step-num { background: var(--line); }
        .registration-page .step-pill.active .step-num { background: var(--red); color: #fff; }
        .registration-page .step-line { background: var(--line); }
        .registration-page .filter-btn {
            border-radius: 0;
            border-color: var(--line);
            background: var(--paper);
            color: var(--muted);
        }
        .registration-page .filter-btn:hover { color: var(--ink); border-color: var(--ink); }
        .registration-page .filter-btn.active { background: var(--ink); border-color: var(--ink); color: var(--paper); }
        .registration-page .tpl-card { border-radius: 0; border-color: var(--line); background: var(--panel); }
        .registration-page .tpl-card:hover { border-color: #aaa39a; }
        .registration-page .tpl-card.selected { border-color: var(--red); box-shadow: 0 0 0 2px rgba(216, 95, 76, .14); }
        .registration-page .tpl-name { color: var(--ink); }
        .registration-page .tpl-meta { border-color: var(--line); color: var(--muted); border-radius: 0; }
        .registration-page .tpl-desc, .registration-page .swatch-label { color: var(--muted); }
        .registration-page .btn-sm-ghost { border-radius: 0; border-color: var(--line); background: transparent; color: var(--ink); }
        .registration-page .btn-sm-ghost:hover { border-color: var(--ink); }
        .registration-page .btn-sm-select { border-radius: 0; border-color: var(--red); background: var(--soft); color: var(--ink); }
        .registration-page .tpl-card.selected .btn-sm-select { background: var(--red); color: #fff; }
        .registration-page .btn.btn-primary { border-radius: 0; background: var(--ink); color: var(--paper); }
        .registration-page .btn.btn-primary::before { content: none; }
        .registration-page .btn.btn-primary:hover { background: var(--red); color: #fff; box-shadow: none; transform: none; }
        .registration-page .wizard-bar {
            background: rgba(250, 248, 244, .97);
            border-top-color: var(--line);
            color: var(--ink);
        }
        html[data-theme="dark"] .registration-page .wizard-bar { background: rgba(16, 26, 34, .97); }
        .registration-page .selection-summary, .registration-page .selection-summary strong { color: var(--ink); }
        .registration-page .bar-actions .btn-secondary {
            border-radius: 0;
            border-color: var(--line);
            background: transparent;
            color: var(--ink);
        }
        .registration-page .auth-footer a { color: var(--red); }
        .registration-page .alert-error { color: #8f3228; }

        @media (max-width: 700px) {
            .auth-container { padding: 24px 0 56px; }
            .auth-card { padding: 24px 18px; }
            .step-pill { padding: 8px 10px; }
            .wizard-bar { padding: 12px 16px; }
        }
    </style>
    <main class="registration-page">
    @php
        $hasStep2Error = $errors->has('template_id') || $errors->has('template_palette_id');
        $hasStep1Error = $errors->any() && ! $hasStep2Error;
        $initialStep = $hasStep2Error ? 2 : 1;
        $defaultTemplate = $templates->first();
        $defaultPalette = $defaultTemplate?->activePalettes->first();
        $selectedTemplateId = (int) old('template_id', $defaultTemplate?->id ?? 0);
        $selectedPaletteId = (int) old('template_palette_id', $defaultPalette?->id ?? 0);

        $templatesPayload = $templates->map(function ($t) {
            return [
                'id' => $t->id,
                'slug' => $t->slug,
                'name' => $t->name,
                'layout_type' => $t->layout_type,
                'color_mode' => $t->color_mode,
                'font_display' => $t->font_display,
                'font_body' => $t->font_body,
                'palettes' => $t->activePalettes->map(fn ($p) => [
                    'id' => $p->id,
                    'slug' => $p->slug,
                    'name' => $p->name,
                    'color_mode' => $p->color_mode,
                    'swatches' => $p->swatches,
                    'tokens' => $p->tokens,
                ])->values(),
            ];
        })->values();
    @endphp

    <div class="auth-container">
        <div class="wizard-wrap {{ $initialStep === 1 ? 'step-1' : 'step-2' }}" id="wizardWrap">
            <div class="glass-card auth-card reveal visible">
                <div class="auth-header">
                    <a href="{{ route('landing') }}" class="logo auth-logo">
                        <span class="logo-icon">🍿</span>
                        Cine<em>Book</em>
                    </a>
                    <p class="auth-subtitle">Register your cinema, pick your storefront design, and start selling tickets.</p>
                </div>

                <div class="stepper" role="tablist" aria-label="Registration steps">
                    <button type="button" class="step-pill {{ $initialStep === 1 ? 'active' : 'done' }}" data-step-btn="1">
                        <span class="step-num">1</span> Cinema Details
                    </button>
                    <span class="step-line"></span>
                    <button type="button" class="step-pill {{ $initialStep === 2 ? 'active' : '' }}" data-step-btn="2">
                        <span class="step-num">2</span> Design &amp; Palette
                    </button>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <strong>Whoops! Something went wrong.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" id="registerForm">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ old('plan_id', $selectedPlanId ?? '') }}">
                    <input type="hidden" name="template_id" id="inputTemplateId" value="{{ $selectedTemplateId }}">
                    <input type="hidden" name="template_palette_id" id="inputPaletteId" value="{{ $selectedPaletteId }}">

                    {{-- ── STEP 1: Cinema & Account Info ── --}}
                    <div class="step-pane {{ $initialStep === 1 ? 'active' : '' }}" data-step="1">
                        <div class="form-group">
                            <label for="company_name" class="form-label">Cinema Name</label>
                            <input type="text" id="company_name" name="company_name" class="form-control"
                                value="{{ old('company_name') }}" required autofocus placeholder="e.g. Starlight Drive-In">
                        </div>

                        <div class="form-group">
                            <label for="domain" class="form-label">Booking Subdomain</label>
                            <div class="domain-input-group">
                                <input type="text" id="domain" name="domain" class="form-control" value="{{ old('domain') }}"
                                    required pattern="[a-zA-Z0-9\-]+" placeholder="starlight">
                                <span class="domain-suffix">{{ config('tenancy.tenant_domain_suffix', '.cinema.test') }}</span>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name" class="form-label">Your Full Name</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required
                                    placeholder="John Doe">
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required
                                    placeholder="+971 50 123 4567">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required
                                placeholder="you@example.com">
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control" required
                                    placeholder="••••••••">
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                                    required placeholder="••••••••">
                            </div>
                        </div>

                        <div id="step1Error" class="alert alert-error" style="display:none;"></div>

                        <button type="button" id="nextToStep2" class="btn btn-primary btn-block btn-large" style="margin-top: 8px;">
                            Next: Choose Template &amp; Palette →
                        </button>
                    </div>

                    {{-- ── STEP 2: Template & 5-Palette Picker ── --}}
                    <div class="step-pane {{ $initialStep === 2 ? 'active' : '' }}" data-step="2">
                        <div class="filter-bar" role="group" aria-label="Filter templates">
                            <button type="button" class="filter-btn active" data-filter="all">All ({{ $templates->count() }})</button>
                            <button type="button" class="filter-btn" data-filter="dark">Dark</button>
                            <button type="button" class="filter-btn" data-filter="light">Light</button>
                            <button type="button" class="filter-btn" data-filter="topbar">Top-bar</button>
                            <button type="button" class="filter-btn" data-filter="sidebar">Sidebar</button>
                            <button type="button" class="filter-btn" data-filter="bento">Bento</button>
                            <button type="button" class="filter-btn" data-filter="table">Swiss Table</button>
                            <button type="button" class="filter-btn" data-filter="terminal">Terminal</button>
                        </div>

                        <div class="tpl-grid" id="templateGrid">
                            @foreach ($templates as $tpl)
                                @php
                                    $initPalette = $tpl->activePalettes->firstWhere('id', $selectedPaletteId)
                                        ?? $tpl->activePalettes->first();
                                    $tok = $initPalette?->tokens ?? [];
                                    $inlineVars = collect($tok)->map(fn ($v, $k) => "$k:$v")->implode(';');
                                    $isSelected = $selectedTemplateId === $tpl->id;
                                @endphp
                                <article class="tpl-card {{ $isSelected ? 'selected' : '' }}"
                                    data-template-id="{{ $tpl->id }}"
                                    data-layout="{{ $tpl->layout_type }}"
                                    data-mode="{{ $tpl->color_mode }}">
                                    <div class="tpl-preview"
                                        style="{{ $inlineVars }}; --t-font-display:'{{ $tpl->font_display }}'; --t-font-body:'{{ $tpl->font_body }}';">
                                        <span class="tpl-selected-badge">✓ Selected</span>
                                        <div class="tpl-preview-head">
                                            <span class="tpl-preview-brand">{{ strtoupper($tpl->name) }}</span>
                                            <span class="tpl-preview-nav">
                                                <span>Movies</span><span>Times</span><span>Dash</span>
                                            </span>
                                        </div>
                                        <div class="tpl-preview-hero">
                                            <div class="tpl-preview-title">Now Showing</div>
                                            <span class="tpl-preview-cta">Book Seats</span>
                                        </div>
                                        <div class="tpl-preview-cards">
                                            <div class="tpl-mini-card"><div class="tpl-mini-bar"></div><div class="tpl-mini-bar short"></div></div>
                                            <div class="tpl-mini-card"><div class="tpl-mini-bar"></div><div class="tpl-mini-bar short"></div></div>
                                            <div class="tpl-mini-card"><div class="tpl-mini-bar"></div><div class="tpl-mini-bar short"></div></div>
                                        </div>
                                    </div>

                                    <div class="tpl-body">
                                        <div class="tpl-head">
                                            <span class="tpl-name">{{ $tpl->name }}</span>
                                            <span class="tpl-meta">{{ $tpl->layout_type }}</span>
                                        </div>
                                        <p class="tpl-desc">{{ $tpl->description }}</p>

                                        <div class="swatch-row" aria-label="Color palettes for {{ $tpl->name }}">
                                            @foreach ($tpl->activePalettes as $pal)
                                                @php
                                                    $sw = $pal->swatches;
                                                    $bgGrad = "linear-gradient(135deg, {$sw[0]} 0 50%, {$sw[2]} 50% 100%)";
                                                @endphp
                                                <button type="button"
                                                    class="swatch-btn {{ $initPalette && $initPalette->id === $pal->id ? 'active' : '' }}"
                                                    style="background: {{ $bgGrad }};"
                                                    title="{{ $pal->name }}"
                                                    aria-label="{{ $pal->name }}"
                                                    data-palette-btn="{{ $pal->id }}"
                                                    data-template-id="{{ $tpl->id }}"
                                                    data-palette-name="{{ $pal->name }}"></button>
                                            @endforeach
                                            <span class="swatch-label" data-palette-label="{{ $tpl->id }}">{{ $initPalette?->name }}</span>
                                        </div>

                                        <div class="tpl-actions">
                                            <button type="button" class="btn-sm-ghost" data-preview-btn="{{ $tpl->id }}">Preview</button>
                                            <button type="button" class="btn-sm-select" data-select-btn="{{ $tpl->id }}">
                                                {{ $isSelected ? 'Selected' : 'Select' }}
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </form>

                <div class="auth-footer">
                    @auth('web')
                        You are already logged in. <a href="{{ route('landlord.dashboard') }}">Go to dashboard</a>
                    @else
                        Already have an account? <a href="{{ route('landlord.login') }}">Log in</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Sticky Bottom Bar for Step 2 --}}
    <div class="wizard-bar {{ $initialStep === 2 ? 'visible' : '' }}" id="wizardBar">
        <div class="wizard-bar-inner">
            <div class="selection-summary">
                Selected: <strong id="summaryTemplate">—</strong> · <span id="summaryPalette">—</span>
            </div>
            <div class="bar-actions">
                <button type="button" class="btn-secondary" id="backToStep1">← Back</button>
                <button type="submit" form="registerForm" class="btn btn-primary">Continue to Plans →</button>
            </div>
        </div>
    </div>

    {{-- Interactive Storefront / Dashboard Preview Modal --}}
    <div class="preview-modal" id="previewModal" role="dialog" aria-modal="true" aria-label="Template preview">
        <div class="preview-dialog">
            <div class="preview-dialog-head">
                <div>
                    <strong id="modalTitle" style="color:#fff;"></strong>
                    <span id="modalSubtitle" style="color:#94a3b8;font-size:0.82rem;margin-left:8px;"></span>
                </div>
                <div class="preview-tabs">
                    <button type="button" class="preview-tab active" data-modal-tab="storefront">Storefront</button>
                    <button type="button" class="preview-tab" data-modal-tab="dashboard">Dashboard</button>
                    <button type="button" class="preview-tab" id="closeModal">✕</button>
                </div>
            </div>
            <div class="preview-canvas" id="modalCanvas"></div>
        </div>
    </div>

    <script>
        (function () {
            const templates = @json($templatesPayload);
            const tplById = Object.fromEntries(templates.map(t => [String(t.id), t]));
            const activePaletteByTpl = {};
            templates.forEach(t => {
                if (t.palettes.length) activePaletteByTpl[String(t.id)] = t.palettes[0];
            });

            const inputTpl = document.getElementById('inputTemplateId');
            const inputPal = document.getElementById('inputPaletteId');
            const wrap = document.getElementById('wizardWrap');
            const bar = document.getElementById('wizardBar');
            const step1Error = document.getElementById('step1Error');

            // Hydrate previously selected palette
            if (inputTpl.value && tplById[inputTpl.value]) {
                const foundPal = tplById[inputTpl.value].palettes.find(p => String(p.id) === inputPal.value);
                if (foundPal) activePaletteByTpl[inputTpl.value] = foundPal;
            }

            function goToStep(step) {
                document.querySelectorAll('.step-pane').forEach(el => {
                    el.classList.toggle('active', el.dataset.step === String(step));
                });
                document.querySelectorAll('[data-step-btn]').forEach(btn => {
                    const s = Number(btn.dataset.stepBtn);
                    btn.classList.toggle('active', s === step);
                    btn.classList.toggle('done', s < step);
                });
                wrap.classList.toggle('step-1', step === 1);
                wrap.classList.toggle('step-2', step === 2);
                bar.classList.toggle('visible', step === 2);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function validateStep1() {
                const ids = ['company_name', 'domain', 'name', 'phone', 'email', 'password', 'password_confirmation'];
                for (const id of ids) {
                    const el = document.getElementById(id);
                    if (!el.value.trim()) {
                        showStep1Error(`Please fill in "${el.previousElementSibling?.textContent?.trim() || id}".`);
                        el.focus();
                        return false;
                    }
                    if (!el.checkValidity()) {
                        showStep1Error(`Please enter a valid value for "${el.previousElementSibling?.textContent?.trim() || id}".`);
                        el.focus();
                        return false;
                    }
                }
                const pw = document.getElementById('password').value;
                const pwc = document.getElementById('password_confirmation').value;
                if (pw !== pwc) {
                    showStep1Error('Passwords do not match.');
                    return false;
                }
                step1Error.style.display = 'none';
                return true;
            }

            function showStep1Error(msg) {
                step1Error.textContent = msg;
                step1Error.style.display = 'block';
            }

            function applyTokens(el, palette, template) {
                Object.entries(palette.tokens || {}).forEach(([k, v]) => el.style.setProperty(k, v));
                el.style.setProperty('--t-font-display', `'${template.font_display}'`);
                el.style.setProperty('--t-font-body', `'${template.font_body}'`);
            }

            function updateSummary() {
                const tpl = tplById[inputTpl.value];
                const pal = tpl?.palettes.find(p => String(p.id) === inputPal.value);
                document.getElementById('summaryTemplate').textContent = tpl ? tpl.name : '—';
                document.getElementById('summaryPalette').textContent = pal ? pal.name : '—';
            }

            function selectTemplate(tplId) {
                const tpl = tplById[String(tplId)];
                if (!tpl) return;
                const pal = activePaletteByTpl[String(tplId)] || tpl.palettes[0];
                inputTpl.value = tpl.id;
                inputPal.value = pal.id;
                document.querySelectorAll('.tpl-card').forEach(card => {
                    const isSel = card.dataset.templateId === String(tpl.id);
                    card.classList.toggle('selected', isSel);
                    const btn = card.querySelector('[data-select-btn]');
                    if (btn) btn.textContent = isSel ? 'Selected' : 'Select';
                });
                updateSummary();
            }

            document.getElementById('nextToStep2').addEventListener('click', () => {
                if (validateStep1()) goToStep(2);
            });
            document.getElementById('backToStep1').addEventListener('click', () => goToStep(1));
            document.querySelectorAll('[data-step-btn]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = Number(btn.dataset.stepBtn);
                    if (target === 2 && !validateStep1()) return;
                    goToStep(target);
                });
            });

            // Filter pills
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const f = btn.dataset.filter;
                    document.querySelectorAll('.tpl-card').forEach(card => {
                        const match = f === 'all' || card.dataset.mode === f || card.dataset.layout === f;
                        card.style.display = match ? 'flex' : 'none';
                    });
                });
            });

            // Swatch clicks
            document.querySelectorAll('[data-palette-btn]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const tplId = btn.dataset.templateId;
                    const palId = btn.dataset.paletteBtn;
                    const tpl = tplById[tplId];
                    const pal = tpl?.palettes.find(p => String(p.id) === palId);
                    if (!tpl || !pal) return;

                    activePaletteByTpl[tplId] = pal;
                    const card = btn.closest('.tpl-card');
                    card.querySelectorAll('[data-palette-btn]').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const label = card.querySelector(`[data-palette-label="${tplId}"]`);
                    if (label) label.textContent = pal.name;
                    applyTokens(card.querySelector('.tpl-preview'), pal, tpl);
                    card.dataset.mode = pal.color_mode;

                    if (inputTpl.value === String(tplId)) {
                        inputPal.value = pal.id;
                        updateSummary();
                    }
                });
            });

            // Select button clicks
            document.querySelectorAll('[data-select-btn]').forEach(btn => {
                btn.addEventListener('click', () => selectTemplate(btn.dataset.selectBtn));
            });

            // Preview Modal
            const modal = document.getElementById('previewModal');
            const modalCanvas = document.getElementById('modalCanvas');
            let modalTpl = null;
            let modalMode = 'storefront';

            function renderModal() {
                if (!modalTpl) return;
                const pal = activePaletteByTpl[String(modalTpl.id)] || modalTpl.palettes[0];
                const cinemaName = document.getElementById('company_name').value.trim() || 'Your Cinema';
                document.getElementById('modalTitle').textContent = modalTpl.name;
                document.getElementById('modalSubtitle').textContent = `${pal.name} · ${modalTpl.layout_type} · ${modalTpl.font_display}`;
                applyTokens(modalCanvas, pal, modalTpl);

                if (modalMode === 'storefront') {
                    modalCanvas.innerHTML = `
                        <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--t-line);padding-bottom:14px;margin-bottom:22px;">
                            <strong style="font-family:var(--t-font-display),serif;font-size:20px;color:var(--t-accent);letter-spacing:.08em;">${cinemaName}</strong>
                            <div style="display:flex;gap:14px;font-size:12px;color:var(--t-muted);"><span>Now Showing</span><span>Showtimes</span><span>Sign In</span></div>
                        </div>
                        <div style="margin-bottom:24px;">
                            <div style="font-size:11px;letter-spacing:.24em;text-transform:uppercase;color:var(--t-accent);margin-bottom:6px;">Opening Tonight</div>
                            <h2 style="font-size:34px;line-height:1.05;margin-bottom:10px;">Cinema Reimagined</h2>
                            <p style="color:var(--t-muted);max-width:440px;font-size:14px;margin-bottom:14px;">Discover screenings, pick your favorite seats in real time, and book effortlessly.</p>
                            <span style="display:inline-block;padding:10px 20px;background:var(--t-accent);color:var(--t-accent-ink);font-weight:700;font-size:12px;border-radius:4px;text-transform:uppercase;letter-spacing:.1em;">Browse Movies</span>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
                            ${['Midnight Horizon', 'Paper Moons', 'Echoes of Tomorrow'].map((t, i) => `
                                <div style="background:var(--t-surface);border:1px solid var(--t-line-soft);border-radius:8px;padding:14px;">
                                    <div style="height:82px;border-radius:4px;background:linear-gradient(135deg,var(--t-accent),var(--t-surface-2));opacity:.75;margin-bottom:10px;"></div>
                                    <div style="font-family:var(--t-font-display),serif;font-weight:700;font-size:14px;">${t}</div>
                                    <div style="font-size:11px;color:var(--t-muted);margin-top:4px;">19:30 · Hall ${i + 1}</div>
                                </div>
                            `).join('')}
                        </div>
                    `;
                } else {
                    const navItems = ['Overview', 'Branches', 'Halls', 'Movies', 'Showtimes', 'Payments', 'Appearance'];
                    const rows = `
                        <div style="display:flex;justify-content:space-between;font-size:12px;padding:6px 0;border-bottom:1px solid var(--t-line-soft);"><span>#BK-10241 · Midnight Horizon</span><span style="color:var(--t-success);font-weight:700;">Paid</span></div>
                        <div style="display:flex;justify-content:space-between;font-size:12px;padding:6px 0;border-bottom:1px solid var(--t-line-soft);"><span>#BK-10240 · Paper Moons</span><span style="color:var(--t-success);font-weight:700;">Paid</span></div>
                        <div style="display:flex;justify-content:space-between;font-size:12px;padding:6px 0;"><span>#BK-10239 · Echoes of Tomorrow</span><span style="color:var(--t-warning);font-weight:700;">Pending</span></div>
                    `;
                    const stats = `
                        <div class="preview-stat-row">
                            <div class="preview-stat"><div style="font-size:10px;color:var(--t-muted);text-transform:uppercase;">Revenue</div><div style="font-size:20px;font-weight:700;color:var(--t-accent);margin-top:4px;">$42,850</div></div>
                            <div class="preview-stat"><div style="font-size:10px;color:var(--t-muted);text-transform:uppercase;">Bookings</div><div style="font-size:20px;font-weight:700;margin-top:4px;">1,284</div></div>
                            <div class="preview-stat"><div style="font-size:10px;color:var(--t-muted);text-transform:uppercase;">Occupancy</div><div style="font-size:20px;font-weight:700;color:var(--t-success);margin-top:4px;">78%</div></div>
                        </div>
                    `;

                    if (modalTpl.layout_type === 'topbar') {
                        modalCanvas.innerHTML = `
                            <div style="border-bottom:1px solid var(--t-line);padding-bottom:10px;margin-bottom:14px;">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                    <strong style="font-family:var(--t-font-display),serif;color:var(--t-accent);font-size:16px;letter-spacing:.08em;">${cinemaName}</strong>
                                    <span style="font-size:10px;color:var(--t-muted);text-transform:uppercase;">Top-bar Dashboard</span>
                                </div>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;font-size:11px;">
                                    ${navItems.map((l, i) => `<span style="padding:4px 8px;border:1px solid ${i === 0 ? 'var(--t-accent)' : 'transparent'};${i === 0 ? 'background:var(--t-accent);color:var(--t-accent-ink);font-weight:700;' : 'color:var(--t-muted);'}">${l}</span>`).join('')}
                                </div>
                            </div>
                            <div class="preview-dash-main">${stats}<div style="background:var(--t-surface);border:1px solid var(--t-line-soft);padding:12px;">${rows}</div></div>
                        `;
                    } else if (modalTpl.layout_type === 'bento') {
                        modalCanvas.innerHTML = `
                            <div style="border-bottom:3px solid var(--t-line);background:var(--t-accent);color:var(--t-accent-ink);padding:8px 12px;margin:-26px -26px 14px;display:flex;justify-content:space-between;align-items:center;font-weight:800;">
                                <span style="font-family:var(--t-font-display),serif;text-transform:uppercase;">${cinemaName} OPS</span>
                                <span style="font-size:10px;">BENTO</span>
                            </div>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px;">
                                ${navItems.map((l, i) => `<span style="border:2px solid var(--t-line);padding:3px 8px;font-size:10px;font-weight:700;text-transform:uppercase;${i === 0 ? 'background:var(--t-ink);color:var(--t-bg);' : 'background:var(--t-surface);'}">${l}</span>`).join('')}
                            </div>
                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:12px;">
                                <div style="border:3px solid var(--t-line);background:var(--t-accent);color:var(--t-accent-ink);padding:10px;font-weight:800;"><div style="font-size:9px;">REVENUE</div><div style="font-size:18px;">$42,850</div></div>
                                <div style="border:3px solid var(--t-line);background:var(--t-accent-2);padding:10px;font-weight:800;"><div style="font-size:9px;">BOOKINGS</div><div style="font-size:18px;">1,284</div></div>
                                <div style="border:3px solid var(--t-line);background:var(--t-surface);padding:10px;font-weight:800;"><div style="font-size:9px;">OCCUPANCY</div><div style="font-size:18px;">78%</div></div>
                            </div>
                            <div style="border:3px solid var(--t-line);background:var(--t-surface);padding:12px;">${rows}</div>
                        `;
                    } else if (modalTpl.layout_type === 'table') {
                        modalCanvas.innerHTML = `
                            <div class="preview-dash-shell" style="grid-template-columns:130px 1fr;">
                                <div style="border-right:1px solid var(--t-line);padding-right:10px;">
                                    <div style="font-family:var(--t-font-display),serif;font-weight:800;margin-bottom:10px;font-size:13px;">${cinemaName}.</div>
                                    ${navItems.map((l, i) => `<div style="padding:5px 6px;font-size:10px;text-transform:uppercase;letter-spacing:.1em;border-bottom:1px solid var(--t-line-soft);${i === 0 ? 'background:var(--t-ink);color:var(--t-bg);font-weight:700;' : 'color:var(--t-muted);'}">${l}</div>`).join('')}
                                </div>
                                <div class="preview-dash-main">
                                    <div style="display:grid;grid-template-columns:repeat(3,1fr);border:1px solid var(--t-line);">
                                        <div style="padding:10px;border-right:1px solid var(--t-line-soft);"><div style="font-size:9px;color:var(--t-muted);">01 REVENUE</div><div style="font-size:18px;font-weight:800;">$42,850</div></div>
                                        <div style="padding:10px;border-right:1px solid var(--t-line-soft);"><div style="font-size:9px;color:var(--t-muted);">02 BOOKINGS</div><div style="font-size:18px;font-weight:800;">1,284</div></div>
                                        <div style="padding:10px;"><div style="font-size:9px;color:var(--t-muted);">03 OCCUPANCY</div><div style="font-size:18px;font-weight:800;">78%</div></div>
                                    </div>
                                    <div style="border:1px solid var(--t-line);padding:10px;">${rows}</div>
                                </div>
                            </div>
                        `;
                    } else if (modalTpl.layout_type === 'terminal') {
                        modalCanvas.innerHTML = `
                            <div class="preview-dash-shell" style="font-family:monospace;">
                                <div style="border-right:1px solid var(--t-line);padding-right:10px;">
                                    <div style="color:var(--t-accent);font-weight:700;margin-bottom:10px;font-size:11px;">&gt; ${cinemaName.toUpperCase()}</div>
                                    ${navItems.map((l, i) => `<div style="padding:4px 6px;font-size:11px;${i === 0 ? 'background:var(--t-accent);color:var(--t-accent-ink);font-weight:700;' : 'color:var(--t-muted);'}">${i === 0 ? '>' : '$'} ${l.toLowerCase()}</div>`).join('')}
                                </div>
                                <div class="preview-dash-main">
                                    <div style="font-size:11px;color:var(--t-accent);">~/dashboard/overview</div>
                                    ${stats}
                                    <div style="border:1px solid var(--t-line);background:var(--t-surface);padding:12px;">${rows}</div>
                                </div>
                            </div>
                        `;
                    } else {
                        modalCanvas.innerHTML = `
                            <div class="preview-dash-shell">
                                <div class="preview-dash-side">
                                    <div style="font-family:var(--t-font-display),serif;font-weight:700;color:var(--t-accent);margin-bottom:14px;font-size:14px;">${cinemaName}</div>
                                    ${navItems.map((l, i) => `<div style="padding:6px 8px;border-radius:6px;font-size:12px;margin-bottom:4px;${i === 0 ? 'background:var(--t-accent);color:var(--t-accent-ink);font-weight:700;' : 'color:var(--t-muted);'}">${l}</div>`).join('')}
                                </div>
                                <div class="preview-dash-main">
                                    <h2 style="font-size:22px;margin-bottom:4px;">Overview</h2>
                                    ${stats}
                                    <div style="background:var(--t-surface);border:1px solid var(--t-line-soft);border-radius:8px;padding:14px;flex:1;">
                                        <div style="font-size:12px;font-weight:700;margin-bottom:10px;">Recent Bookings</div>
                                        ${rows}
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                }
            }

            document.querySelectorAll('[data-preview-btn]').forEach(btn => {
                btn.addEventListener('click', () => {
                    modalTpl = tplById[btn.dataset.previewBtn];
                    modalMode = 'storefront';
                    document.querySelectorAll('[data-modal-tab]').forEach(t => t.classList.toggle('active', t.dataset.modalTab === 'storefront'));
                    renderModal();
                    modal.classList.add('open');
                });
            });
            document.querySelectorAll('[data-modal-tab]').forEach(tab => {
                tab.addEventListener('click', () => {
                    modalMode = tab.dataset.modalTab;
                    document.querySelectorAll('[data-modal-tab]').forEach(t => t.classList.toggle('active', t.dataset.modalTab === modalMode));
                    renderModal();
                });
            });
            document.getElementById('closeModal').addEventListener('click', () => modal.classList.remove('open'));
            modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('open'); });

            updateSummary();
        })();
    </script>
    </main>
@endsection
