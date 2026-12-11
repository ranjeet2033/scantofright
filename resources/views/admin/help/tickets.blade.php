@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Support Tickets</h1>
        <div class="page-subtitle mt-1">Manage and track customer support requests</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<div class="tickets-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="tickets-card-title">Support Tickets</h3>
            <p class="tickets-card-subtitle m-0">Track and manage customer support requests</p>
        </div>
        <button class="btn-white"><i class="fas fa-plus"></i> New Ticket</button>
    </div>
    
    <!-- Filters -->
    <div class="filter-card">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search tickets...">
        </div>
        <select class="filter-select">
            <option>All Status</option>
        </select>
        <select class="filter-select">
            <option>All Priority</option>
        </select>
        <select class="filter-select">
            <option>All...</option>
        </select>
    </div>
    
    <!-- Tabs -->
    <div class="tabs-actions-row">
        <div class="tabs-container">
            <div class="tab-item active">All (5)</div>
            <div class="tab-item">Open (2)</div>
            <div class="tab-item">In Progress (1)</div>
            <div class="tab-item">Resolved (1)</div>
            <div class="tab-item">Closed (1)</div>
        </div>
    </div>
    
    <!-- Ticket cards -->
    <div class="ticket-list">
        @foreach($tickets as $t)
        <div class="ticket-item-card">
            <div style="position: absolute; right: 1.5rem; top: 1.5rem;">
                <button class="ticket-action-btn"><i class="fas fa-ellipsis-h"></i></button>
            </div>
            
            <div class="ticket-header-row">
                <span class="ticket-id">{{ $t['id'] }}</span>
                <span class="badge-pill-outline pill-{{ strtolower(str_replace(' ', '-', $t['status'])) }}">{{ $t['status'] }}</span>
                <span class="badge-pill-outline pill-{{ strtolower($t['priority']) }}">{{ $t['priority'] }}</span>
                <span class="badge-pill-outline pill-{{ strtolower($t['category']) }}">{{ $t['category'] }}</span>
            </div>
            
            <h4 class="ticket-title">{{ $t['title'] }}</h4>
            <p class="ticket-desc">{{ $t['text'] }}</p>
            
            <div class="ticket-footer">
                <div class="footer-meta-block">
                    <div class="user-info">
                        <div class="user-avatar">{{ $t['user_avatar'] }}</div>
                        <span class="user-name">{{ $t['user'] }}</span>
                    </div>
                    <div class="meta-item">
                        <i class="far fa-calendar-alt"></i> {{ $t['date'] }}
                    </div>
                    <div class="meta-item">
                        <i class="far fa-user"></i> Assigned to {{ $t['assigned'] }}
                    </div>
                </div>
                
                <div class="footer-meta-block">
                    <div class="meta-item">
                        <i class="far fa-comment"></i> {{ $t['comments'] }}
                    </div>
                    @if($t['attachments'] > 0)
                    <div class="meta-item">
                        <i class="fas fa-paperclip"></i> {{ $t['attachments'] }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

