@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h4 class="mb-1">Record Payment</h4>
        <p class="text-muted mb-0">Record a new payment.</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-1"></i> Back</a>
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
                    <label class="form-label">Payment Type</label>
                    <select class="form-select" name="payment_type" required>
                        <option value="">Select type</option>
                        <option value="contribution">Contribution</option>
                        <option value="furaha">Furaha</option>
                        <option value="uzuni">Uzuni</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Amount</label>
                    <input type="number" class="form-control" name="amount" placeholder="0" min="0" step="0.01" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Reference</label>
                    <input type="text" class="form-control" name="reference" placeholder="e.g. PAY-001">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Payment Date</label>
                    <input type="date" class="form-control" name="payment_date" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" rows="2" placeholder="Optional notes"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Record Payment</button>
                    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
