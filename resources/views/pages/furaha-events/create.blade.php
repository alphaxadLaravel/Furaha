@extends('layouts.app')

@section('title', 'Submit Furaha')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h4 class="mb-1">Submit Furaha</h4>
        <p class="text-muted mb-0">Submit a Furaha event (birth, wedding, graduation).</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('furaha-events.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-1"></i> Back</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="#" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Member</label>
                    <select class="form-select" name="member_id" required>
                        <option value="">Select member</option>
                        <option value="1">John Mwangi (MEM-001)</option>
                        <option value="2">Jane Akinyi (MEM-002)</option>
                        <option value="3">Peter Ochieng (MEM-003)</option>
                        <option value="4">Mary Wanjiku (MEM-004)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Event Type</label>
                    <select class="form-select" name="event_type" required>
                        <option value="">Select type</option>
                        <option value="birth">Birth</option>
                        <option value="wedding">Wedding</option>
                        <option value="graduation">Graduation</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Event Date</label>
                    <input type="date" class="form-control" name="event_date" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description / Notes</label>
                    <textarea class="form-control" name="description" rows="3" placeholder="Event details"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Supporting Documents</label>
                    <input type="file" class="form-control" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Submit Furaha</button>
                    <a href="{{ route('furaha-events.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
