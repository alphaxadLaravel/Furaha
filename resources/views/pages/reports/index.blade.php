@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="mb-1">Reports</h4>
        <p class="text-muted mb-0">View and export reports.</p>
    </div>
    <div class="col-auto">
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-download me-1"></i> Download / Export
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="ti ti-file-type-pdf me-2"></i> Export as PDF</a></li>
                <li><a class="dropdown-item" href="#"><i class="ti ti-file-spreadsheet me-2"></i> Export as Excel</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-transparent py-3">
        <h5 class="card-title mb-0">Contributions by Month</h5>
    </div>
    <div class="card-body">
        <div style="position: relative; height: 420px;">
            <canvas id="reportChartBar"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var isDark = document.body.classList.contains('admin-dark');
    var gridColor = isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.06)';
    var textColor = isDark ? '#adb5bd' : '#6c757d';

    var ctx = document.getElementById('reportChartBar');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Contributions (TZS)',
                data: [82000, 156000, 94000, 178000, 132000, 205000, 195000, 89000, 167000, 143000, 118000, 189000],
                backgroundColor: 'rgba(241, 173, 29, 0.8)',
                borderColor: '#F1AD1D',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: true } },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: textColor } },
                y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor } }
            }
        }
    });
});
</script>
@endpush
@endsection
