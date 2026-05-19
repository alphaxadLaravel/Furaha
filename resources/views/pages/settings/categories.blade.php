@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="mb-1">Categories</h4>
        <p class="text-muted mb-0">Manage categories with name and type.</p>
    </div>
    <div class="col-auto d-flex gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-1"></i> Back</a>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="ti ti-plus me-1"></i> Add Category
        </button>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <h5 class="card-title mb-0">Category List</h5>
        <input type="search" class="form-control form-control-sm" style="min-width: 200px;" placeholder="Search...">
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Category Type</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Furaha Events</td>
                        <td>Event</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-icon btn-outline-primary btn-edit-category"
                                title="Edit"
                                data-id="1"
                                data-name="Furaha Events"
                                data-type="event"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal">
                                <i class="ti ti-edit"></i>
                            </button>
                            <a href="#" class="btn btn-sm btn-icon btn-outline-danger" title="Delete"><i class="ti ti-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Uzuni Events</td>
                        <td>Event</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-icon btn-outline-primary btn-edit-category"
                                title="Edit"
                                data-id="2"
                                data-name="Uzuni Events"
                                data-type="event"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal">
                                <i class="ti ti-edit"></i>
                            </button>
                            <a href="#" class="btn btn-sm btn-icon btn-outline-danger" title="Delete"><i class="ti ti-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Payment Types</td>
                        <td>Payment</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-icon btn-outline-primary btn-edit-category"
                                title="Edit"
                                data-id="3"
                                data-name="Payment Types"
                                data-type="payment"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal">
                                <i class="ti ti-edit"></i>
                            </button>
                            <a href="#" class="btn btn-sm btn-icon btn-outline-danger" title="Delete"><i class="ti ti-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Member Status</td>
                        <td>Member</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-icon btn-outline-primary btn-edit-category"
                                title="Edit"
                                data-id="4"
                                data-name="Member Status"
                                data-type="member"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal">
                                <i class="ti ti-edit"></i>
                            </button>
                            <a href="#" class="btn btn-sm btn-icon btn-outline-danger" title="Delete"><i class="ti ti-trash"></i></a>
                        </td>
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

{{-- Create Category Modal --}}
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createCategoryModalLabel">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="#" method="POST" id="createCategoryForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="create_name">Category Name</label>
                        <input type="text" class="form-control" id="create_name" name="name" placeholder="e.g. Furaha Events" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="create_type">Category Type</label>
                        <select class="form-select" id="create_type" name="type" required>
                            <option value="">Select type</option>
                            <option value="event">Event</option>
                            <option value="payment">Payment</option>
                            <option value="member">Member</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Category Modal --}}
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="#" method="POST" id="editCategoryForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="edit_name">Category Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" placeholder="e.g. Furaha Events" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label" for="edit_type">Category Type</label>
                        <select class="form-select" id="edit_type" name="type" required>
                            <option value="">Select type</option>
                            <option value="event">Event</option>
                            <option value="payment">Payment</option>
                            <option value="member">Member</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="ti ti-check me-1"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit-category').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id || '';
            document.getElementById('edit_name').value = this.dataset.name || '';
            document.getElementById('edit_type').value = this.dataset.type || '';
        });
    });

    document.getElementById('createCategoryModal')?.addEventListener('hidden.bs.modal', function() {
        document.getElementById('createCategoryForm')?.reset();
    });
</script>
@endpush
