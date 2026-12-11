@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $title ?? 'Module' }}</h1>
        <div class="page-subtitle">This module is under development.</div>
    </div>
</div>

<div class="admin-card text-center" style="padding: 4rem 2rem;">
    <div class="icon-box blue mx-auto mb-3" style="width: 64px; height: 64px; font-size: 24px;">
        <i class="fas fa-tools"></i>
    </div>
    <h3>Module Skeleton</h3>
    <p class="text-secondary mb-4">The responsive structure and routing for <strong>{{ $title ?? 'this section' }}</strong> have been set up. The data tables and forms will be integrated here.</p>
    <a href="{{ route('admin.dashboard') }}" class="btn-custom">Return to Dashboard</a>
</div>
@endsection

