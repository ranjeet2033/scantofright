@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Revenue Analysis</h1>
        <div class="page-subtitle mt-1">Comprehensive revenue insights and financial performance metrics</div>
    </div>
    <div class="mt-3 mt-md-0">
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
    </div>
</div>

<!-- Filters & Controls Card -->
<div class="filter-card">
    <div class="filter-title">
        <i class="fas fa-filter text-secondary"></i> Filters & Controls
    </div>
    <div class="select-row">
        <div style="flex: 1; display: flex; flex-direction: column; gap: 0.4rem;">
            <span class="text-secondary" style="font-size: 0.75rem; font-weight: 600;">Date Range</span>
            <select class="filter-select" style="width: 100%;">
                <option>Last 12 Months</option>
            </select>
        </div>
        <div style="flex: 1; display: flex; flex-direction: column; gap: 0.4rem;">
            <span class="text-secondary" style="font-size: 0.75rem; font-weight: 600;">Service Type</span>
            <select class="filter-select" style="width: 100%;">
                <option>All Services</option>
            </select>
        </div>
        <div style="flex: 1; display: flex; flex-direction: column; gap: 0.4rem;">
            <span class="text-secondary" style="font-size: 0.75rem; font-weight: 600;">Client Segment</span>
            <select class="filter-select" style="width: 100%;">
                <option>All Clients</option>
            </select>
        </div>
        <div style="display: flex; flex-direction: column; gap: 0.4rem; justify-content: flex-end;">
            <span class="text-secondary" style="font-size: 0.75rem; font-weight: 600;">Chart Type</span>
            <div class="chart-icon-group">
                <button class="chart-icon-btn active"><i class="fas fa-chart-bar"></i></button>
                <button class="chart-icon-btn"><i class="fas fa-chart-line"></i></button>
                <button class="chart-icon-btn"><i class="fas fa-chart-pie"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Revenue</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <h2 class="stat-value">${{ number_format($totalRevenue, 2) }}</h2>
            <p class="stat-subtext"><span class="trend-up"><i class="fas fa-arrow-up"></i> +15.7%</span> from last year</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Monthly Growth</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <h2 class="stat-value">+12.5%</h2>
            <p class="stat-subtext">Consistent upward trend</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Avg Order Value</p>
                <div class="stat-icon-wrapper" style="color: #f97316; background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.2);">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            <h2 class="stat-value">${{ number_format($avgOrderValue, 2) }}</h2>
            <p class="stat-subtext">{{ \App\Models\Order::count() }} total orders</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Active Clients</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $activeClients }}</h2>
            <p class="stat-subtext">Registered corporate clients</p>
        </div>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">Revenue Trends</div>
        <div class="tab-item">By Services</div>
        <div class="tab-item">By Clients</div>
        <div class="tab-item">Quarterly Comparison</div>
    </div>
</div>

<!-- Chart Card -->
<div class="chart-card">
    <div class="chart-header">
        <h3 class="chart-title">Monthly Revenue & Profit Trends</h3>
        <p class="chart-subtitle">Revenue and profit performance over the last 12 months</p>
    </div>
    <div style="height: 400px; position: relative;">
        <canvas id="revenueChart"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const gridColor = 'rgba(255, 255, 255, 0.05)';
        const textColor = '#a1a1aa';
        
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Profit',
                        data: [33000, 36000, 39000, 41000, 43000, 44000, 50000, 53000, 55000, 57000, 59000, 63000],
                        backgroundColor: '#10b981',
                        borderRadius: 4
                    },
                    {
                        label: 'Revenue',
                        data: [180000, 195000, 210000, 220000, 230000, 240000, 270000, 285000, 300000, 310000, 320000, 340000],
                        backgroundColor: '#8b5cf6',
                        borderRadius: 4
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
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor,
                            callback: function(value) {
                                return '$' + (value / 1000) + 'K';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection

