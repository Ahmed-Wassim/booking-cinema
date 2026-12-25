{{-- Validation Errors --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $tenantDomainSuffix = config('tenancy.tenant_domain_suffix', '.cinema.test');
    $domainValue = isset($tenant) && $tenant->domains->count() > 0 ? $tenant->domains->first()->domain : '';
    if ($domainValue !== '' && str_ends_with($domainValue, $tenantDomainSuffix)) {
        $domainValue = substr($domainValue, 0, -strlen($tenantDomainSuffix));
    }

    $activeSub = isset($tenant) ? $tenant->subscriptions->firstWhere('status', 'active') : null;
    $currentPlanId = $activeSub ? $activeSub->plan_id : null;
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="id" class="form-label">Tenant ID (Unique identifier)</label>
        <input type="text" name="id" id="id" class="form-control" value="{{ old('id', $tenant->id ?? '') }}"
            placeholder="e.g. acme-corp" required {{ isset($tenant) ? 'readonly' : '' }}>
        <div class="form-text">This is the unique identifier for the tenant (used for database name).</div>
    </div>

    <div class="col-md-6 mb-3">
        <label for="company_name" class="form-label">Cinema Display Name</label>
        <input type="text" name="company_name" id="company_name" class="form-control"
            value="{{ old('company_name', $tenant->company_name ?? '') }}" placeholder="e.g. Starlight Cinema">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="domain" class="form-label">Subdomain</label>
        <div class="input-group">
            <input type="text" class="form-control" id="domain" name="domain" value="{{ old('domain', $domainValue) }}"
                placeholder="e.g. acme" required {{ isset($tenant) ? 'readonly' : '' }}>
            <span class="input-group-text">{{ $tenantDomainSuffix }}</span>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label for="plan_id" class="form-label">Subscription Plan</label>
        <select class="form-select" id="plan_id" name="plan_id" required>
            <option value="" disabled {{ !$currentPlanId ? 'selected' : '' }}>Select a Plan</option>
            @foreach($plans ?? [] as $plan)
                <option value="{{ $plan->id }}" {{ old('plan_id', $currentPlanId) == $plan->id ? 'selected' : '' }}>
                    {{ $plan->name }} -
                    {{ $currentCurrency->getSymbol() }}{{ number_format($plan->price, 2) }}/{{ ucfirst($plan->billing_interval) }}
                </option>
            @endforeach
        </select>
    </div>
</div>

@if(isset($templates) && $templates->count() > 0)
    @php
        $selectedTplId = old('template_id', $tenant->template_id ?? $templates->first()->id);
        $selectedPalId = old('template_palette_id', $tenant->template_palette_id ?? null);
        $tplPaletteMap = $templates->mapWithKeys(fn ($t) => [
            $t->id => $t->palettes->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'is_default' => $p->is_default])->values(),
        ]);
    @endphp
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="template_id" class="form-label">Design Template</label>
            <select class="form-select" id="template_id" name="template_id">
                @foreach($templates as $tpl)
                    <option value="{{ $tpl->id }}" {{ (string) $selectedTplId === (string) $tpl->id ? 'selected' : '' }}>
                        {{ $tpl->name }} ({{ ucfirst($tpl->layout_type) }}){{ $tpl->is_paid ? ' — Paid' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label for="template_palette_id" class="form-label">Color Palette</label>
            <select class="form-select" id="template_palette_id" name="template_palette_id"></select>
        </div>
    </div>

    <script>
        (function () {
            const map = @json($tplPaletteMap);
            const tplSelect = document.getElementById('template_id');
            const palSelect = document.getElementById('template_palette_id');
            const initialPal = @json($selectedPalId);

            function syncPalettes(preserve) {
                const list = map[tplSelect.value] || [];
                palSelect.innerHTML = list.map(p => {
                    const selected = preserve && String(preserve) === String(p.id)
                        ? 'selected'
                        : (!preserve && p.is_default ? 'selected' : '');
                    return `<option value="${p.id}" ${selected}>${p.name}</option>`;
                }).join('');
            }

            tplSelect.addEventListener('change', () => syncPalettes(null));
            syncPalettes(initialPal);
        })();
    </script>
@endif