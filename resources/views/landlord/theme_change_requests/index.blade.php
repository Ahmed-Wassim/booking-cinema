@extends('landlord.layouts.app')

@php
    use App\Domain\Landlord\Enums\ThemeChangeRequestStatusEnum;
@endphp

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800">Theme Change Requests</h1>
                <p class="text-muted mb-0">Review tenant requests to switch their storefront and dashboard template or color palette.</p>
            </div>
            <span class="badge bg-warning text-dark fs-6">{{ $pendingCount }} Pending</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <ul class="nav nav-pills mb-4">
            @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'cancelled' => 'Cancelled', 'all' => 'All'] as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('landlord.theme-change-requests.index', ['status' => $key]) }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="card shadow-sm">
            <div class="card-body">
                @forelse($requests as $req)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="mb-1">{{ $req->tenant?->displayName() ?? $req->tenant_id }}</h5>
                                <div class="small text-muted">
                                    <code>{{ $req->tenant?->domains->first()?->domain ?? $req->tenant_id }}</code>
                                    · Requested by {{ $req->requested_by_name ?? 'Tenant Admin' }}
                                    @if($req->requested_by_email) ({{ $req->requested_by_email }}) @endif
                                    · {{ $req->created_at->format('M d, Y H:i') }}
                                </div>
                            </div>
                            @php
                                $statusBadge = match($req->status) {
                                    ThemeChangeRequestStatusEnum::PENDING => 'bg-warning text-dark',
                                    ThemeChangeRequestStatusEnum::APPROVED => 'bg-success',
                                    ThemeChangeRequestStatusEnum::REJECTED => 'bg-danger',
                                    ThemeChangeRequestStatusEnum::CANCELLED => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $statusBadge }}">{{ ucfirst($req->status->value) }}</span>
                        </div>

                        <div class="row g-3 align-items-center mb-3">
                            <div class="col-md-5">
                                <div class="small text-muted text-uppercase mb-1">Current</div>
                                <div class="border rounded p-2 d-flex align-items-center gap-3">
                                    <div class="d-flex gap-1">
                                        @foreach($req->currentPalette?->swatches ?? [] as $sw)
                                            <span class="rounded border d-inline-block" style="width:18px;height:18px;background:{{ $sw }};"></span>
                                        @endforeach
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $req->currentTemplate?->name ?? 'Default' }}</div>
                                        <div class="small text-muted">{{ $req->currentPalette?->name ?? 'Default' }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-center fs-4 text-muted">→</div>
                            <div class="col-md-5">
                                <div class="small text-muted text-uppercase mb-1">Requested</div>
                                <div class="border border-primary rounded p-2 d-flex align-items-center gap-3">
                                    <div class="d-flex gap-1">
                                        @foreach($req->requestedPalette?->swatches ?? [] as $sw)
                                            <span class="rounded border d-inline-block" style="width:18px;height:18px;background:{{ $sw }};"></span>
                                        @endforeach
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $req->requestedTemplate?->name }}</div>
                                        <div class="small text-muted">{{ $req->requestedPalette?->name }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($req->tenant_note)
                            <div class="small bg-light rounded p-2 mb-2">
                                <strong>Tenant note:</strong> {{ $req->tenant_note }}
                            </div>
                        @endif

                        @if($req->admin_note)
                            <div class="small bg-info bg-opacity-10 rounded p-2 mb-2">
                                <strong>Admin note:</strong> {{ $req->admin_note }}
                                @if($req->reviewer) — <em>{{ $req->reviewer->name }}</em> @endif
                            </div>
                        @endif

                        @if($req->isPending())
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <form action="{{ route('landlord.theme-change-requests.approve', $req) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Optional approval note" style="width:220px;">
                                    <button type="submit" class="btn btn-sm btn-success"
                                        onclick="return confirm('Approve this request and apply the new design immediately?')">
                                        Approve &amp; Apply
                                    </button>
                                </form>

                                <form action="{{ route('landlord.theme-change-requests.reject', $req) }}" method="POST" class="d-flex gap-2 ms-auto">
                                    @csrf
                                    <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Reason for rejection (optional)" style="width:240px;">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Reject this theme change request?')">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">No theme change requests found for this status.</div>
                @endforelse

                <div class="d-flex justify-content-end mt-3">
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
