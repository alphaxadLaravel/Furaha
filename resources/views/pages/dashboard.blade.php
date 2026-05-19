@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-furaha .page-title { color: #0E3031; }
    body.admin-dark .dashboard-furaha .page-title { color: #e9ecef; }
    .dashboard-furaha .stat-card { border-radius: 0.75rem; border: none; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; }
    .dashboard-furaha .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.08) !important; }
    body.admin-dark .dashboard-furaha .stat-card:hover { box-shadow: 0 6px 16px rgba(0,0,0,0.25) !important; }
    .dashboard-furaha .stat-card .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; flex-shrink: 0; }
    .dashboard-furaha .stat-card .stat-value { font-size: 1.5rem; font-weight: 700; color: #0E3031; line-height: 1.2; }
    body.admin-dark .dashboard-furaha .stat-card .stat-value { color: #e9ecef; }
    .dashboard-furaha .stat-card .stat-label { font-size: 0.8rem; color: #6c757d; }
    body.admin-dark .dashboard-furaha .stat-card .stat-label { color: #adb5bd; }
    .dashboard-furaha .chart-card { border-radius: 0.75rem; border: none; }
    .dashboard-furaha .chart-wrap { position: relative; height: 320px; }
</style>
<div class="dashboard-furaha">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h4 class="page-title mb-1">Dashboard</h4>
            <p class="text-muted mb-0">Furaha na Uzuni overview.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="stat-icon" style="background: rgba(38,169,224,0.15); color: #26a9e0;"><i class="ti ti-users-group"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Members</div>
                    </div>
                </div>
                <a href="{{ route('members.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="stat-icon" style="background: rgba(139,197,63,0.2); color: #8BC53F;"><i class="ti ti-building-bank"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Contributions</div>
                    </div>
                </div>
                <a href="{{ route('contributions.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="stat-icon" style="background: rgba(14,48,49,0.12); color: #0E3031;"><i class="ti ti-calendar-event"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Furaha Events</div>
                    </div>
                </div>
                <a href="{{ route('furaha-events.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="stat-icon" style="background: rgba(38,169,224,0.15); color: #26a9e0;"><i class="ti ti-heart"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Uzuni Events</div>
                    </div>
                </div>
                <a href="{{ route('uzuni-events.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="stat-icon" style="background: rgba(139,197,63,0.2); color: #8BC53F;"><i class="ti ti-wallet"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Payments</div>
                    </div>
                </div>
                <a href="{{ route('payments.index') }}" class="stretched-link"></a>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card stat-card shadow-sm">
                <div class="card-body d-flex align-items-center gap-2">
                    <div class="stat-icon" style="background: rgba(14,48,49,0.12); color: #0E3031;"><i class="ti ti-circle-check"></i></div>
                    <div class="min-w-0">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <a href="{{ route('reports.index') }}" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card chart-card shadow-sm">
                <div class="card-header bg-transparent border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0">Contributions</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="chartPeriodDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-calendar me-1"></i> <span id="chartPeriodLabel">Monthly</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="chartPeriodDropdown">
                            <li><a class="dropdown-item" href="#" data-period="weekly">Weekly</a></li>
                            <li><a class="dropdown-item active" href="#" data-period="monthly">Monthly</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-wrap">
                        <canvas id="chartContributions"></canvas>
                    </div>
                </div>
            </div>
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

    var chartData = {
        weekly: { labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], data: [45, 62, 38, 71, 55, 40, 58] },
        monthly: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], data: [420, 380, 510, 490, 550, 600, 580, 620, 590, 640, 610, 0] }
    };

    var ctx = document.getElementById('chartContributions');
    if (!ctx) return;

    var chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.monthly.labels,
            datasets: [{
                label: 'Contributions',
                data: chartData.monthly.data,
                borderColor: '#26a9e0',
                backgroundColor: 'rgba(38, 169, 224, 0.12)',
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#26a9e0',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: textColor, maxRotation: 45 } },
                y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: textColor } }
            }
        }
    });

    document.querySelectorAll('[data-period]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            var period = this.getAttribute('data-period');
            document.querySelector('[data-period].active').classList.remove('active');
            this.classList.add('active');
            document.getElementById('chartPeriodLabel').textContent = period === 'weekly' ? 'Weekly' : 'Monthly';
            var d = chartData[period];
            chart.data.labels = d.labels;
            chart.data.datasets[0].data = d.data;
            chart.data.datasets[0].label = period === 'weekly' ? 'Contributions (Weekly)' : 'Contributions';
            chart.update();
        });
    });
});
</script>
@endpush
@endsection
