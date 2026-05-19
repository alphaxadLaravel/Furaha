@extends('layouts.app')

@section('title', 'Activity Logs')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h4 class="mb-1">Activity Logs</h4>
        <p class="text-muted mb-0">User activity history.</p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">Activity Log</h5>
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
                        <th>User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP Address</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Admin User</td>
                        <td>Login</td>
                        <td>Successful login</td>
                        <td>127.0.0.1</td>
                        <td>21 Feb 2025, 10:30</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Admin User</td>
                        <td>Create</td>
                        <td>Member: John Mwangi</td>
                        <td>127.0.0.1</td>
                        <td>21 Feb 2025, 09:15</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Jane Clerk</td>
                        <td>Update</td>
                        <td>Contribution #3</td>
                        <td>192.168.1.10</td>
                        <td>20 Feb 2025, 16:45</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Admin User</td>
                        <td>Approve</td>
                        <td>Furaha Event #2</td>
                        <td>127.0.0.1</td>
                        <td>20 Feb 2025, 14:20</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Peter Auditor</td>
                        <td>Export</td>
                        <td>Contributions Report</td>
                        <td>192.168.1.12</td>
                        <td>19 Feb 2025, 11:00</td>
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
