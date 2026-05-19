@extends('layouts.app')

@section('title', $member->full_name . ' – Member Profile')

@section('content')
<style>
    .member-profile .page-title { color: #0E3031; }
    body.admin-dark .member-profile .page-title { color: #e9ecef; }
    .member-profile .stat-card { border-radius: 0.75rem; border: none; transition: transform 0.2s, box-shadow 0.2s; }
    .member-profile .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.08) !important; }
    body.admin-dark .member-profile .stat-card:hover { box-shadow: 0 6px 16px rgba(0,0,0,0.25) !important; }
    .member-profile .stat-card .stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; }
    .member-profile .stat-card .stat-value { font-size: 1.35rem; font-weight: 700; color: #0E3031; line-height: 1.2; }
    body.admin-dark .member-profile .stat-card .stat-value { color: #e9ecef; }
    .member-profile .stat-card .stat-label { font-size: 0.75rem; color: #6c757d; }
    body.admin-dark .member-profile .stat-card .stat-label { color: #adb5bd; }
    .member-profile .profile-avatar { width: 56px; height: 56px; border-radius: 50%; background: #e9ecef; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: 700; color: #495057; border: 2px solid #dee2e6; flex-shrink: 0; }
    body.admin-dark .member-profile .profile-avatar { background: rgba(255,255,255,0.1); color: #adb5bd; border-color: rgba(255,255,255,0.15); }
    .member-profile .info-card { border-radius: 0.75rem; border: none; }
    .member-profile .detail-cell { padding: 0.5rem 0.75rem; }
    .member-profile .detail-cell .label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.03em; color: #6c757d; margin-bottom: 0.15rem; }
    body.admin-dark .member-profile .detail-cell .label { color: #adb5bd; }
    .member-profile .detail-cell .value { font-size: 0.875rem; font-weight: 500; word-break: break-word; }
    .member-profile .btn-icon { width: 34px; height: 34px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 0.5rem; }
    .member-profile .nav-tabs .nav-link { color: #6c757d; border: none; border-bottom: 2px solid transparent; padding: 0.65rem 1rem; font-size: 0.875rem; font-weight: 500; }
    .member-profile .nav-tabs .nav-link.active { color: #0E3031; border-bottom-color: #F1AD1D; background: transparent; }
    body.admin-dark .member-profile .nav-tabs .nav-link.active { color: #e9ecef; }
    .member-profile .nav-tabs { border-bottom: 1px solid #eee; gap: 0.25rem; }
    body.admin-dark .member-profile .nav-tabs { border-color: rgba(255,255,255,0.1); }
    .member-profile .profile-details-grid { border-top: 1px solid #eee; margin-top: 0.75rem; padding-top: 0.75rem; }
    body.admin-dark .member-profile .profile-details-grid { border-color: rgba(255,255,255,0.1); }
</style>

<div class="member-profile">
    {{-- Header --}}
    <div class="row align-items-center mb-3">
        <div class="col">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm btn-icon" title="Back"><i class="ti ti-arrow-left"></i></a>
                <div>
                    <h4 class="page-title mb-0">Member Profile</h4>
                    <p class="text-muted mb-0 small">{{ $member->ref_no }} · {{ $member->full_name }}</p>
                </div>
            </div>
        </div>
        <div class="col-auto d-flex align-items-center gap-1">
            <a href="{{ route('members.edit', $member->id) }}" class="btn btn-primary btn-sm btn-icon" title="Edit Member"><i class="ti ti-edit"></i></a>
            <a href="{{ route('contributions.create') }}" class="btn btn-outline-secondary btn-sm btn-icon" title="Add Contribution"><i class="ti ti-plus"></i></a>
            <a href="{{ route('furaha-events.create') }}" class="btn btn-outline-secondary btn-sm btn-icon" title="Submit Event"><i class="ti ti-calendar-plus"></i></a>
            <a href="{{ route('payments.create') }}" class="btn btn-outline-secondary btn-sm btn-icon" title="Record Payment"><i class="ti ti-wallet"></i></a>
        </div>
    </div>

    {{-- Profile + details (compact, single card) --}}
    <div class="card shadow-sm info-card mb-3">
        <div class="card-body py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="profile-avatar">{{ $member->initials }}</div>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <h5 class="mb-0">{{ $member->full_name }}</h5>
                        <span class="badge {{ $member->member_status === 'Active' ? 'bg-success' : ($member->member_status === 'Pending' ? 'bg-warning' : 'bg-secondary') }}">{{ $member->member_status }}</span>
                    </div>
                    <p class="text-muted mb-0 small">{{ $member->ref_no }}@if($member->doj) · Joined {{ $member->doj->format('M Y') }}@endif</p>
                </div>
            </div>
            <div class="profile-details-grid">
                <div class="row g-0 row-cols-2 row-cols-sm-3 row-cols-lg-4 row-cols-xl-6">
                    <div class="col detail-cell">
                        <div class="label">NIDA</div>
                        <div class="value">{{ $member->nida ?? '—' }}</div>
                    </div>
                    <div class="col detail-cell">
                        <div class="label">Gender</div>
                        <div class="value">{{ $member->gender ?? '—' }}</div>
                    </div>
                    <div class="col detail-cell">
                        <div class="label">Date of Joining</div>
                        <div class="value">{{ $member->doj ? $member->doj->format('d M Y') : '—' }}</div>
                    </div>
                    <div class="col detail-cell">
                        <div class="label">Email</div>
                        <div class="value">@if($member->email)<a href="mailto:{{ $member->email }}">{{ $member->email }}</a>@else—@endif</div>
                    </div>
                    <div class="col detail-cell">
                        <div class="label">Phone</div>
                        <div class="value">@if($member->phone)<a href="tel:{{ $member->phone }}">{{ $member->phone }}</a>@else—@endif</div>
                    </div>
                    <div class="col detail-cell">
                        <div class="label">Last Contribution</div>
                        <div class="value">{{ $member->last_contribution ? $member->last_contribution->format('d M Y') : '—' }}</div>
                    </div>
                    <div class="col detail-cell">
                        <div class="label">Account No</div>
                        <div class="value">{{ $member->account_no ?? '—' }}</div>
                    </div>
                    <div class="col detail-cell">
                        <div class="label">Bank Name</div>
                        <div class="value">{{ $member->bank_name ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2 py-3">
                    <div class="stat-icon" style="background: rgba(139,197,63,0.2); color: #8BC53F;"><i class="ti ti-building-bank"></i></div>
                    <div class="min-w-0"><div class="stat-value">0</div><div class="stat-label">Contributions</div></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2 py-3">
                    <div class="stat-icon" style="background: rgba(38,169,224,0.15); color: #26a9e0;"><i class="ti ti-cash"></i></div>
                    <div class="min-w-0"><div class="stat-value">0</div><div class="stat-label">Total Contributed</div></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2 py-3">
                    <div class="stat-icon" style="background: rgba(14,48,49,0.12); color: #0E3031;"><i class="ti ti-calendar-event"></i></div>
                    <div class="min-w-0"><div class="stat-value">0</div><div class="stat-label">Events</div></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2 py-3">
                    <div class="stat-icon" style="background: rgba(139,197,63,0.2); color: #8BC53F;"><i class="ti ti-wallet"></i></div>
                    <div class="min-w-0"><div class="stat-value">0</div><div class="stat-label">Payments</div></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Full-width tabs --}}
    <div class="card shadow-sm info-card">
        <div class="card-header bg-transparent pb-0 pt-3 px-3">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-contributions" type="button">
                        <i class="ti ti-building-bank me-1"></i>Contributions
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-events" type="button">
                        <i class="ti ti-calendar-event me-1"></i>Events
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-payments" type="button">
                        <i class="ti ti-wallet me-1"></i>Payments
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-dependants" type="button">
                        <i class="ti ti-users me-1"></i>Dependants
                        @if($member->dependants->count())<span class="badge bg-secondary ms-1">{{ $member->dependants->count() }}</span>@endif
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body pt-3">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-contributions">
                    <div class="d-flex justify-content-end mb-2">
                        <a href="{{ route('contributions.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Period</th><th>Amount</th><th>Date</th></tr></thead>
                            <tbody>
                                <tr><td colspan="3" class="text-muted text-center py-4"><i class="ti ti-building-bank d-block mb-2 fs-3"></i>No contributions yet</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-events">
                    <div class="d-flex justify-content-end mb-2">
                        <a href="{{ route('furaha-events.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Type</th><th>Event / Beneficiary</th><th>Date</th><th>Status</th></tr></thead>
                            <tbody>
                                <tr><td colspan="4" class="text-muted text-center py-4"><i class="ti ti-calendar-off d-block mb-2 fs-3"></i>No events yet</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-payments">
                    <div class="d-flex justify-content-end mb-2">
                        <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Reference</th><th>Type</th><th>Amount</th><th>Date</th></tr></thead>
                            <tbody>
                                <tr><td colspan="4" class="text-muted text-center py-4"><i class="ti ti-wallet-off d-block mb-2 fs-3"></i>No payments yet</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-dependants">
                    <div class="d-flex justify-content-end mb-2">
                        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-outline-secondary">View all</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead><tr><th>Ref No</th><th>Name</th><th>Relationship</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($member->dependants as $dep)
                                <tr>
                                    <td>{{ $dep->ref_no }}</td>
                                    <td>{{ $dep->dep_name }}</td>
                                    <td>{{ $dep->relationship?->description ?? '—' }}</td>
                                    <td><span class="badge {{ $dep->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $dep->status }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-muted text-center py-4"><i class="ti ti-users d-block mb-2 fs-3"></i>No dependants registered</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
