@extends('layouts.customer')

@section('content')
<div class="page-header mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title m-0">Support & Help Desk</h1>
        <div class="page-subtitle mt-1">Submit inquiries, track ticket resolutions, and communicate directly with freight operations.</div>
    </div>
    <div>
        <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1.5" style="border-radius: 8px; font-weight: 600; padding: 0.5rem 1rem;">
            <i class="fas fa-plus"></i> Open New Ticket
        </button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Total Inquiries</span>
                <div class="icon-box blue">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalTickets }}</div>
            <div class="stat-subtext text-secondary">All logged requests</div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Open Tickets</span>
                <div class="icon-box red">
                    <i class="fas fa-folder-open"></i>
                </div>
            </div>
            <div class="stat-value text-danger">{{ $openTickets }}</div>
            <div class="stat-subtext text-secondary">Awaiting operator review</div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">In Progress</span>
                <div class="icon-box yellow">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
            </div>
            <div class="stat-value text-warning">{{ $inProgressTickets }}</div>
            <div class="stat-subtext text-secondary">Active operational dispatch</div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Resolved</span>
                <div class="icon-box green">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <div class="stat-value text-success">{{ $resolvedTickets }}</div>
            <div class="stat-subtext text-secondary">Successfully closed</div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background: #ffffff; border-color: #e2e8f0 !important;">
        <div class="d-flex align-items-center gap-2">
            <div class="icon-box blue" style="width: 32px; height: 32px; font-size: 0.85rem;">
                <i class="fas fa-headset"></i>
            </div>
            <h3 class="m-0 text-dark fw-bold" style="font-size: 0.95rem;">Support Tickets History</h3>
            <span class="badge bg-light text-secondary border ms-2" style="font-size: 0.75rem;">{{ count($tickets) }} Tickets</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="search-bar" style="width: 220px; padding: 0.35rem 0.75rem;">
                <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                <input type="text" placeholder="Filter tickets..." id="customerSupportSearch">
            </div>
            <select id="customerSupportStatusFilter" class="form-select form-select-sm" style="width: 130px; border-radius: 8px; font-size: 0.78rem;">
                <option value="">All Statuses</option>
                <option value="open">Open</option>
                <option value="investigating">Investigating</option>
                <option value="resolved">Resolved</option>
            </select>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="customerSupportTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.25rem; width: 110px;">Ticket ID</th>
                    <th style="min-width: 220px;">Subject & Issue</th>
                    <th style="width: 140px;">Category</th>
                    <th style="width: 110px;">Priority</th>
                    <th style="width: 130px;">Created Date</th>
                    <th style="width: 115px;">Status</th>
                    <th style="width: 80px;" class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $t)
                <tr data-status="{{ strtolower($t['status']) }}" data-priority="{{ strtolower($t['priority']) }}" data-search="{{ strtolower($t['id'] . ' ' . $t['title'] . ' ' . $t['category']) }}">
                    <td style="padding-left: 1.25rem;">
                        <span class="badge-code font-monospace">
                            <i class="fas fa-hashtag text-muted me-0.5"></i>{{ $t['id'] }}
                        </span>
                    </td>
                    <td>
                        <div class="fw-bold text-dark text-truncate" style="font-size: 0.85rem; max-width: 280px;" title="{{ $t['title'] }}">
                            {{ $t['title'] }}
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.75rem;">
                            {{ $t['category'] }}
                        </span>
                    </td>
                    <td>
                        @if($t['priority'] == 'High')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 700;">
                                <i class="fas fa-angles-up me-1"></i>High
                            </span>
                        @elseif($t['priority'] == 'Medium')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 700;">
                                <i class="fas fa-angle-up me-1"></i>Medium
                            </span>
                        @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 700;">
                                <i class="fas fa-angle-down me-1"></i>Low
                            </span>
                        @endif
                    </td>
                    <td class="text-secondary small font-monospace">{{ $t['date'] }}</td>
                    <td>
                        @if($t['status'] == 'Open')
                            <span class="status-capsule status-rejected"><i class="fas fa-folder-open"></i> Open</span>
                        @elseif($t['status'] == 'In Progress')
                            <span class="status-capsule status-pending"><i class="fas fa-spinner fa-spin"></i> In Progress</span>
                        @else
                            <span class="status-capsule status-accepted"><i class="fas fa-check-circle"></i> Resolved</span>
                        @endif
                    </td>
                    <td class="text-end pe-3">
                        <button class="btn btn-sm btn-outline-secondary px-2 py-1" style="border-radius: 6px; font-size: 0.75rem;" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-secondary">
                        <i class="fas fa-headset mb-3 text-muted" style="font-size: 2.2rem; opacity: 0.35;"></i>
                        <div class="fw-bold text-dark">No support tickets found</div>
                        <p class="text-muted small m-0 mt-1">If you have any questions or delivery concerns, open a ticket above.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingCustomerSupportText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($tickets)) }}</strong> of <strong class="text-dark showing-total">{{ count($tickets) }}</strong> tickets
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="customerSupportPagination"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#customerSupportTable',
            search: '#customerSupportSearch',
            filters: [
                { selector: '#customerSupportStatusFilter', attr: 'data-status', contains: true }
            ],
            pageSize: 10,
            itemLabel: 'tickets',
            paginationContainer: '#customerSupportPagination',
            showingText: '#showingCustomerSupportText'
        });
    });
</script>
@endsection
