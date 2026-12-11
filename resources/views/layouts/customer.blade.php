<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan2Freight Customer Portal</title>
@include('partials.pwa-head')
    
    <!-- Performance Preconnect & DNS Prefetch -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=2.4">
    <!-- Custom Customer App CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/customer-app.css') }}?v=4.2">
</head>
<body>

    <!-- Mobile Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="d-flex align-items-center gap-2.5">
                <div class="brand-logo-icon" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                    <i class="fas fa-boxes-packing"></i>
                </div>
                <div class="brand-info">
                    <span class="brand-name">Scan2Freight</span>
                    <span class="brand-badge">SHIPPER PORTAL</span>
                </div>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-category">Main</div>
            <a href="{{ route('customer.dashboard') }}" class="menu-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <i class="fas fa-border-all"></i> <span class="menu-text">Dashboard Overview</span>
            </a>
            
            <div class="menu-category mt-3">Shipments & Tracking</div>
            <a href="{{ route('customer.shipments') }}" class="menu-item {{ request()->routeIs('customer.shipments') ? 'active' : '' }}">
                <i class="fas fa-box-open"></i> <span class="menu-text">My Shipments</span>
            </a>
            <a href="{{ route('customer.track') }}" class="menu-item {{ request()->routeIs('customer.track') ? 'active' : '' }}">
                <i class="fas fa-search-location"></i> <span class="menu-text">Track Package</span>
            </a>
            
            <div class="menu-category mt-3">Quotations & Rates</div>
            <a href="{{ route('customer.quote') }}" class="menu-item {{ request()->routeIs('customer.quote') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i> <span class="menu-text">Request Freight Quote</span>
            </a>
            <a href="{{ route('customer.quotes.index') }}" class="menu-item {{ request()->routeIs('customer.quotes.index') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i> <span class="menu-text">My Quotes & Rates</span>
            </a>
            
            <div class="menu-category mt-3">Account & Help</div>
            <a href="{{ route('customer.profile') }}" class="menu-item {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                <i class="fas fa-user-cog"></i> <span class="menu-text">Profile Settings</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="menu-item">
                <i class="fas fa-arrow-up-right-from-square"></i> <span class="menu-text">Public Website</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div class="avatar d-flex align-items-center justify-content-center text-white fw-bold text-uppercase flex-shrink-0" style="width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #0284c7); font-size: 0.78rem; border: 1.5px solid rgba(255,255,255,0.2);">
                        {{ strtoupper(substr(Auth::user()->name ?? 'CU', 0, 2)) }}
                    </div>
                    <div class="sidebar-footer-text overflow-hidden">
                        <div class="fw-semibold text-white text-truncate" style="font-size: 0.82rem;">{{ Auth::user()->name }}</div>
                        <div class="text-truncate" style="font-size: 0.7rem; color: #94a3b8;">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                    @csrf
                    <button type="submit" class="btn btn-sm border-0 px-2 py-1" style="color: #f87171; background: rgba(239, 68, 68, 0.12);" title="Sign Out">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <main class="admin-main">
        <!-- Header -->
        <header class="admin-header">
            <div class="d-flex align-items-center gap-2">
                <button class="sidebar-toggle-btn" id="sidebarToggle" title="Toggle Sidebar Navigation">
                    <i class="fas fa-bars"></i>
                </button>
                <a href="{{ route('customer.dashboard') }}" class="d-flex d-md-none align-items-center gap-2 text-decoration-none">
                    <span class="fw-bold text-dark" style="font-size: 0.95rem;">Scan2Freight</span>
                </a>
                <form action="{{ route('customer.track') }}" method="GET" class="search-bar m-0">
                    <i class="fas fa-search"></i>
                    <input type="text" name="tracking_num" placeholder="Track consignment ID..." required>
                    <span class="search-kbd">Track</span>
                </form>
            </div>
            
            <div class="header-actions">
                <a href="{{ route('customer.quote') }}" class="btn btn-primary d-none d-sm-inline-flex align-items-center gap-2 px-3 py-1.5" style="font-size: 0.82rem;">
                    <i class="fas fa-plus"></i> <span>Get Quote</span>
                </a>

                <button class="icon-btn" title="Notifications">
                    <i class="far fa-bell"></i>
                </button>

                <div class="dropdown">
                    <div class="header-user-capsule" data-bs-toggle="dropdown">
                        <div class="avatar d-flex align-items-center justify-content-center text-white fw-bold text-uppercase" style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #0284c7, #0369a1); font-size: 0.78rem; border: 1.5px solid #bae6fd; user-select: none;">
                            {{ strtoupper(substr(Auth::user()->name ?? 'CU', 0, 2)) }}
                        </div>
                        <div class="d-none d-md-flex flex-column text-start me-1">
                            <span class="fw-bold text-dark" style="font-size: 0.82rem; line-height: 1.1;">{{ Auth::user()->name }}</span>
                            <span class="text-muted" style="font-size: 0.68rem; font-weight: 600;">Verified Shipper</span>
                        </div>
                        <i class="fas fa-chevron-down text-muted ms-1" style="font-size: 0.65rem;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="background: #ffffff; border-color: #e2e8f0; border-radius: 12px; min-width: 190px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('customer.profile') }}"><i class="fas fa-user-gear me-2 text-secondary"></i> Profile Settings</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('customer.quotes.index') }}"><i class="fas fa-file-invoice me-2 text-secondary"></i> My Quotes</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('home') }}" target="_blank"><i class="fas fa-globe me-2 text-secondary"></i> Public Website</a></li>
                        <li><hr class="dropdown-divider my-1" style="border-color: #e2e8f0;"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Sign Out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="admin-content">
            @yield('content')
        </div>
    </main>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-bottom-nav">
        <a href="{{ route('customer.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            <i class="fas fa-border-all"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('customer.shipments') }}" class="mobile-nav-item {{ request()->routeIs('customer.shipments') ? 'active' : '' }}">
            <i class="fas fa-box-open"></i>
            <span>Shipments</span>
        </a>
        <a href="{{ route('customer.track') }}" class="mobile-nav-item {{ request()->routeIs('customer.track') ? 'active' : '' }}">
            <i class="fas fa-search-location"></i>
            <span>Track</span>
        </a>
        <a href="{{ route('customer.quote') }}" class="mobile-nav-item {{ request()->routeIs('customer.quote') ? 'active' : '' }}">
            <i class="fas fa-plus-circle"></i>
            <span>Quote</span>
        </a>
        <a href="{{ route('customer.profile') }}" class="mobile-nav-item {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
            <i class="fas fa-user-cog"></i>
            <span>Profile</span>
        </a>
    </nav>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sidebar Desktop & Mobile Toggle Logic
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function setMobileSidebar(open) {
            if (!sidebar) return;
            sidebar.classList.toggle('show', open);
            if (sidebarBackdrop) {
                sidebarBackdrop.classList.toggle('show', open);
            }
        }
        
        // Restore desktop collapsed preference
        if (localStorage.getItem('sidebar_collapsed') === 'true' && window.innerWidth > 768) {
            document.body.classList.add('sidebar-collapsed');
        }
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                if (window.innerWidth <= 768) {
                    setMobileSidebar(!sidebar.classList.contains('show'));
                } else {
                    document.body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebar_collapsed', document.body.classList.contains('sidebar-collapsed'));
                }
            });
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', () => setMobileSidebar(false));
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && 
                sidebar && 
                !sidebar.contains(e.target) && 
                sidebarToggle && 
                !sidebarToggle.contains(e.target) && 
                sidebar.classList.contains('show')) {
                setMobileSidebar(false);
            }
        });
    </script>
    
    <!-- Table Manager Utility -->
    <script src="{{ asset('assets/js/table-manager.js') }}?v=2.3"></script>
    
    @yield('scripts')
    @include('partials.pwa-scripts')
</body>
</html>
