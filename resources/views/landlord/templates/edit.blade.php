@extends('landlord.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800">Manage Template: {{ $template->name }}</h1>
                <code class="text-muted">{{ $template->slug }}</code>
            </div>
            <a href="{{ route('landlord.templates.index') }}" class="btn btn-outline-secondary">← Back to Templates</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header"><strong>Template Settings &amp; Pricing</strong></div>
                    <div class="card-body">
                        <form action="{{ route('landlord.templates.update', $template) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $template->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $template->description) }}</textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $template->sort_order) }}" required>
                                </div>
                                <div class="col-6">
                                    <label for="currency" class="form-label">Currency</label>
                                    <input type="text" class="form-control" id="currency" name="currency" maxlength="3" value="{{ old('currency', $template->currency) }}" required>
                                </div>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active (visible in catalog)</label>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_paid" name="is_paid" value="1" {{ old('is_paid', $template->is_paid) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_paid">Paid Template (one-time purchase)</label>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">One-Time Price (when Paid)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" value="{{ old('price', $template->price) }}" placeholder="e.g. 99.00">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Save Template</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header"><strong>Color Palettes ({{ $template->palettes->count() }})</strong></div>
                    <div class="card-body">
                        @foreach($template->palettes as $palette)
                            <form action="{{ route('landlord.templates.palettes.update', [$template, $palette]) }}" method="POST" class="border rounded p-3 mb-3">
                                @csrf
                                @method('PUT')
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="d-flex gap-1">
                                        @foreach($palette->swatches as $swatch)
                                            <span class="rounded border d-inline-block" style="width:20px;height:20px;background:{{ $swatch }};"></span>
                                        @endforeach
                                    </div>
                                    <code class="small text-muted">{{ $palette->slug }}</code>
                                    <span class="badge bg-light text-dark ms-auto">{{ ucfirst($palette->color_mode) }}</span>
                                    @if($palette->is_default)
                                        <span class="badge bg-primary">Default</span>
                                    @endif
                                </div>
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-5">
                                        <input type="text" name="name" class="form-control form-control-sm" value="{{ $palette->name }}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="pal_active_{{ $palette->id }}" {{ $palette->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="pal_active_{{ $palette->id }}">Active</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_default" value="1" id="pal_def_{{ $palette->id }}" {{ $palette->is_default ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="pal_def_{{ $palette->id }}">Default</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
