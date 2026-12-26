@extends('landlord.layouts.app')

@section('title', __('landlord.Registration Requests'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="page-title mb-2">{{ __('landlord.Registration Requests') }}</h1>
            <p class="text-muted mb-0">Review new cinema registrations and their payment status.</p>
        </div>
    </div>

    <div class="card border-0">
        <div class="card-body p-0">
            <div class="d-flex justify-content-between align-items-center gap-3 px-3 px-lg-4 py-3 border-bottom">
                <div>
                    <h2 class="h6 mb-1 fw-semibold">All requests</h2>
                    <p class="small text-muted mb-0">Registration and payment details</p>
                </div>
                <span class="text-muted small">{{ $requests->total() }} total</span>
            </div>

            <div class="table-responsive border-0">
                <table class="table align-middle registration-table">
                    <thead>
                        <tr>
                            <th>Cinema</th>
                            <th>Domain</th>
                            <th>Contact</th>
                            <th>Plan</th>
                            <th>Design</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $request)
                            @php($payment = $request->getPaidPayment())
                            <tr>
                                <td class="fw-semibold">{{ $request->company_name }}</td>
                                <td><a href="https://{{ $request->domain }}" target="_blank" rel="noopener" class="text-nowrap">{{ $request->domain }}</a></td>
                                <td>
                                    <div class="fw-medium">{{ $request->name }}</div>
                                    <a class="small text-muted" href="mailto:{{ $request->email }}">{{ $request->email }}</a>
                                </td>
                                <td>
                                    @if ($request->plan)
                                        <span class="plan-badge">{{ $request->plan->name }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($request->template)
                                        <div class="d-flex align-items-center gap-2 text-nowrap">
                                            <span class="rounded-circle border d-inline-block flex-shrink-0" style="width:14px;height:14px;background:{{ $request->palette?->swatches[2] ?? '#888' }}"></span>
                                            <span>{{ $request->template->name }}<small class="d-block text-muted">{{ $request->palette?->name ?? 'Default' }}</small></span>
                                        </div>
                                    @else
                                        <span class="text-muted">Default</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($payment?->status === \App\Domain\Landlord\Enums\PaymentStatusEnum::PAID)
                                        <span class="badge bg-success">Paid</span>
                                    @elseif ($payment?->status === \App\Domain\Landlord\Enums\PaymentStatusEnum::PENDING)
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($payment)
                                        <span class="badge bg-danger">{{ ucfirst($payment->status->value) }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($request->status === \App\Domain\Landlord\Enums\RegistrationRequestStatusEnum::PENDING)
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($request->status === \App\Domain\Landlord\Enums\RegistrationRequestStatusEnum::APPROVED)
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-secondary">Rejected</span>
                                    @endif
                                </td>
                                <td class="text-nowrap text-muted">{{ $request->created_at->format('M d, Y H:i') }}</td>
                                <td class="text-end text-nowrap">
                                    @if ($request->status === \App\Domain\Landlord\Enums\RegistrationRequestStatusEnum::PENDING)
                                        @can('update', $request)
                                            <form action="{{ route('landlord.registration-requests.approve', $request) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Approve and create tenant" onclick="return confirm('Approve this request and create the tenant?')">
                                                    <i class="bi bi-check-lg"></i><span class="ms-1">Approve</span>
                                                </button>
                                            </form>
                                            <form action="{{ route('landlord.registration-requests.reject', $request) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Reject request" onclick="return confirm('Reject this request?')">
                                                    <i class="bi bi-x-lg"></i><span class="ms-1">Reject</span>
                                                </button>
                                            </form>
                                        @endcan
                                    @else
                                        <span class="text-muted small">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">No registration requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($requests->hasPages())
                <div class="d-flex justify-content-end px-3 px-lg-4 py-3 border-top">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
