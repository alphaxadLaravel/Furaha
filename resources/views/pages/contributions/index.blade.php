@extends('layouts.app')

@section('title', 'Contributions')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="mb-1">Contributions</h4>
        <p class="text-muted mb-0">Manage member contributions.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('contributions.bulk') }}" class="btn btn-outline-secondary me-2"><i class="ti ti-cloud-upload me-1"></i> Bulk Upload</a>
        <a href="{{ route('contributions.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Add Contribution</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">Contribution List</h5>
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
                        <th>Member ID</th>
                        <th>Amount</th>
                        <th>Period</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>John Mwangi</td>
                        <td>MEM-001</td>
                        <td>50,000</td>
                        <td>Jan 2025</td>
                        <td>15 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jane Akinyi</td>
                        <td>MEM-002</td>
                        <td>45,000</td>
                        <td>Jan 2025</td>
                        <td>16 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Peter Ochieng</td>
                        <td>MEM-003</td>
                        <td>52,000</td>
                        <td>Jan 2025</td>
                        <td>17 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Mary Wanjiku</td>
                        <td>MEM-004</td>
                        <td>48,000</td>
                        <td>Jan 2025</td>
                        <td>18 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>John Mwangi</td>
                        <td>MEM-001</td>
                        <td>50,000</td>
                        <td>Feb 2025</td>
                        <td>14 Feb 2025</td>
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
