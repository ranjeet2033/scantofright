@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Client Feedback</h1>
        <div class="page-subtitle mt-1">Manage and respond to client feedback across all services</div>
    </div>
    <div class="mt-3 mt-md-0">
        <button class="btn-outline" id="exportCsvBtn"><i class="fas fa-download text-secondary"></i> Export CSV</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Overall Satisfaction</p>
                <div class="stat-icon-wrapper">
                    <i class="far fa-star text-secondary"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline gap-2">
                <h2 class="stat-value">{{ $avgRating }}</h2>
                <span class="text-secondary" style="font-size: 0.85rem;">/ 5.0</span>
                <span class="trend-badge"><i class="fas fa-star" style="color: #eab308; font-size: 0.75rem;"></i> +0.3</span>
            </div>
            <div class="mt-2">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= round($avgRating))
                        <i class="fas fa-star" style="color: #eab308;"></i>
                    @else
                        <i class="far fa-star" style="color: rgba(255,255,255,0.2);"></i>
                    @endif
                @endfor
            </div>
            <p class="stat-subtext">from {{ $totalFeedbacks }} reviews</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Sentiment Distribution</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="far fa-smile"></i>
                </div>
            </div>
            <div class="mt-auto">
                <div class="sentiment-row">
                    <div class="sentiment-label"><span style="width: 8px; height: 8px; border-radius: 50%; background: #10b981;"></span> Positive</div>
                    <span class="text-dark fw-bold">{{ $positivePct }}%</span>
                </div>
                <div class="sentiment-row">
                    <div class="sentiment-label"><span style="width: 8px; height: 8px; border-radius: 50%; background: #eab308;"></span> Neutral</div>
                    <span class="text-dark fw-bold">{{ $neutralPct }}%</span>
                </div>
                <div class="sentiment-row">
                    <div class="sentiment-label"><span style="width: 8px; height: 8px; border-radius: 50%; background: #ef4444;"></span> Negative</div>
                    <span class="text-dark fw-bold">{{ $negativePct }}%</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Response Metrics</p>
                <div class="stat-icon-wrapper" style="color: #f97316; background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-secondary" style="font-size: 0.8rem;">Response Rate</span>
                    <span class="text-dark fw-bold" style="font-size: 0.85rem;">100%</span>
                </div>
                <div class="progress" style="height: 6px; background: rgba(255,255,255,0.1);">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
            <p class="stat-subtext mt-auto">Avg. Response Time: <strong>1.5 hours</strong></p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Feedback Status</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
            <div class="mt-auto">
                <div class="status-row">
                    <div class="sentiment-label"><span class="status-dot" style="background: #3b82f6;"></span> New</div>
                    <span class="text-dark fw-bold">{{ $newCount }}</span>
                </div>
                <div class="status-row">
                    <div class="sentiment-label"><span class="status-dot" style="background: #f59e0b;"></span> In Progress</div>
                    <span class="text-dark fw-bold">{{ $inProgressCount }}</span>
                </div>
                <div class="status-row">
                    <div class="sentiment-label"><span class="status-dot" style="background: #10b981;"></span> Resolved</div>
                    <span class="text-dark fw-bold">{{ $resolvedCount }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<h3 class="feedback-section-title">Client Feedback</h3>
<p class="feedback-section-subtitle">Manage and respond to client feedback across all services.</p>

<!-- Filters -->
<div class="filter-card">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" id="feedbackSearch" placeholder="Search feedback message text, client name, or ticket ID...">
    </div>
    <div class="tabs-container ms-md-auto">
        <div class="tab-item active" data-tab-status="">All <span class="tab-badge">{{ $totalFeedbacks }}</span></div>
        <div class="tab-item" data-tab-status="new">New <span class="tab-badge">{{ $newCount }}</span></div>
        <div class="tab-item" data-tab-status="in progress">In Progress <span class="tab-badge">{{ $inProgressCount }}</span></div>
        <div class="tab-item" data-tab-status="resolved">Resolved <span class="tab-badge">{{ $resolvedCount }}</span></div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="far fa-star text-warning"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Customer Feedback & Reviews</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Review customer satisfaction ratings and service remarks</p>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1">Feedback Verified</span>
    </div>

    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="feedbackTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem; min-width: 180px;">Client</th>
                    <th style="min-width: 200px;">Feedback Comment</th>
                    <th style="width: 130px;">Category</th>
                    <th style="width: 120px;">Date</th>
                    <th style="width: 120px;">Status</th>
                    <th style="width: 100px;">Priority</th>
                    <th style="width: 120px;">Rating</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($feedbacks as $fb)
                <tr class="feedback-row"
                    data-client="{{ strtolower($fb['client']) }}"
                    data-text="{{ strtolower($fb['text']) }}"
                    data-status="{{ strtolower($fb['status']) }}"
                    data-priority="{{ strtolower($fb['priority']) }}"
                    data-rating="{{ $fb['rating'] }}">
                    <td style="padding-left: 1.5rem;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $parts = explode(' ', $fb['client']);
                                    echo strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 150px;">{{ $fb['client'] }}</div>
                                <div class="text-secondary text-truncate" style="font-size: 0.72rem; max-width: 150px;">{{ $fb['contact'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-start gap-2">
                            @if($fb['sentiment'] == 'positive')
                                <i class="far fa-thumbs-up text-success mt-1"></i>
                            @elseif($fb['sentiment'] == 'neutral')
                                <i class="far fa-comment-dots text-warning mt-1"></i>
                            @else
                                <i class="far fa-thumbs-down text-danger mt-1"></i>
                            @endif
                            <div style="min-width: 0;">
                                <div class="text-dark text-truncate" style="font-size: 0.82rem; max-width: 260px;" title="{{ $fb['text'] }}">{{ $fb['text'] }}</div>
                                <div class="text-secondary small font-monospace" style="font-size: 0.7rem;">REF: {{ $fb['id'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;">{{ $fb['category'] }}</span></td>
                    <td class="text-secondary small font-monospace">{{ $fb['date'] }}</td>
                    <td>
                        @php $fbst = strtolower($fb['status']); @endphp
                        @if($fbst == 'resolved')
                            <span class="status-capsule status-accepted"><i class="fas fa-check-circle"></i> Resolved</span>
                        @elseif($fbst == 'in progress' || $fbst == 'in-progress')
                            <span class="status-capsule status-transit"><i class="fas fa-spinner fa-spin"></i> In progress</span>
                        @else
                            <span class="status-capsule status-pending"><i class="far fa-bell"></i> New</span>
                        @endif
                    </td>
                    <td>
                        @php $fbp = strtolower($fb['priority']); @endphp
                        @if($fbp == 'high')
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">High</span>
                        @elseif($fbp == 'medium')
                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Med</span>
                        @else
                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Low</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-amber-50 text-amber-800 border px-2 py-1" style="background: #fffbeb; color: #b45309; border-color: #fde68a;">
                            <i class="fas fa-star text-warning me-1"></i>{{ $fb['rating'] }}.0
                        </span>
                    </td>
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
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const feedbackSearch = document.getElementById("feedbackSearch");
        const tabItems = document.querySelectorAll(".tab-item");
        const exportCsvBtn = document.getElementById("exportCsvBtn");

        let activeStatusTab = ""; // Status filter, e.g. "new", "in progress", "resolved"

        // Master function to execute filtering on feedback directory table
        function filterFeedback() {
            const query = feedbackSearch.value.toLowerCase().trim();
            const rows = document.querySelectorAll(".feedback-row");

            rows.forEach(row => {
                const client = row.getAttribute("data-client");
                const text = row.getAttribute("data-text");
                const status = row.getAttribute("data-status");

                const matchesSearch = !query || client.includes(query) || text.includes(query);
                
                let matchesStatus = true;
                if (activeStatusTab === "new") {
                    matchesStatus = (status === "new");
                } else if (activeStatusTab === "in progress") {
                    matchesStatus = (status === "in progress" || status === "in-progress");
                } else if (activeStatusTab === "resolved") {
                    matchesStatus = (status === "resolved");
                }

                if (matchesSearch && matchesStatus) {
                    row.style.setProperty("display", "", "important");
                } else {
                    row.style.setProperty("display", "none", "important");
                }
            });
        }

        // Search inputs change
        feedbackSearch.addEventListener("input", filterFeedback);

        // Tab selection events
        tabItems.forEach(tab => {
            tab.addEventListener("click", function () {
                tabItems.forEach(t => t.classList.remove("active"));
                tab.classList.add("active");
                activeStatusTab = tab.getAttribute("data-tab-status");
                filterFeedback();
            });
        });

        // CSV Export functionality
        exportCsvBtn.addEventListener("click", function () {
            let csv = [];
            const rows = document.querySelectorAll("#feedbackTable tr");
            
            for (let i = 0; i < rows.length; i++) {
                if (rows[i].style.display === "none") continue;
                
                let row = [], cols = rows[i].querySelectorAll("td, th");
                
                for (let j = 0; j < cols.length - 1; j++) {
                    let cleanText = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                    row.push('"' + cleanText + '"');
                }
                
                csv.push(row.join(","));
            }

            // Download trigger
            const csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
            const downloadLink = document.createElement("a");
            downloadLink.download = `feedback-export-${new Date().toISOString().slice(0,10)}.csv`;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        });
    });
</script>
@endsection

