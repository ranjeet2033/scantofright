@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Inventory Levels</h1>
        <div class="page-subtitle mt-1">Monitor and manage inventory across all warehouse locations</div>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Items</p>
                <div class="stat-icon-wrapper text-secondary">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <h2 class="stat-value">24,892</h2>
            <p class="stat-subtext"><span class="trend-up"><i class="fas fa-arrow-up"></i> +5.2%</span> from last month</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Low Stock Items</p>
                <div class="stat-icon-wrapper" style="color: #eab308; background: rgba(234, 179, 8, 0.1); border-color: rgba(234, 179, 8, 0.2);">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <h2 class="stat-value">347</h2>
            <p class="stat-subtext"><span class="trend-down"><i class="fas fa-arrow-up"></i> +12.8%</span> from last month</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Inventory Value</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-shopping-basket"></i>
                </div>
            </div>
            <h2 class="stat-value">$4.28M</h2>
            <p class="stat-subtext"><span class="trend-up"><i class="fas fa-arrow-up"></i> +3.7%</span> from last month</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Pending Restocks</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-sync-alt"></i>
                </div>
            </div>
            <h2 class="stat-value">128</h2>
            <p class="stat-subtext"><span class="trend-up" style="color: #10b981;"><i class="fas fa-arrow-down"></i> -8.4%</span> from last month</p>
        </div>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">All Inventory</div>
        <div class="tab-item">Low Stock</div>
        <div class="tab-item">Expiring</div>
        <div class="tab-item">Analytics</div>
    </div>
    <div class="d-flex gap-2">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Inventory</button>
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search inventory...">
    </div>
    <select class="filter-select">
        <option>Warehouse</option>
    </select>
    <select class="filter-select">
        <option>Category</option>
    </select>
    <select class="filter-select">
        <option>Stock Status</option>
    </select>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-boxes-stacked text-primary"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Warehouse Inventory Registry</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Showing 1-10 of 24,892 items across all distribution hubs</p>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1">Stock Monitored</span>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem; width: 120px;">SKU Code</th>
                    <th style="min-width: 170px;">Item Name</th>
                    <th style="width: 130px;">Category</th>
                    <th style="min-width: 140px;">Warehouse Hub</th>
                    <th style="width: 110px;">Quantity</th>
                    <th style="width: 130px;">Stock Level</th>
                    <th style="width: 110px;">Unit Price</th>
                    <th style="width: 120px;">Total Value</th>
                    <th style="width: 120px;">Last Updated</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inventory as $item)
                <tr>
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace">{{ $item['sku'] }}</span>
                    </td>
                    <td class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $item['name'] }}</td>
                    <td>
                        <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.75rem;">{{ $item['category'] }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1.5">
                            <i class="fas fa-warehouse text-secondary" style="font-size: 0.85rem;"></i>
                            <span class="text-dark fw-semibold" style="font-size: 0.82rem;">{{ $item['warehouse'] }}</span>
                        </div>
                    </td>
                    <td class="text-dark fw-bold font-monospace">{{ number_format($item['qty']) }}</td>
                    <td>
                        @if($item['level'] == 'In Stock')
                            <span class="status-capsule status-accepted"><i class="fas fa-check-circle"></i> In Stock</span>
                        @elseif($item['level'] == 'Low Stock')
                            <span class="status-capsule status-delayed"><i class="fas fa-exclamation-triangle"></i> Low Stock</span>
                        @elseif($item['level'] == 'Out of Stock')
                            <span class="status-capsule status-rejected"><i class="fas fa-ban"></i> Out of Stock</span>
                        @else
                            <span class="status-capsule status-transit"><i class="fas fa-layer-group"></i> Overstock</span>
                        @endif
                    </td>
                    <td class="text-dark font-monospace">{{ $item['price'] }}</td>
                    <td class="text-dark fw-bold font-monospace">{{ $item['value'] }}</td>
                    <td class="text-secondary small font-monospace">{{ $item['updated'] }}</td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-light border px-2 py-1 text-secondary" style="border-radius: 6px;">
                            <i class="fas fa-ellipsis-vertical"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="table-footer">
        <span class="text-secondary small">Showing 10 of 24,892 items</span>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;">Previous</button>
            <button class="btn btn-sm btn-primary px-3" style="border-radius: 6px;">Next</button>
        </div>
    </div>
</div>
@endsection

