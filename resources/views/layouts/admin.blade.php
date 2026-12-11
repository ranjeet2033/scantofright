<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan2Freight Admin</title>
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
    <link rel="stylesheet" href="{{ asset('assets/css/admin-pro.css') }}?v=1.1">
</head>
<body>

    <!-- Mobile Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="d-flex align-items-center gap-2.5">
                <div class="brand-logo-icon">
                    <i class="fas fa-truck-fast"></i>
                </div>
                <div class="brand-info">
                    <span class="brand-name">Scan2Freight</span>
                    <span class="brand-badge">LOGISTICS OS</span>
                </div>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-category">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-border-all"></i> <span class="menu-text">Dashboard Overview</span>
            </a>
            
            <div class="menu-category mt-3">Shipments</div>
            <a href="{{ route('admin.shipments.index') }}" class="menu-item {{ request()->routeIs('admin.shipments.index') ? 'active' : '' }}">
                <i class="fas fa-boxes-stacked"></i> <span class="menu-text">All Shipments</span>
            </a>
            <a href="{{ route('admin.shipments.create') }}" class="menu-item {{ request()->routeIs('admin.shipments.create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i> <span class="menu-text">Create Shipment</span>
            </a>
            <a href="{{ route('admin.shipments.track') }}" class="menu-item {{ request()->routeIs('admin.shipments.track') ? 'active' : '' }}">
                <i class="fas fa-location-crosshairs"></i> <span class="menu-text">Update Status / Track</span>
            </a>

            <div class="menu-category mt-3">Quotations & Orders</div>
            <a href="{{ route('admin.quotes.index') }}" class="menu-item {{ request()->routeIs('admin.quotes.index') || request()->routeIs('admin.quotes.edit') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i> <span class="menu-text">Customer Quotes</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="menu-item {{ request()->routeIs('admin.orders.index') ? 'active' : '' }}">
                <i class="fas fa-list-alt"></i> <span class="menu-text">All Orders</span>
            </a>

            <div class="menu-category mt-3">Clients</div>
            <a href="{{ route('admin.clients.list') }}" class="menu-item {{ request()->routeIs('admin.clients.list') ? 'active' : '' }}">
                <i class="fas fa-users"></i> <span class="menu-text">Clients List</span>
            </a>

            <div class="menu-category mt-3">System</div>
            <a href="{{ route('admin.system.settings') }}" class="menu-item {{ request()->routeIs('admin.system.settings') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> <span class="menu-text">System Settings</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="menu-item">
                <i class="fas fa-arrow-up-right-from-square"></i> <span class="menu-text">View Public Website</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div class="avatar d-flex align-items-center justify-content-center text-white fw-bold text-uppercase flex-shrink-0" style="width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #1d4ed8); font-size: 0.78rem; border: 1.5px solid rgba(255,255,255,0.2);">
                        {{ strtoupper(substr(Auth::check() ? Auth::user()->name : 'AD', 0, 2)) }}
                    </div>
                    <div class="sidebar-footer-text overflow-hidden">
                        <div class="fw-semibold text-white text-truncate" style="font-size: 0.82rem;">{{ Auth::check() ? Auth::user()->name : 'Admin' }}</div>
                        <div class="text-truncate" style="font-size: 0.7rem; color: #94a3b8;">{{ Auth::check() ? Auth::user()->email : 'admin@scan2freight.com' }}</div>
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
                <a href="{{ route('admin.dashboard') }}" class="d-flex d-md-none align-items-center gap-2 text-decoration-none">
                    <span class="fw-bold text-dark" style="font-size: 0.95rem;">Scan2Freight Admin</span>
                </a>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="globalAdminSearch" placeholder="Search shipments, clients, quotes..." autocomplete="off">
                    <span class="search-kbd" id="searchKbdShortcut" title="Press Ctrl+K or ⌘K to search" style="cursor: pointer;">⌘K</span>
                </div>
            </div>
            
            <div class="header-actions">
                <div class="system-status-pill d-none d-lg-inline-flex">
                    <span class="pulse-indicator"></span>
                    <span>Live Network</span>
                </div>

                <a href="{{ route('admin.shipments.create') }}" class="btn-custom d-none d-sm-inline-flex">
                    <i class="fas fa-plus"></i> <span>New Shipment</span>
                </a>

                <button class="icon-btn" title="System Notifications">
                    <i class="far fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </button>

                <div class="dropdown">
                    <div class="header-user-capsule" data-bs-toggle="dropdown">
                        <div class="avatar d-flex align-items-center justify-content-center text-white fw-bold text-uppercase" style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #1d4ed8); font-size: 0.78rem; border: 1.5px solid #bfdbfe; user-select: none;">
                            {{ strtoupper(substr(Auth::check() ? Auth::user()->name : 'AD', 0, 2)) }}
                        </div>
                        <div class="d-none d-md-flex flex-column text-start me-1">
                            <span class="fw-bold text-dark" style="font-size: 0.82rem; line-height: 1.1;">{{ Auth::check() ? Auth::user()->name : 'Admin' }}</span>
                            <span class="text-muted" style="font-size: 0.68rem; font-weight: 600;">System Admin</span>
                        </div>
                        <i class="fas fa-chevron-down text-muted ms-1" style="font-size: 0.65rem;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="background: #ffffff; border-color: #e2e8f0; border-radius: 12px; min-width: 190px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ Auth::check() ? Auth::user()->name : 'Admin User' }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ Auth::check() ? Auth::user()->email : 'admin@scan2freight.com' }}</div>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('admin.system.settings') }}"><i class="fas fa-cog me-2 text-secondary"></i> System Settings</a></li>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
