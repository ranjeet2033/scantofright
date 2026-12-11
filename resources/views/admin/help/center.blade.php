@extends('layouts.admin')

@section('content')
<style>
    .tabs-actions-row {
        margin-bottom: 2rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 0.5rem;
    }
    
    .tabs-container {
        display: flex;
        gap: 0.5rem;
    }
    
    .tab-item {
        color: var(--admin-text-secondary);
        font-weight: 500;
        cursor: pointer;
        padding: 0.5rem 1rem;
        border-radius: 6px;
    }
    
    .tab-item.active {
        color: var(--admin-text-primary);
        background: rgba(255, 255, 255, 0.1);
    }
    
    .section-header-title {
        color: var(--admin-text-primary);
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }
    
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    
    .category-card {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: transform 0.2s ease, border-color 0.2s ease;
        text-decoration: none;
    }
    .category-card:hover {
        transform: translateY(-2px);
        border-color: rgba(255,255,255,0.2);
    }
    
    .cat-icon-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }
    
    .cat-icon-wrapper {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    
    .cat-title {
        color: var(--admin-text-primary);
        font-size: 1.15rem;
        font-weight: 600;
        margin: 0 0 0.25rem 0;
    }
    
    .cat-desc {
        color: var(--admin-text-secondary);
        font-size: 0.85rem;
        margin: 0;
    }
    
    .article-count-badge {
        background: rgba(255,255,255,0.05);
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.1);
        align-self: flex-start;
        margin-top: auto;
    }
    
    .popular-articles-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .article-item-card {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-decoration: none;
        transition: border-color 0.2s ease;
    }
    .article-item-card:hover {
        border-color: rgba(255,255,255,0.2);
    }
    
    .article-title {
        color: var(--admin-text-primary);
        font-weight: 600;
        font-size: 1rem;
        margin: 0 0 0.5rem 0;
    }
    
    .article-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
    }
    
    .cat-pill {
        background: rgba(255,255,255,0.05);
        color: var(--admin-text-secondary);
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.7rem;
    }
    
    .meta-separator {
        opacity: 0.4;
    }
    
    .star-icon {
        color: #eab308;
        font-size: 0.75rem;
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
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Help Center</h1>
        <div class="page-subtitle mt-1">Find answers, tutorials, and get support for CargoMax</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">Browse</div>
        <div class="tab-item">FAQ</div>
        <div class="tab-item">Contact</div>
        <div class="tab-item">Community</div>
    </div>
</div>

<h3 class="section-header-title">Browse by Category</h3>

<!-- Categories Grid -->
<div class="category-grid">
    @foreach($categories as $cat)
    <a href="#" class="category-card">
        <div class="cat-icon-row">
            <div class="cat-icon-wrapper" style="color: {{ $cat['color'] }}; background: {{ $cat['color'] }}15; border: 1px solid {{ $cat['color'] }}30;">
                <i class="{{ $cat['icon'] }}"></i>
            </div>
        </div>
        <h4 class="cat-title">{{ $cat['title'] }}</h4>
        <p class="cat-desc mb-3">{{ $cat['desc'] }}</p>
        <span class="article-count-badge">{{ $cat['count'] }} articles</span>
    </a>
    @endforeach
</div>

<h3 class="section-header-title">Popular Articles</h3>

<!-- Popular Articles List -->
<div class="popular-articles-list">
    @foreach($articles as $art)
    <a href="#" class="article-item-card">
        <div>
            <h4 class="article-title">{{ $art['title'] }}</h4>
            <div class="article-meta">
                <span class="cat-pill">{{ $art['category'] }}</span>
                <span class="meta-separator">•</span>
                <span>{{ $art['views'] }} views</span>
                <span class="meta-separator">•</span>
                <span>{{ $art['read'] }}</span>
                <span class="meta-separator">•</span>
                <span><i class="fas fa-star star-icon"></i> {{ $art['rating'] }}</span>
            </div>
        </div>
        <i class="fas fa-chevron-right text-secondary" style="font-size: 0.85rem;"></i>
    </a>
    @endforeach
</div>
@endsection

