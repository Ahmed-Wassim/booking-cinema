@extends('landlord.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800">Design Templates</h1>
                <p class="text-muted mb-0">Manage the 15 cinema storefront &amp; dashboard templates, their 5 color palettes, and future paid pricing.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            @foreach($templates as $template)
                @php
                    $defaultPalette = $template->resolveDefaultPalette();
                    $tok = $defaultPalette?->tokens ?? [];
                    $bg = $tok['--t-bg'] ?? '#111';
                    $surface = $tok['--t-surface'] ?? '#222';
                    $accent = $tok['--t-accent'] ?? '#d4b25f';
                    $ink = $tok['--t-ink'] ?? '#fff';
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="card shadow-sm h-100">
                        <div class="p-3" style="background: {{ $bg }}; color: {{ $ink }}; border-top-left-radius: .375rem; border-top-right-radius: .375rem;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold" style="color: {{ $accent }};">{{ $template->name }}</span>
                                <span class="badge bg-dark bg-opacity-50">{{ ucfirst($template->layout_type) }} · {{ ucfirst($template->color_mode) }}</span>
                            </div>
                            <div class="d-flex gap-2">
                                <div class="flex-fill rounded p-2" style="background: {{ $surface }}; height: 40px;"></div>
                                <div class="flex-fill rounded p-2" style="background: {{ $surface }}; height: 40px;"></div>
                                <div class="flex-fill rounded p-2" style="background: {{ $accent }}; height: 40px;"></div>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <code class="small">{{ $template->slug }}</code>
                                <div class="d-flex gap-1">
                                    @if($template->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Hidden</span>
                                    @endif
                                    @if($template->is_paid)
                                        <span class="badge bg-warning text-dark">Paid · {{ $template->currency }} {{ number_format($template->price ?? 0, 2) }}</span>
                                    @else
                                        <span class="badge bg-info text-dark">Free</span>
                                    @endif
                                </div>
                            </div>
                            <p class="small text-muted flex-grow-1 mb-3">{{ $template->description }}</p>

                            <div class="mb-3">
                                <div class="small text-muted mb-1">Palettes ({{ $template->palettes->count() }}):</div>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($template->palettes as $palette)
                                        <span class="d-inline-flex align-items-center gap-1 border rounded-pill px-2 py-1 small" title="{{ $palette->name }}">
                                            <span class="rounded-circle d-inline-block" style="width:12px;height:12px;background: {{ $palette->swatches[2] ?? '#888' }}; border: 1px solid rgba(0,0,0,.2);"></span>
                                            <span>{{ $palette->name }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="small text-muted">
                                    Fonts: {{ $template->font_display }} / {{ $template->font_body }}
                                </span>
                                <a href="{{ route('landlord.templates.edit', $template) }}" class="btn btn-sm btn-primary">
                                    Manage
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
