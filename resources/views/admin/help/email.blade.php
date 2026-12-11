@extends('layouts.admin')

@section('content')
<style>
    .action-bar-row {
        margin-top: 2rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 0.5rem;
    }
    
    .tabs-container {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .tab-item {
        color: var(--admin-text-secondary);
        font-weight: 500;
        cursor: pointer;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .tab-item.active {
        color: var(--admin-text-primary);
        background: rgba(255, 255, 255, 0.1);
    }
    
    .form-card {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 2rem;
        height: 100%;
    }
    
    .form-section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--admin-text-primary);
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    .form-section-subtitle {
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
        margin-bottom: 2rem;
    }
    
    .field-label {
        color: var(--admin-text-primary);
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .form-control-dark {
        width: 100%;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        outline: none;
    }
    
    .form-control-dark:focus {
        border-color: rgba(255, 255, 255, 0.4);
    }
    
    .filter-select {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a1a1aa' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1em;
        width: 100%;
    }
    
    .right-column-card {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .right-card-title {
        color: var(--admin-text-primary);
        font-size: 1.15rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
    }
    
    .quick-action-btn {
        width: 100%;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        cursor: pointer;
        text-align: left;
        font-weight: 500;
        font-size: 0.875rem;
        transition: border-color 0.2s ease;
    }
    .quick-action-btn:last-child {
        margin-bottom: 0;
    }
    .quick-action-btn:hover {
        border-color: rgba(255, 255, 255, 0.3);
    }
    
    .recent-template-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
        cursor: pointer;
    }
    .recent-template-item:last-child {
        margin-bottom: 0;
    }
    
    .template-icon-wrapper {
        width: 36px;
        height: 36px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--admin-text-secondary);
        font-size: 1rem;
        flex-shrink: 0;
    }
    
    .template-name {
        color: var(--admin-text-primary);
        font-size: 0.85rem;
        font-weight: 600;
        margin: 0;
    }
    
    .template-cat {
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
        margin: 0;
    }
    
    .btn-outline {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--admin-text-primary);
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-white {
        background: #fff;
        color: #000;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-danger-outline {
        background: transparent;
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #ef4444;
        width: 38px;
        height: 38px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    .btn-danger-outline:hover {
        background: rgba(239, 68, 68, 0.05);
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Email Management</h1>
        <div class="page-subtitle mt-1">Manage email communications, templates, and notifications</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<div class="action-bar-row">
    <div class="tabs-container">
        <div class="tab-item active"><i class="fas fa-plus"></i> Compose</div>
        <div class="tab-item"><i class="far fa-envelope"></i> Inbox</div>
        <div class="tab-item"><i class="far fa-file-alt"></i> Templates</div>
        <div class="tab-item"><i class="fas fa-cog"></i> Settings</div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Compose Card -->
    <div class="col-xl-8">
        <div class="form-card">
            <div class="form-section-title">
                <i class="far fa-edit text-secondary"></i> Compose Email
            </div>
            <div class="form-section-subtitle">Create and send emails to clients, vendors, or team members</div>
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <span class="field-label">Email Template</span>
                    <select class="filter-select">
                        <option>Select a template (optional)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <span class="field-label">Priority</span>
                    <select class="filter-select">
                        <option>Normal</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-12">
                    <span class="field-label">To *</span>
                    <input type="text" class="form-control-dark" placeholder="recipient@example.com">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <span class="field-label">CC</span>
                    <input type="text" class="form-control-dark" placeholder="cc@example.com">
                </div>
                <div class="col-md-6">
                    <span class="field-label">BCC</span>
                    <input type="text" class="form-control-dark" placeholder="bcc@example.com">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-12">
                    <span class="field-label">Subject *</span>
                    <input type="text" class="form-control-dark" placeholder="Email subject">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-12">
                    <span class="field-label">Message *</span>
                    <textarea class="form-control-dark" rows="8" placeholder="Type your message here..."></textarea>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items: center;">
                <div class="d-flex gap-2">
                    <button class="btn-white"><i class="far fa-paper-plane"></i> Send Email</button>
                    <button class="btn-outline">Save Draft</button>
                </div>
                <button class="btn-danger-outline" title="Delete"><i class="far fa-trash-alt"></i></button>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions and Templates -->
    <div class="col-xl-4">
        <div class="right-column-card">
            <h3 class="right-card-title">Quick Actions</h3>
            <button class="quick-action-btn"><i class="fas fa-sync-alt text-secondary"></i> Shipment Update</button>
            <button class="quick-action-btn"><i class="fas fa-truck text-secondary"></i> Delivery Notification</button>
            <button class="quick-action-btn"><i class="far fa-bell text-secondary"></i> Delay Alert</button>
            <button class="quick-action-btn"><i class="far fa-file-invoice text-secondary"></i> Invoice Reminder</button>
        </div>
        
        <div class="right-column-card">
            <h3 class="right-card-title">Recent Templates</h3>
            
            <div class="recent-template-item">
                <div class="template-icon-wrapper"><i class="far fa-file-alt"></i></div>
                <div>
                    <p class="template-name">Shipment Confirmation</p>
                    <p class="template-cat">Shipments</p>
                </div>
            </div>
            
            <div class="recent-template-item">
                <div class="template-icon-wrapper"><i class="far fa-file-alt"></i></div>
                <div>
                    <p class="template-name">Delivery Notification</p>
                    <p class="template-cat">Deliveries</p>
                </div>
            </div>
            
            <div class="recent-template-item">
                <div class="template-icon-wrapper"><i class="far fa-file-alt"></i></div>
                <div>
                    <p class="template-name">Delay Alert</p>
                    <p class="template-cat">Alerts</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

