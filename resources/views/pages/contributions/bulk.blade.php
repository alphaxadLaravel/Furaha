@extends('layouts.app')

@section('title', 'Bulk Upload Contributions')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h4 class="mb-1">Bulk Upload</h4>
        <p class="text-muted mb-0">Upload contributions from CSV/Excel file.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('contributions.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-1"></i> Back</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Upload File</label>
                    <input type="file" class="form-control" name="file" accept=".csv,.xlsx,.xls" required>
                    <small class="text-muted">Accepted formats: CSV, Excel (.xlsx, .xls)</small>
                </div>
                <div class="col-12">
                    <a href="#" class="btn btn-link p-0">Download template</a>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Upload</button>
                    <a href="{{ route('contributions.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
