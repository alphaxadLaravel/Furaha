@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="mb-1">Payments</h4>
        <p class="text-muted mb-0">Manage payment records.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Record Payment</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">Payment List</h5>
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
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>John Mwangi</td>
                        <td>PAY-001</td>
                        <td>50,000</td>
                        <td>Contribution</td>
                        <td>15 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jane Akinyi</td>
                        <td>PAY-002</td>
                        <td>20,000</td>
                        <td>Furaha</td>
                        <td>22 Jan 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Peter Ochieng</td>
                        <td>PAY-003</td>
                        <td>45,000</td>
                        <td>Contribution</td>
                        <td>01 Feb 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Mary Wanjiku</td>
                        <td>PAY-004</td>
                        <td>15,000</td>
                        <td>Uzuni</td>
                        <td>12 Feb 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>John Mwangi</td>
                        <td>PAY-005</td>
                        <td>50,000</td>
                        <td>Contribution</td>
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
