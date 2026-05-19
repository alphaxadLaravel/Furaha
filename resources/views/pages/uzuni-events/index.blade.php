@extends('layouts.app')

@section('title', 'Uzuni Events')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="mb-1">Uzuni Events</h4>
        <p class="text-muted mb-0">Manage Uzuni event submissions.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('uzuni-events.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Submit Uzuni</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">Uzuni Event List</h5>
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
                        <th>Member</th>
                        <th>Beneficiary</th>
                        <th>Event Date</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>John Mwangi</td>
                        <td>Grace Mwangi</td>
                        <td>10 Jan 2025</td>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td>08 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jane Akinyi</td>
                        <td>David Akinyi</td>
                        <td>25 Jan 2025</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td>22 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Peter Ochieng</td>
                        <td>Rose Ochieng</td>
                        <td>02 Feb 2025</td>
                        <td><span class="badge bg-success">Approved</span></td>
                        <td>30 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Mary Wanjiku</td>
                        <td>Joseph Wanjiku</td>
                        <td>15 Feb 2025</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td>12 Feb 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent d-flex justify-content-end py-2">
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
</div>
@endsection
