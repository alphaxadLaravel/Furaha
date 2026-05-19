@extends('layouts.app')

@section('title', 'Members')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="mb-1">Members</h4>
        <p class="text-muted mb-0">Manage members.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('members.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Register Member</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">Member List</h5>
        <div class="d-flex align-items-center gap-2">
            <input type="search" class="form-control form-control-sm" style="min-width: 200px;" placeholder="Search...">
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ref No</th>
                        <th>Name</th>
                        <th>NIDA</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>DOJ</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                    <tr>
                        <td>{{ $members->firstItem() + $loop->index }}</td>
                        <td>{{ $member->ref_no }}</td>
                        <td>{{ $member->full_name }}</td>
                        <td>{{ $member->nida ?? '—' }}</td>
                        <td>{{ $member->phone ?? '—' }}</td>
                        <td>{{ $member->email ?? '—' }}</td>
                        <td>{{ $member->doj ? $member->doj->format('d M Y') : '—' }}</td>
                        <td>
                            @if($member->member_status === 'Active')
                                <span class="badge bg-success">{{ $member->member_status }}</span>
                            @elseif($member->member_status === 'Pending')
                                <span class="badge bg-warning">{{ $member->member_status }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $member->member_status }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('members.show', $member->id) }}" class="btn btn-sm btn-outline-secondary me-1" title="View"><i class="ti ti-eye"></i></a>
                            <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="ti ti-edit"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No members yet. <a href="{{ route('members.create') }}">Register first member</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($members->hasPages())
    <div class="card-footer bg-transparent d-flex justify-content-end py-2">
        {{ $members->links() }}
    </div>
    @endif
</div>
@endsection
