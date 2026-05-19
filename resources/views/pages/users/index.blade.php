@extends('layouts.app')

@section('title', 'User & Roles')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="mb-1">User & Roles</h4>
        <p class="text-muted mb-0">Manage users and roles.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Add User</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">User List</h5>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Admin User</td>
                        <td>admin@example.com</td>
                        <td><span class="badge bg-primary">Admin</span></td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>21 Feb 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jane Clerk</td>
                        <td>jane@example.com</td>
                        <td><span class="badge bg-info">Clerk</span></td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>20 Feb 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Peter Auditor</td>
                        <td>peter@example.com</td>
                        <td><span class="badge bg-secondary">Auditor</span></td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>19 Feb 2025</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Mary Support</td>
                        <td>mary@example.com</td>
                        <td><span class="badge bg-secondary">Support</span></td>
                        <td><span class="badge bg-warning">Inactive</span></td>
                        <td>—</td>
                        <td class="text-end"><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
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
