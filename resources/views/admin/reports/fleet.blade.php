@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Fleet Efficiency Analysis</h1>
        <div class="page-subtitle mt-1">Monitor and analyze fleet performance, utilization, and operational efficiency</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div style="display: flex; flex-direction: column; gap: 0.4rem;">
        <span class="text-secondary" style="font-size: 0.75rem; font-weight: 600;">Time Period</span>
        <select class="filter-select">
            <option>6 Months</option>
        </select>
    </div>
    <div style="display: flex; flex-direction: column; gap: 0.4rem;">
        <span class="text-secondary" style="font-size: 0.75rem; font-weight: 600;">Vehicle Type</span>
        <select class="filter-select">
            <option>All Types</option>
        </select>
    </div>
    <div class="search-input-wrapper" style="margin-top: 1.25rem;">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search routes...">
    </div>
    <button class="btn-outline" style="margin-top: 1.25rem;"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Fleet Utilization</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <h2 class="stat-value">91%</h2>
            <p class="stat-subtext"><span class="trend-up"><i class="fas fa-arrow-up"></i> +5.2%</span> from last month</p>
            <div class="progress mt-3" style="height: 6px; background: rgba(255,255,255,0.1);">
                <div class="progress-bar" role="progressbar" style="width: 91%; background: #fff;"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Driver Score</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $avgDriverRating }}/5</h2>
            <p class="stat-subtext">Average driver performance rating</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Active Vehicles</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $activeVehicles }}</h2>
            <p class="stat-subtext"><span style="color: #10b981; font-weight: 600;">Active & Operational</span> of {{ $totalVehicles }} total</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Maintenance Logs</p>
                <div class="stat-icon-wrapper" style="color: #f97316; background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.2);">
                    <i class="fas fa-wrench"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $maintenanceCount }} Logs</h2>
            <p class="stat-subtext">Requires regular service schedules</p>
        </div>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">Efficiency Trends</div>
        <div class="tab-item">Vehicle Analysis</div>
        <div class="tab-item">Route Performance</div>
        <div class="tab-item">Maintenance</div>
    </div>
</div>

<!-- Chart Card -->
<div class="chart-card">
    <div class="chart-header">
        <div>
            <h3 class="chart-title">Fleet Efficiency Trends</h3>
            <p class="chart-subtitle">Monthly utilization, fuel efficiency, and maintenance costs</p>
        </div>
        <div class="chart-toggle-group">
            <button class="chart-toggle-btn"><i class="fas fa-chart-bar"></i> Bar</button>
            <button class="chart-toggle-btn active"><i class="fas fa-chart-line"></i> Line</button>
            <button class="chart-toggle-btn"><i class="fas fa-chart-area"></i> Area</button>
        </div>
    </div>
    <div style="height: 400px; position: relative;">
        <canvas id="fleetChart"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const gridColor = 'rgba(255, 255, 255, 0.05)';
        const textColor = '#a1a1aa';
        
        const ctx = document.getElementById('fleetChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Fuel Efficiency',
                        data: [78, 75, 82, 80, 79, 81, 78, 80, 81, 79, 80, 82],
                        borderColor: '#10b981',
                        backgroundColor: 'transparent',
                        yAxisID: 'y',
                        tension: 0.3
                    },
                    {
                        label: 'Maintenance Cost',
                        data: [85, 78, 92, 83, 80, 89, 78, 90, 78, 88, 95, 87],
                        borderColor: '#f97316',
                        backgroundColor: 'transparent',
                        yAxisID: 'y1',
                        tension: 0.3
                    },
                    {
                        label: 'Utilization (%)',
                        data: [88, 85, 92, 90, 89, 91, 87, 90, 93, 91, 90, 91],
                        borderColor: '#3b82f6',
                        backgroundColor: 'transparent',
                        yAxisID: 'y',
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: textColor,
                            boxWidth: 12,
                            padding: 20
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor
                        },
                        max: 100
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false // prevent grid lines of y1 to overlay on y
                        },
                        ticks: {
                            color: textColor,
                            callback: function(value) {
                                return '$' + (value * 260); // scaling values for demo aesthetics
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection

