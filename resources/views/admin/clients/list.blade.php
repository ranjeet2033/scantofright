@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Clients List & Account Directory</h1>
        <div class="page-subtitle mt-1">Manage registered corporate client accounts, toggle access status, and view customer profiles.</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-outline" id="exportCsvBtnTop" onclick="document.getElementById('exportCsvBtn')?.click();"><i class="fas fa-download text-success"></i> Export CSV</button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 mb-4 text-white" style="background: #10b981;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4" style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 10px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Corporate Clients</p>
                <div class="stat-icon-wrapper text-primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalClients }}</h2>
            <p class="stat-subtext">Registered customer accounts</p>
        </div>
    </div>
    
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Active Transacting Accounts</p>
                <div class="stat-icon-wrapper text-success">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $activeClients }}</h2>
            <p class="stat-subtext">Active freight shippers</p>
        </div>
    </div>
    
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Revenue Exposure</p>
                <div class="stat-icon-wrapper text-success">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalRevenue }}</h2>
            <p class="stat-subtext">Total client freight spend</p>
        </div>
    </div>
    
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Avg Satisfaction Index</p>
                <div class="stat-icon-wrapper text-warning">
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $avgSatisfaction }} / 5.0</h2>
            <p class="stat-subtext">Customer feedback rating</p>
        </div>
    </div>
</div>

<!-- Integrated Table Card -->
<div class="table-card mb-4" id="clientListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-address-book"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Corporate Client Directory</h3>
                <span class="badge bg-light text-secondary border ms-2" id="clientCountBadge" style="font-size: 0.75rem;">Total: {{ count($clients) }} Accounts</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Manage registered corporate client accounts, toggle access status, and view customer profiles</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Account Type Tabs Bar -->
    <div class="px-4 py-2.5 bg-white border-bottom d-flex align-items-center gap-2 flex-wrap" style="border-color: #f1f5f9 !important;">
        <span class="text-secondary small fw-semibold me-2" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em;">Client Tier:</span>
        <div class="tabs-container d-flex flex-wrap gap-1.5 m-0">
            <div class="tab-item active" data-tab-type="">All Clients ({{ count($clients) }})</div>
            <div class="tab-item" data-tab-type="enterprise">Enterprise</div>
            <div class="tab-item" data-tab-type="smb">SMB</div>
            <div class="tab-item" data-tab-type="premium">Premium Tiers</div>
        </div>
    </div>

    <!-- Integrated Action Toolbar (100% Full-Width) -->
    <div class="p-3 bg-light border-bottom" style="border-color: #e2e8f0 !important;">
        <div class="row g-2 align-items-center">
            <!-- Search Input -->
            <div class="col-12 col-md-6 col-lg-6">
                <div class="search-input-wrapper position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" id="clientSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search by client name, company name, email address, phone, or client ID..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterStatus" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <!-- Filter Type -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterType" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Types</option>
                    <option value="enterprise">Enterprise</option>
                    <option value="smb">SMB</option>
                </select>
            </div>

            <!-- Filter Tier -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterTier" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Tiers</option>
                    <option value="premium">Premium</option>
                    <option value="standard">Standard</option>
                    <option value="basic">Basic</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="clientsTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem; min-width: 220px;">Client Name & Company</th>
                    <th style="min-width: 170px;">Phone & Country</th>
                    <th style="width: 120px;">Account Type</th>
                    <th style="width: 110px;">Status</th>
                    <th style="width: 110px;">Tier</th>
                    <th style="width: 140px;">Orders & Dispatches</th>
                    <th style="width: 130px;">Total Spend ($)</th>
                    <th style="width: 110px;">Satisfaction</th>
                    <th style="width: 110px;">Last Active</th>
                    <th style="width: 130px;" class="text-end pe-4">Account Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $c)
                <tr class="client-row"
                    data-search="{{ strtolower($c['name'] . ' ' . $c['email'] . ' ' . $c['company'] . ' ' . $c['phone'] . ' ' . $c['country'] . ' ' . $c['id'] . ' ' . $c['type'] . ' ' . $c['tier'] . ' ' . $c['status']) }}"
                    data-tab-type="{{ strtolower($c['type'] . ' ' . $c['tier']) }}"
                    data-name="{{ strtolower($c['name']) }}"
                    data-email="{{ strtolower($c['email']) }}"
                    data-company="{{ strtolower($c['company']) }}"
                    data-id="{{ strtolower($c['id']) }}"
                    data-status="{{ strtolower($c['status']) }}"
                    data-type="{{ strtolower($c['type']) }}"
                    data-tier="{{ strtolower($c['tier']) }}">
                    <td style="padding-left: 1.5rem;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $parts = explode(' ', $c['name']);
                                    echo strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.88rem; max-width: 200px;">{{ $c['name'] }}</div>
                                <div class="text-secondary text-truncate" style="font-size: 0.75rem; max-width: 200px;">
                                    <i class="far fa-building text-muted me-1"></i>{{ $c['company'] }}
                                </div>
                                <div class="text-secondary text-truncate" style="font-size: 0.72rem; max-width: 200px;">
                                    <i class="far fa-envelope text-muted me-1"></i>{{ $c['email'] }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-dark fw-semibold font-monospace" style="font-size: 0.82rem;">
                            <i class="fas fa-phone text-primary me-1" style="font-size: 0.72rem;"></i>{{ $c['phone'] }}
                        </div>
                        <div class="text-secondary mt-0.5" style="font-size: 0.76rem;">
                            <i class="fas fa-globe text-muted me-1" style="font-size: 0.72rem;"></i>{{ $c['country'] }}@if(!empty($c['city'])), {{ $c['city'] }}@endif
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border px-2 py-1 font-monospace" style="font-size: 0.75rem;">{{ $c['type'] }}</span></td>
                    <td>
                        @if($c['status'] == 'Active')
                            <span class="status-capsule status-accepted"><i class="far fa-check-circle me-1"></i> Active</span>
                        @else
                            <span class="status-capsule status-rejected"><i class="far fa-times-circle me-1"></i> Inactive</span>
                        @endif
                    </td>
                    <td>
                        @php $tr = strtolower($c['tier']); @endphp
                        @if($tr == 'premium' || $tr == 'gold' || $tr == 'platinum')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1" style="font-size: 0.72rem; text-transform: uppercase;"><i class="fas fa-crown text-warning me-1"></i>{{ $c['tier'] }}</span>
                        @elseif($tr == 'standard' || $tr == 'silver')
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.72rem; text-transform: uppercase;"><i class="fas fa-star text-primary me-1"></i>{{ $c['tier'] }}</span>
                        @else
                            <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.72rem; text-transform: uppercase;">{{ $c['tier'] }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="text-dark fw-bold"><i class="fas fa-box text-secondary me-1"></i>{{ $c['orders'] }} Orders</div>
                        <div class="text-secondary small" style="font-size: 0.72rem;">{{ $c['avg_value'] }} avg</div>
                    </td>
                    <td>
                        <div class="text-dark fw-bold font-monospace">{{ $c['revenue'] }}</div>
                    </td>
                    <td>
                        <span class="badge bg-amber-50 text-amber-800 border px-2 py-1 font-monospace" style="background: #fffbeb; color: #b45309; border-color: #fde68a;">
                            <i class="fas fa-star text-warning me-1"></i>{{ $c['rating'] }}
                        </span>
                    </td>
                    <td class="text-secondary small font-monospace">{{ $c['last_order'] }}</td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-1.5 flex-wrap justify-content-end">
                            <form action="{{ route('admin.clients.toggle-status', ['id' => $c['raw_id']]) }}" method="POST" class="d-inline">
                                @csrf
                                @if($c['status'] == 'Active')
                                    <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" style="font-size: 0.75rem; border-radius: 6px;" onclick="return confirm('Deactivate {{ $c['name'] }}? They will not be able to log into the Customer Portal until reactivated.')">
                                        <i class="fas fa-user-slash"></i> Deactivate
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1" style="font-size: 0.75rem; border-radius: 6px;">
                                        <i class="fas fa-user-check"></i> Activate
                                    </button>
                                @endif
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1" style="font-size: 0.75rem; border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#resetClientPasswordModal-{{ $c['raw_id'] }}" title="Reset Customer Password">
                                <i class="fas fa-key"></i> Reset PW
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5 text-secondary">
                        <i class="fas fa-users mb-3 text-muted" style="font-size: 2.5rem; opacity: 0.3;"></i>
                        <div class="fw-bold text-dark">No registered customer accounts found</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingClientsText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($clients)) }}</strong> of <strong class="text-dark showing-total">{{ count($clients) }}</strong> clients
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="clientsPagination"></div>
    </div>
</div>

<!-- Reset Customer Password Modals -->
@foreach($clients as $c)
<div class="modal fade" id="resetClientPasswordModal-{{ $c['raw_id'] }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom px-4 py-3" style="background: #f8fafc;">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-0"><i class="fas fa-key text-primary me-2"></i>Reset Customer Password</h5>
                    <div class="text-muted small">{{ $c['name'] }} ({{ $c['email'] }})</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.clients.reset-password', ['id' => $c['raw_id']]) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">New Password (min 8 characters) *</label>
                        <div class="position-relative">
                            <input type="password" id="client-pw-{{ $c['raw_id'] }}" name="password" class="form-control pe-5" minlength="8" required>
                            <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-1 text-secondary border-0 bg-transparent client-pw-toggle" data-target="client-pw-{{ $c['raw_id'] }}" aria-label="Show password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-dark small">Confirm New Password *</label>
                        <div class="position-relative">
                            <input type="password" id="client-pw-confirm-{{ $c['raw_id'] }}" name="password_confirmation" class="form-control pe-5" minlength="8" required>
                            <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-1 text-secondary border-0 bg-transparent client-pw-toggle" data-target="client-pw-confirm-{{ $c['raw_id'] }}" aria-label="Show password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-2.5">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#clientsTable',
            search: '#clientSearch',
            filters: [
                { selector: '#filterStatus', attr: 'data-status' },
                { selector: '#filterType', attr: 'data-type' },
                { selector: '#filterTier', attr: 'data-tier' }
            ],
            tabs: {
                selector: '.tab-item',
                attr: 'data-tab-type',
                activeClass: 'active'
            },
            pageSize: 10,
            itemLabel: 'clients',
            paginationContainer: '#clientsPagination',
            showingText: '#showingClientsText'
        });

        const exportCsvBtn = document.getElementById("exportCsvBtn");
        if (exportCsvBtn) {
            exportCsvBtn.addEventListener("click", function () {
                let csv = [];
                const rows = document.querySelectorAll("#clientsTable tr");
                
                for (let i = 0; i < rows.length; i++) {
                    if (rows[i].style.display === "none") continue;
                    
                    let row = [], cols = rows[i].querySelectorAll("td, th");
                    
                    for (let j = 0; j < cols.length - 1; j++) {
                        let cleanText = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                        row.push('"' + cleanText + '"');
                    }
                    
                    csv.push(row.join(","));
                }

                const csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
                const downloadLink = document.createElement("a");
                downloadLink.download = `clients-export-${new Date().toISOString().slice(0,10)}.csv`;
                downloadLink.href = window.URL.createObjectURL(csvFile);
                downloadLink.style.display = "none";
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            });
        }
        document.querySelectorAll('.client-pw-toggle').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.getAttribute('data-target'));
                if (!input) return;
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye', !isHidden);
                    icon.classList.toggle('fa-eye-slash', isHidden);
                }
            });
        });
    });
</script>
@endsection
