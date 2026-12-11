@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Overview</h1>
        <div class="page-subtitle">Welcome back! Here's real-time operational status for your logistics network.</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <a href="{{ route('admin.shipments.create') }}" class="btn-custom text-decoration-none"><i class="fas fa-plus-circle me-1"></i> New Shipment</a>
    </div>
</div>

<!-- Top Stats Grid -->
<div class="grid-4">
    <div class="admin-card">
        <div class="admin-card-header">
            <span>Active Shipments</span>
            <div class="icon-box blue"><i class="fas fa-box-open"></i></div>
        </div>
        <div class="admin-card-value">{{ $activeShipments }}</div>
        <div class="admin-card-meta">
            Currently in transit
            <span class="badge-green ms-auto"><i class="fas fa-truck-fast"></i> Live</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span>Delivered Dispatches</span>
            <div class="icon-box green"><i class="fas fa-check-circle"></i></div>
        </div>
        <div class="admin-card-value">{{ $deliveredToday }}</div>
        <div class="admin-card-meta">
            Completed deliveries
            <span class="badge-green ms-auto"><i class="fas fa-check"></i> Verified</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span>Pending Orders</span>
            <div class="icon-box yellow"><i class="fas fa-clock"></i></div>
        </div>
        <div class="admin-card-value text-warning">{{ $pendingOrders }}</div>
        <div class="admin-card-meta">
            Awaiting processing
            <span class="badge-red ms-auto">Action Req.</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span>Revenue (MTD)</span>
            <div class="icon-box purple"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="admin-card-value">{{ $revenueFormatted }}</div>
        <div class="admin-card-meta">
            Consignment volume total
            <span class="badge-green ms-auto">+15% <i class="fas fa-arrow-up"></i></span>
        </div>
    </div>
</div>

<div class="grid-3">
    <div class="admin-card">
        <div class="admin-card-header">
            <span>On-Time Dispatch Rate</span>
            <div class="icon-box green"><i class="fas fa-circle-check"></i></div>
        </div>
        <div class="admin-card-value">{{ $onTimeRate }}%</div>
        <div class="admin-card-meta">
            Service reliability index
            <span class="badge-green ms-auto">Optimal</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span>Active Clients</span>
            <div class="icon-box blue"><i class="fas fa-users"></i></div>
        </div>
        <div class="admin-card-value">{{ $activeClients }}</div>
        <div class="admin-card-meta">
            Registered corporate clients
            <span class="badge-green ms-auto">Active</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span>Pending Quotes</span>
            <div class="icon-box red"><i class="fas fa-file-invoice-dollar"></i></div>
        </div>
        <div class="admin-card-value text-danger">{{ $pendingQuotesCount }} Pending</div>
        <div class="admin-card-meta">
            Awaiting price review
            <span class="badge-red ms-auto">Review <i class="fas fa-arrow-right"></i></span>
        </div>
    </div>
</div>

<!-- Charts & Dispatch Distribution -->
<div class="row mb-4">
    <div class="col-lg-8 mb-4 mb-lg-0">
        <div class="admin-card">
            <div class="admin-card-title mb-4">
                <i class="fas fa-chart-area text-primary me-2"></i> Shipment Performance Trends
            </div>
            <p class="text-secondary" style="font-size: 0.875rem;">Monthly consignment volume and delivery completion stats</p>
            <div class="chart-container">
                <canvas id="shipmentChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="d-flex justify-content-between mb-4">
                <div>
                    <div class="admin-card-value text-dark">{{ $totalShipments }}</div>
                    <div class="text-secondary" style="font-size: 0.875rem;">Total Registered Shipments</div>
                </div>
                <div class="text-end">
                    <div class="admin-card-value text-primary">{{ $inTransitCount }}</div>
                    <div class="text-secondary" style="font-size: 0.875rem;">In Transit</div>
                </div>
            </div>
            
            <div class="progress-container">
                <div class="progress-header">
                    <span class="text-dark fw-semibold"><i class="fas fa-circle text-primary me-1" style="font-size: 8px;"></i> In Transit</span>
                    <span>{{ $inTransitCount }} <span class="badge-green" style="background: rgba(37, 99, 235, 0.1); color: #2563eb;">{{ $totalShipments > 0 ? round(($inTransitCount / $totalShipments) * 100) : 0 }}%</span></span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill blue" style="width: {{ $totalShipments > 0 ? round(($inTransitCount / $totalShipments) * 100) : 0 }}%;"></div>
                </div>
            </div>
            
            <div class="progress-container">
                <div class="progress-header">
                    <span class="text-dark fw-semibold"><i class="fas fa-circle text-success me-1" style="font-size: 8px;"></i> Delivered</span>
                    <span>{{ $deliveredCount }} <span class="badge-green">{{ $totalShipments > 0 ? round(($deliveredCount / $totalShipments) * 100) : 0 }}%</span></span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill green" style="width: {{ $totalShipments > 0 ? round(($deliveredCount / $totalShipments) * 100) : 0 }}%;"></div>
                </div>
            </div>
            
            <div class="progress-container">
                <div class="progress-header">
                    <span class="text-dark fw-semibold"><i class="fas fa-circle text-danger me-1" style="font-size: 8px;"></i> Delayed</span>
                    <span>{{ $delayedCount }} <span class="badge-red">{{ $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100) : 0 }}%</span></span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill red" style="width: {{ $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100) : 0 }}%;"></div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress-header">
                    <span class="text-dark fw-semibold"><i class="fas fa-circle text-warning me-1" style="font-size: 8px;"></i> Pending</span>
                    <span>{{ $pendingCount }} <span class="badge-red" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">{{ $totalShipments > 0 ? round(($pendingCount / $totalShipments) * 100) : 0 }}%</span></span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill yellow" style="width: {{ $totalShipments > 0 ? round(($pendingCount / $totalShipments) * 100) : 0 }}%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dynamic Activity & Active Deliveries -->
<div class="row mb-4">
    <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="admin-card">
            <div class="admin-card-title mb-4">
                <i class="fas fa-history text-primary me-2"></i> Recent Operational Activity
            </div>
            <ul class="activity-list">
                @forelse($recentActivity as $act)
                <li class="activity-item">
                    <div class="activity-icon {{ $act['class'] }}"><i class="fas fa-{{ $act['icon'] }}"></i></div>
                    <div class="activity-content">
                        <h4 class="text-dark fw-bold">{{ $act['title'] }}</h4>
                        <p class="text-secondary">{{ $act['desc'] }}</p>
                    </div>
                    <div class="activity-time">{{ $act['time'] }}</div>
                </li>
                @empty
                <li class="activity-item text-secondary py-3">No recent operational logs.</li>
                @endforelse
            </ul>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-title mb-4">
                <i class="fas fa-shipping-fast text-primary me-2"></i> Active Consignments & Dispatches
            </div>
            <ul class="activity-list">
                @forelse($activeDeliveries as $del)
                <li class="activity-item">
                    <div class="activity-content">
                        <h4 class="text-dark fw-bold"><i class="fas fa-map-marker-alt text-primary me-1"></i> {{ $del->origin }} &rarr; {{ $del->destination }}</h4>
                        <p class="text-secondary">ID: <strong class="text-dark">{{ $del->id }}</strong> | Client: {{ $del->client }}</p>
                    </div>
                    <div class="activity-time">
                        <span class="status-capsule" style="font-size: 0.75rem; border-radius: 12px; padding: 2px 10px; font-weight: 600; background: {{ $del->status === 'Delivered' ? '#ecfdf5' : ($del->status === 'Delayed' ? '#fef2f2' : '#eff6ff') }}; color: {{ $del->status === 'Delivered' ? '#10b981' : ($del->status === 'Delayed' ? '#ef4444' : '#2563eb') }}; border: 1px solid #cbd5e1;">
                            {{ $del->status }}
                        </span>
                    </div>
                </li>
                @empty
                <li class="activity-item text-secondary py-3">No active consignments found.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<h3 class="page-title mb-3" style="font-size: 1.25rem;">Quick Administrative Actions</h3>
<div class="grid-4">
    <a href="{{ route('admin.shipments.create') }}" class="text-decoration-none">
        <div class="quick-action-box">
            <div class="icon-box blue mx-auto mb-3" style="width: 44px; height: 44px; font-size: 1.1rem;"><i class="fas fa-plus"></i></div>
            <h4 class="text-dark fw-bold" style="font-size: 0.95rem;">Create Shipment</h4>
            <p class="text-secondary small m-0">Add a new consignment</p>
        </div>
    </a>
    
    <a href="{{ route('admin.shipments.track') }}" class="text-decoration-none">
        <div class="quick-action-box">
            <div class="icon-box green mx-auto mb-3" style="width: 44px; height: 44px; font-size: 1.1rem;"><i class="fas fa-search-location"></i></div>
            <h4 class="text-dark fw-bold" style="font-size: 0.95rem;">Track Package</h4>
            <p class="text-secondary small m-0">Update status timeline</p>
        </div>
    </a>
    
    <a href="{{ route('admin.quotes.index') }}" class="text-decoration-none">
        <div class="quick-action-box">
            <div class="icon-box purple mx-auto mb-3" style="width: 44px; height: 44px; font-size: 1.1rem;"><i class="fas fa-file-invoice-dollar"></i></div>
            <h4 class="text-dark fw-bold" style="font-size: 0.95rem;">Review Quotes</h4>
            <p class="text-secondary small m-0">Assign pricing to requests</p>
        </div>
    </a>
    
    <a href="{{ route('admin.clients.list') }}" class="text-decoration-none">
        <div class="quick-action-box">
            <div class="icon-box yellow mx-auto mb-3" style="width: 44px; height: 44px; font-size: 1.1rem;"><i class="fas fa-users"></i></div>
            <h4 class="text-dark fw-bold" style="font-size: 0.95rem;">Clients Directory</h4>
            <p class="text-secondary small m-0">Manage corporate clients</p>
        </div>
    </a>
</div>
@endsection

@section('scripts')
<script>
    // Initialize Chart.js for Shipment Trends
    const ctx = document.getElementById('shipmentChart').getContext('2d');
    
    const gradientTotal = ctx.createLinearGradient(0, 0, 0, 400);
    gradientTotal.addColorStop(0, 'rgba(16, 185, 129, 0.4)');   
    gradientTotal.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

    const gradientDelivered = ctx.createLinearGradient(0, 0, 0, 400);
    gradientDelivered.addColorStop(0, 'rgba(37, 99, 235, 0.4)');   
    gradientDelivered.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! $chartLabels !!},
            datasets: [
                {
                    label: 'Total Shipments',
                    data: {!! $chartTotalData !!},
                    borderColor: '#10b981',
                    backgroundColor: gradientTotal,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3
                },
                {
                    label: 'Delivered',
                    data: {!! $chartDeliveredData !!},
                    borderColor: '#2563eb',
                    backgroundColor: gradientDelivered,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                x: {
                    grid: {
                        color: '#e2e8f0',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#64748b'
                    }
                },
                y: {
                    grid: {
                        color: '#e2e8f0',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#64748b'
                    },
                    min: 0
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            }
        }
    });
</script>
@endsection
