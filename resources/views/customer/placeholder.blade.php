@extends('layouts.customer')

@section('content')
<style>
    .skeleton-card {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 4rem 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .skeleton-icon-wrapper {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .skeleton-title {
        color: var(--admin-text-primary);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .skeleton-desc {
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
        margin-bottom: 2rem;
        max-width: 400px;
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
        text-decoration: none;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">{{ $title ?? 'Module' }}</h1>
        <div class="page-subtitle mt-1">This customer module is under development.</div>
    </div>
</div>

<div class="skeleton-card">
    <div class="skeleton-icon-wrapper">
        <i class="fas fa-tools"></i>
    </div>
    <h3 class="skeleton-title">Module Skeleton</h3>
    <p class="skeleton-desc">The responsive structure and routing for <strong>{{ $title ?? 'this section' }}</strong> have been set up.</p>
    <a href="{{ route('customer.dashboard') }}" class="btn-white"><i class="fas fa-chevron-left"></i> Return to Dashboard</a>
</div>
@endsection

