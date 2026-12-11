@extends('layouts.admin')

@section('content')
<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Delayed Shipments</h1>
        <div class="page-subtitle mt-1">Monitor and manage shipments experiencing delays</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-outline" onclick="location.reload();"><i class="fas fa-sync-alt text-secondary"></i> Refresh</button>
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Total Delayed</h3>
                <div class="stat-icon-wrapper stat-icon-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <div>
                <h2 class="stat-value">{{ $totalDelayed }}</h2>
                <p class="stat-subtext"><span class="trend-up">+12%</span> from last week</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Critical Delays</h3>
                <div class="stat-icon-wrapper stat-icon-danger">
                    <i class="far fa-times-circle"></i>
                </div>
            </div>
            <div>
                <h2 class="stat-value">{{ $criticalDelays }}</h2>
                <p class="stat-subtext">Require immediate attention</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Avg Delay Time</h3>
                <div class="stat-icon-wrapper stat-icon-info">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <div>
                <h2 class="stat-value">{{ $avgDelayTime }}h</h2>
                <p class="stat-subtext"><span class="trend-down">-8%</span> from last week</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Financial Impact</h3>
                <div class="stat-icon-wrapper stat-icon-success">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <div>
                <h2 class="stat-value">{{ $financialImpact }}</h2>
                <p class="stat-subtext">Total shipment value affected</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <h3 class="filter-title">Filter Delayed Shipments</h3>
    <div class="filter-controls">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search by tracking number or customer...">
        </div>
        <select class="filter-select">
            <option>All Severities</option>
            <option>Critical</option>
            <option>High</option>
            <option>Medium</option>
            <option>Low</option>
        </select>
        <select class="filter-select">
            <option>All Carriers</option>
            <option>FedEx</option>
            <option>UPS</option>
            <option>DHL</option>
        </select>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-triangle-exclamation text-danger"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Delayed Shipments Watchlist</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Showing {{ $totalDelayed }} shipments currently delayed across freight networks</p>
            </div>
        </div>
        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1">High Priority Watch</span>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem; width: 130px;">Tracking #</th>
                    <th style="min-width: 170px;">Customer</th>
                    <th style="min-width: 170px;">Route Details</th>
                    <th style="width: 120px;">Carrier</th>
                    <th style="width: 130px;">Delay Duration</th>
                    <th style="width: 110px;">Severity</th>
                    <th style="min-width: 150px;">Cause</th>
                    <th style="width: 130px;">Current Status</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shipments as $shipment)
                <tr>
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace">
                            <i class="fas fa-barcode text-muted me-1"></i>{{ $shipment['id'] }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $parts = explode(' ', $shipment['client']);
                                    echo strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 150px;">{{ $shipment['client'] }}</div>
                                <div class="text-secondary text-truncate" style="font-size: 0.72rem; max-width: 150px;"><i class="far fa-envelope text-muted me-1"></i>{{ $shipment['email'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1" style="max-width: 180px;">
                            <div class="d-flex align-items-center gap-1.5 text-truncate" title="{{ $shipment['origin'] }}">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-1.5 py-0.5 rounded" style="font-size: 0.65rem; font-weight: 700;">FROM</span>
                                <span class="text-dark fw-semibold text-truncate" style="font-size: 0.8rem;">{{ $shipment['origin'] }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1.5 text-truncate" title="{{ $shipment['destination'] }}">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1.5 py-0.5 rounded" style="font-size: 0.65rem; font-weight: 700;">TO</span>
                                <span class="text-secondary text-truncate" style="font-size: 0.8rem;">{{ $shipment['destination'] }}</span>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;"><i class="fas fa-truck-fast text-secondary me-1"></i>{{ $shipment['carrier'] }}</span></td>
                    <td>
                        <div class="fw-bold text-danger font-monospace" style="font-size: 0.85rem;"><i class="fas fa-clock me-1"></i>{{ $shipment['delay_hours'] }}</div>
                        <div class="text-secondary small font-monospace" style="font-size: 0.7rem;">Due: {{ $shipment['due_date'] }}</div>
                    </td>
                    <td>
                        @php $sev = strtolower($shipment['severity']); @endphp
                        @if($sev == 'critical')
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="fas fa-circle-exclamation me-1"></i>Critical</span>
                        @elseif($sev == 'high')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">High</span>
                        @elseif($sev == 'medium')
                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Medium</span>
                        @else
                            <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Low</span>
                        @endif
                    </td>
                    <td class="text-dark" style="font-size: 0.82rem;">{{ $shipment['cause'] }}</td>
                    <td>
                        @if($shipment['status'] == 'In Transit')
                            <span class="status-capsule status-transit"><i class="fas fa-truck-fast"></i> In Transit</span>
                        @elseif($shipment['status'] == 'Delayed')
                            <span class="status-capsule status-delayed"><i class="fas fa-exclamation-triangle"></i> Delayed</span>
                        @elseif($shipment['status'] == 'Out for Delivery')
                            <span class="status-capsule status-accepted"><i class="fas fa-box-open"></i> OFD</span>
                        @else
                            <span class="status-capsule status-rejected"><i class="far fa-times-circle"></i> {{ $shipment['status'] }}</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 6px; font-size: 0.78rem;">
                                Options
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="background: #ffffff; border-color: #e2e8f0;">
                                <li><a class="dropdown-item" href="{{ route('admin.shipments.track', ['tracking_num' => $shipment['id']]) }}"><i class="fas fa-location-arrow me-2 text-primary"></i> Track Shipment</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.shipments.edit', ['id' => $shipment['id']]) }}"><i class="fas fa-edit me-2 text-secondary"></i> Edit Details</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

