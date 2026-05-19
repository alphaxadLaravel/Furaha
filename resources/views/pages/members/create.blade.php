@extends('layouts.app')

@section('title', 'Register Member')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h4 class="mb-1">Register Member</h4>
        <p class="text-muted mb-0">Add a new member.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-1"></i> Back</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('members.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Ref No <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('ref_no') is-invalid @enderror" name="ref_no" value="{{ old('ref_no') }}" placeholder="e.g. MEM-001" required>
                    @error('ref_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">NIDA</label>
                    <input type="text" class="form-control @error('nida') is-invalid @enderror" name="nida" value="{{ old('nida') }}" placeholder="National ID">
                    @error('nida')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Joining</label>
                    <input type="date" class="form-control @error('doj') is-invalid @enderror" name="doj" value="{{ old('doj') }}">
                    @error('doj')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name') }}" required>
                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Middle Name</label>
                    <input type="text" class="form-control" name="middle_name" value="{{ old('middle_name') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" required>
                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender">
                        <option value="">— Select —</option>
                        <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="07xxxxxxxx">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Member Status</label>
                    <select class="form-select" name="member_status">
                        <option value="Active" {{ old('member_status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Pending" {{ old('member_status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Inactive" {{ old('member_status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Account No</label>
                    <input type="text" class="form-control" name="account_no" value="{{ old('account_no') }}" placeholder="Bank account number">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bank Name</label>
                    <input type="text" class="form-control" name="bank_name" value="{{ old('bank_name') }}" placeholder="e.g. KCB Bank">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Register Member</button>
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
