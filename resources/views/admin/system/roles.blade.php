@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Roles & Permissions</h1>
        <div class="page-subtitle mt-1">Manage user roles and system permissions</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">Roles Management</div>
        <div class="tab-item">User Assignments</div>
        <div class="tab-item">Permissions Overview</div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search roles...">
    </div>
    <button class="btn-white"><i class="fas fa-plus"></i> Create Role</button>
</div>

<!-- Roles List -->
@foreach($roles as $role)
<div class="role-row-card">
    <div class="role-header">
        <div class="role-title-block">
            <div class="role-icon-wrapper">
                <i class="far fa-shield-alt"></i>
            </div>
            <div>
                <div class="role-title-text">
                    <h3 class="role-name">{{ $role['title'] }}</h3>
                    @if($role['badge'])
                        <span class="role-system-badge">{{ $role['badge'] }}</span>
                    @endif
                </div>
                <p class="role-desc">{{ $role['description'] }}</p>
            </div>
        </div>
        
        <div class="role-meta-right">
            <span class="user-count-badge">
                <i class="fas fa-users"></i> {{ $role['users'] }} users
            </span>
            <button class="action-icon" title="Edit"><i class="far fa-edit"></i></button>
            @if(!$role['system'])
                <button class="action-icon text-danger" title="Delete" style="border-color: rgba(239,68,68,0.2);"><i class="far fa-trash-alt"></i></button>
            @endif
        </div>
    </div>
    
    <div class="permissions-section">
        <span class="permissions-title">Permissions:</span>
        <div class="permissions-row">
            <div class="permissions-list">
                @foreach($role['permissions'] as $perm)
                    <span class="perm-badge">{{ $perm }}</span>
                @endforeach
                @if($role['extra_permissions'] > 0)
                    <span class="perm-badge perm-badge-more">+{{ $role['extra_permissions'] }} more</span>
                @endif
            </div>
            <div class="assigned-count">
                {{ count($role['permissions']) + $role['extra_permissions'] }} assigned
            </div>
        </div>
    </div>
    
    <div class="role-footer">
        <span>Created: {{ $role['created'] }}</span>
        <span>Updated: {{ $role['updated'] }}</span>
    </div>
</div>
@endforeach
@endsection

