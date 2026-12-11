@extends('layouts.admin')

@section('content')
<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Vehicle List</h1>
        <div class="page-subtitle mt-1">Manage and monitor your entire fleet with comprehensive vehicle information</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-outline"><i class="fas fa-sync-alt text-secondary"></i> Refresh</button>
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Vehicles</p>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-truck text-secondary"></i>
                </div>
            </div>
            <h2 class="stat-value mb-3">7</h2>
            <div class="mt-auto">
                <div class="breakdown-row">
                    <div class="breakdown-label"><i class="far fa-check-circle text-success"></i> Active</div>
                    <span class="text-dark fw-bold">4</span>
                </div>
                <div class="breakdown-row">
                    <div class="breakdown-label"><i class="fas fa-wrench text-warning"></i> Maintenance</div>
                    <span class="text-dark fw-bold">1</span>
                </div>
                <div class="breakdown-row">
                    <div class="breakdown-label"><i class="far fa-clock text-primary"></i> Available</div>
                    <span class="text-dark fw-bold">1</span>
                </div>
                <div class="breakdown-row">
                    <div class="breakdown-label"><i class="fas fa-ban text-danger"></i> Out of Service</div>
                    <span class="text-dark fw-bold">1</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Fleet Utilization</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
            <h2 class="stat-value mb-3">41%</h2>
            <div class="progress mb-2" style="height: 6px; background: rgba(255,255,255,0.1);">
                <div class="progress-bar bg-primary" role="progressbar" style="width: 41%"></div>
            </div>
            <p class="stat-subtext">Average capacity utilization across all active vehicles</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Active Alerts</p>
                <div class="stat-icon-wrapper" style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2);">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <h2 class="stat-value mb-3">6</h2>
            <p class="stat-subtext">Maintenance due, low fuel, and other vehicle alerts requiring attention</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Maintenance Due</p>
                <div class="stat-icon-wrapper" style="color: #eab308; background: rgba(234, 179, 8, 0.1); border-color: rgba(234, 179, 8, 0.2);">
                    <i class="far fa-calendar-alt"></i>
                </div>
            </div>
            <h2 class="stat-value mb-3">2</h2>
            <p class="stat-subtext">Vehicles requiring scheduled maintenance within the next 30 days</p>
        </div>
    </div>
</div>

<!-- Integrated Table Card -->
<div class="table-card mb-4" id="fleetListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Fleet Vehicles Directory</h3>
                <span class="badge bg-light text-secondary border ms-2" id="fleetCountBadge" style="font-size: 0.75rem;">Total: {{ count($vehicles) }} Vehicles</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Real-time status, driver assignment, fuel, and telemetry across operational fleet</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportFleetCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Integrated Action Toolbar (100% Full-Width) -->
    <div class="p-3 bg-light border-bottom" style="border-color: #e2e8f0 !important;">
        <div class="row g-2 align-items-center">
            <!-- Search Input -->
            <div class="col-12 col-md-6 col-lg-6">
                <div class="search-input-wrapper position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" id="vehicleSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search by vehicle ID, model, driver, or location..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Type -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterType" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Types</option>
                    <option value="semi-truck">Semi-Truck</option>
                    <option value="box truck">Box Truck</option>
                    <option value="cargo van">Cargo Van</option>
                    <option value="refrigerated">Refrigerated</option>
                </select>
            </div>

            <!-- Filter Status -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterStatus" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="idle">Idle</option>
                </select>
            </div>

            <!-- Filter Fuel / Utilization -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterFuel" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Fuel Levels</option>
                    <option value="low">Low Fuel (&lt; 30%)</option>
                    <option value="normal">Normal (&gt; 30%)</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="fleetTable">
            <thead>
                <tr>
                    <th style="width: 40px; padding-left: 1.25rem;"><input type="checkbox" class="form-check-input" id="selectAllVehicles"></th>
                    <th style="width: 110px;">Vehicle ID</th>
                    <th style="min-width: 160px;">Type / Model</th>
                    <th style="width: 125px;">Status</th>
                    <th style="min-width: 140px;">Assigned Driver</th>
                    <th style="min-width: 140px;">Current Location</th>
                    <th style="width: 110px;">Mileage</th>
                    <th style="width: 120px;">Fuel Level</th>
                    <th style="width: 120px;">Utilization</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehicles as $vehicle)
                <tr class="vehicle-row"
                    data-search="{{ strtolower($vehicle['id'] . ' ' . $vehicle['model'] . ' ' . $vehicle['type'] . ' ' . $vehicle['driver'] . ' ' . $vehicle['location']) }}"
                    data-type="{{ strtolower($vehicle['type']) }}"
                    data-status="{{ strtolower($vehicle['status']) }}"
                    data-fuel="{{ $vehicle['fuel'] < 30 ? 'low' : 'normal' }}">
                    <td style="padding-left: 1.25rem;"><input type="checkbox" class="form-check-input vehicle-checkbox"></td>
                    <td><span class="badge-code font-monospace">{{ $vehicle['id'] }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar" style="background: #f1f5f9; color: #475569;">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div>
                                <div class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $vehicle['type'] }}</div>
                                <div class="text-secondary small" style="font-size: 0.72rem;">{{ $vehicle['model'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($vehicle['status'] == 'Active')
                            <span class="status-capsule status-accepted"><i class="far fa-check-circle"></i> Active</span>
                        @elseif($vehicle['status'] == 'Maintenance')
                            <span class="status-capsule status-delayed"><i class="fas fa-wrench"></i> Maintenance</span>
                        @elseif($vehicle['status'] == 'Available')
                            <span class="status-capsule status-transit"><i class="far fa-clock"></i> Available</span>
                        @else
                            <span class="status-capsule status-rejected"><i class="fas fa-ban"></i> Out of Service</span>
                        @endif
                    </td>
                    <td>
                        <span class="text-dark fw-semibold" style="font-size: 0.85rem;">
                            <i class="far fa-user text-muted me-1"></i>{{ $vehicle['driver'] }}
                        </span>
                    </td>
                    <td>
                        <span class="text-dark" style="font-size: 0.85rem;">
                            <i class="fas fa-location-dot text-danger me-1"></i>{{ $vehicle['location'] }}
                        </span>
                    </td>
                    <td class="text-secondary small font-monospace">{{ $vehicle['mileage'] }}</td>
                    <td>
                        <div class="inline-progress">
                            <div class="inline-progress-bar">
                                <div class="inline-progress-fill" style="width: {{ $vehicle['fuel'] }}%; background: {{ $vehicle['fuel'] < 30 ? '#ef4444' : ($vehicle['fuel'] < 50 ? '#f59e0b' : '#10b981') }};"></div>
                            </div>
                            <span class="text-dark fw-bold font-monospace" style="font-size: 0.72rem;">{{ $vehicle['fuel'] }}%</span>
                        </div>
                    </td>
                    <td>
                        <div class="inline-progress">
                            <div class="inline-progress-bar">
                                <div class="inline-progress-fill bg-primary" style="width: {{ $vehicle['util'] }}%;"></div>
                            </div>
                            <span class="text-dark fw-bold font-monospace" style="font-size: 0.72rem;">{{ $vehicle['util'] }}%</span>
                        </div>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            @if($vehicle['alerts'] > 0)
                                <span class="badge bg-danger rounded-pill px-2 py-0.5" style="font-size: 0.65rem;">{{ $vehicle['alerts'] }}</span>
                            @endif
                            <button class="btn btn-sm btn-light border px-2 py-1 text-secondary" style="border-radius: 6px;">
                                <i class="fas fa-ellipsis-vertical"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingFleetText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($vehicles)) }}</strong> of <strong class="text-dark showing-total">{{ count($vehicles) }}</strong> vehicles
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="fleetPagination"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#fleetTable',
            search: '#vehicleSearch',
            filters: [
                { selector: '#filterType', attr: 'data-type', contains: true },
                { selector: '#filterStatus', attr: 'data-status', contains: true },
                { selector: '#filterFuel', attr: 'data-fuel' }
            ],
            pageSize: 10,
            itemLabel: 'vehicles',
            paginationContainer: '#fleetPagination',
            showingText: '#showingFleetText'
        });

        // Select all checkboxes
        const selectAll = document.getElementById('selectAllVehicles');
        if (selectAll) {
            selectAll.addEventListener('change', function () {
                document.querySelectorAll('.vehicle-checkbox').forEach(cb => cb.checked = selectAll.checked);
            });
        }

        // CSV Export
        const exportBtn = document.getElementById('exportFleetCsvBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function () {
                let csv = 'Vehicle ID,Type,Model,Status,Driver,Location,Mileage,Fuel,Utilization\n';
                document.querySelectorAll('#fleetTable tbody tr.vehicle-row').forEach(tr => {
                    if (tr.style.display !== 'none') {
                        const cols = tr.querySelectorAll('td');
                        if (cols.length >= 9) {
                            const id = cols[1].innerText.trim();
                            const type = cols[2].querySelector('.fw-bold') ? cols[2].querySelector('.fw-bold').innerText.trim() : '';
                            const model = cols[2].querySelector('.small') ? cols[2].querySelector('.small').innerText.trim() : '';
                            const status = cols[3].innerText.trim();
                            const driver = cols[4].innerText.trim();
                            const loc = cols[5].innerText.trim();
                            const mileage = cols[6].innerText.trim();
                            const fuel = cols[7].innerText.trim();
                            const util = cols[8].innerText.trim();

                            csv += `"${id}","${type}","${model}","${status}","${driver}","${loc}","${mileage}","${fuel}","${util}"\n`;
                        }
                    }
                });
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = `fleet_export_${new Date().toISOString().slice(0,10)}.csv`;
                link.click();
            });
        }
    });
</script>
@endsection

