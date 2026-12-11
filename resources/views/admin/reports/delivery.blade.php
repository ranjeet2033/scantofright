@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Delivery Performance</h1>
        <div class="page-subtitle mt-1">Monitor and analyze delivery metrics and carrier performance</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
        <button class="btn-white"><i class="fas fa-sync-alt"></i> Refresh</button>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">Overview</div>
        <div class="tab-item">Carriers</div>
        <div class="tab-item">Regions</div>
        <div class="tab-item">Deliveries</div>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">On-Time Delivery Rate</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $onTimeRate }}%</h2>
            <p class="stat-subtext"><span class="trend-badge"><i class="fas fa-arrow-up"></i> +2.5%</span> from last month</p>
            <div class="progress mt-3" style="height: 6px; background: rgba(255,255,255,0.1);">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $onTimeRate }}%"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Average Delivery Time</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $avgDeliveryDays }} days</h2>
            <p class="stat-subtext"><span class="trend-badge trend-down-badge"><i class="fas fa-arrow-down"></i> -0.3 days</span> from last month</p>
            
            <div class="card-substats">
                <div class="substat-col">
                    <span class="substat-label">Fastest</span>
                    <span class="substat-val">1.0 day</span>
                </div>
                <div class="substat-col">
                    <span class="substat-label">Average</span>
                    <span class="substat-val">{{ $avgDeliveryDays }} days</span>
                </div>
                <div class="substat-col">
                    <span class="substat-label">Slowest</span>
                    <span class="substat-val">4.5 days</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Customer Satisfaction</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $customerSatisfaction }}/5</h2>
            <p class="stat-subtext"><span class="trend-badge"><i class="fas fa-arrow-up"></i> +0.3</span> from last month</p>
            <div class="mt-3 d-flex gap-1 align-items-center">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($customerSatisfaction))
                        <i class="fas fa-star rating-star"></i>
                    @else
                        <i class="far fa-star rating-star-empty"></i>
                    @endif
                @endfor
            </div>
        </div>
    </div>
</div>

<!-- Main Trends Card -->
<div class="chart-card">
    <div class="chart-header">
        <div>
            <h3 class="chart-title">Delivery Performance Trends</h3>
            <p class="chart-subtitle">Monthly on-time vs. delayed delivery percentages</p>
        </div>
        <div class="chart-toggle-group">
            <button class="chart-toggle-btn active"><i class="fas fa-chart-bar"></i> Bar</button>
            <button class="chart-toggle-btn"><i class="fas fa-chart-line"></i> Line</button>
        </div>
    </div>
    <div style="height: 350px; position: relative;">
        <canvas id="trendsChart"></canvas>
    </div>
</div>

<!-- Bottom Doughnut Charts -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="chart-card h-100">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">On-Time vs Delayed Deliveries</h3>
                    <p class="chart-subtitle">Distribution of delivery statuses</p>
                </div>
            </div>
            <div style="height: 250px; display: flex; align-items: center; justify-content: center; position: relative;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="chart-card h-100">
            <div class="chart-header">
                <div>
                    <h3 class="chart-title">Delay Reasons</h3>
                    <p class="chart-subtitle">Common causes for delivery delays</p>
                </div>
            </div>
            <div style="height: 250px; display: flex; align-items: center; justify-content: center; position: relative;">
                <canvas id="reasonsChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Shared Chart.js options for dark theme
        const gridColor = 'rgba(255, 255, 255, 0.05)';
        const textColor = '#a1a1aa';
        
        // 1. Monthly Trends Chart
        const ctxTrends = document.getElementById('trendsChart').getContext('2d');
        new Chart(ctxTrends, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Delayed',
                        data: [20, 18, 21, 19, 16, 14, 17, 15, 13, 16, 18, 17],
                        backgroundColor: '#f97316',
                        borderRadius: 4
                    },
                    {
                        label: 'On Time',
                        data: [80, 82, 79, 81, 84, 86, 83, 85, 87, 84, 82, 83],
                        backgroundColor: '#3b82f6',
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
                            color: textColor
                        },
                        max: 100
                    }
                }
            }
        });

        // 2. Status Distribution Chart
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'pie',
            data: {
                labels: ['On-Time', 'Delayed'],
                datasets: [{
                    data: [85.9, 14.1],
                    backgroundColor: ['#3b82f6', '#10b981'],
                    borderWidth: 0
                }]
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
                            padding: 10
                        }
                    }
                }
            }
        });

        // 3. Delay Reasons Chart
        const ctxReasons = document.getElementById('reasonsChart').getContext('2d');
        new Chart(ctxReasons, {
            type: 'pie',
            data: {
                labels: ['Traffic', 'Weather', 'Customs', 'Mechanical', 'Others'],
                datasets: [{
                    data: [35, 25, 15, 15, 10],
                    backgroundColor: ['#10b981', '#3b82f6', '#8b5cf6', '#f97316', '#a1a1aa'],
                    borderWidth: 0
                }]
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
                            padding: 10
                        }
                    }
                }
            }
        });
    });
</script>
@endsection

