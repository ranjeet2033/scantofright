@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Audit Logs</h1>
        <div class="page-subtitle mt-1">Track all system activities and user actions across modules</div>
    </div>
    <div class="mt-3 mt-md-0">
        <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5" style="border-radius: 8px; font-weight: 600; padding: 0.5rem 0.85rem;"><i class="fas fa-download text-secondary"></i> Export Logs <i class="fas fa-chevron-down ms-1" style="font-size: 0.65rem;"></i></button>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="filter-title"><i class="fas fa-filter text-primary me-2"></i>Filter System Activities</div>
    <div class="filter-row">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search logs by keyword, user or resource...">
        </div>
        <select class="filter-select">
            <option>All Categories</option>
        </select>
        <select class="filter-select">
            <option>All Severity</option>
        </select>
        <select class="filter-select">
            <option>All Status</option>
        </select>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active"><i class="fas fa-table me-1.5"></i> Table View</div>
        <div class="tab-item"><i class="fas fa-stream me-1.5"></i> Timeline View</div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4">
    <div class="table-header">
        <div>
            <h3 class="table-header-title">Audit Log Entries</h3>
            <p class="table-header-subtitle">Real-time immutable activity records</p>
        </div>
        <span class="badge bg-light text-dark border px-2.5 py-1.5" style="font-weight: 600; font-size: 0.75rem;">
            Total: {{ count($logs) }} Entries
        </span>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="min-width: 140px; padding-left: 1.5rem;">Timestamp</th>
                    <th style="min-width: 160px;">User</th>
                    <th style="min-width: 120px;">Action</th>
                    <th style="min-width: 140px;">Category</th>
                    <th style="min-width: 160px;">Resource</th>
                    <th style="min-width: 120px;">Status</th>
                    <th style="min-width: 100px;">Severity</th>
                    <th style="min-width: 70px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $l)
                <tr>
                    <td style="padding-left: 1.5rem;" class="fw-semibold text-secondary" style="font-size: 0.8rem;">
                        <i class="far fa-clock me-1 text-muted"></i>{{ $l['time'] }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar-initials">{{ $l['avatar'] }}</div>
                            <span class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $l['user'] }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="action-tag">{{ $l['action'] }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1.5 text-dark fw-medium" style="font-size: 0.825rem;">
                            <i class="{{ $l['category_icon'] }} text-secondary" style="font-size: 0.8rem; width: 16px;"></i>
                            <span>{{ $l['category'] }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $l['resource'] }}</div>
                        <div class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $l['resource_id'] }}</div>
                    </td>
                    <td>
                        @if($l['status'] == 'SUCCESS')
                            <span class="badge-status badge-status-delivered"><i class="fas fa-check-circle me-1"></i> SUCCESS</span>
                        @else
                            <span class="badge-status badge-status-cancelled"><i class="fas fa-times-circle me-1"></i> FAILED</span>
                        @endif
                    </td>
                    <td>
                        <span class="severity-pill severity-{{ strtolower($l['severity']) }}">{{ $l['severity'] }}</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-secondary p-1 px-2 border-0" title="View Entry Details">
                            <i class="far fa-eye text-primary"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

