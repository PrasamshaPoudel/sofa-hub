<header class="header">
    <div class="header-left">
        <button class="sidebar-toggle d-none d-md-block" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <button class="sidebar-toggle d-md-none" id="mobileSidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <h1 class="page-title mb-0 ms-3 d-none d-md-block">
            @yield('page-title', 'Dashboard')
        </h1>
    </div>
    
    <div class="header-right">
        <!-- Notifications -->
        <div class="position-relative">
            <button class="notification-btn" id="notificationBtn">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">3</span>
            </button>
            
            <div class="dropdown-menu" id="notificationDropdown">
                <div class="dropdown-item">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-shopping-cart text-primary"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">New Order</div>
                            <small class="text-muted">Order #1234 received</small>
                        </div>
                    </div>
                </div>
                <div class="dropdown-item">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-exclamation-triangle text-warning"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">Low Stock</div>
                            <small class="text-muted">Sofa Model A is running low</small>
                        </div>
                    </div>
                </div>
                <div class="dropdown-item">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-user-plus text-success"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">New Employee</div>
                            <small class="text-muted">John Doe joined the team</small>
                        </div>
                    </div>
                </div>
                <div class="dropdown-item text-center">
                    <a href="#" class="text-primary">View All Notifications</a>
                </div>
            </div>
        </div>
        
        <!-- Profile Dropdown -->
        <div class="profile-dropdown">
            <button class="profile-btn" id="profileBtn">
                <div class="profile-avatar">
                    {{ request()->is('admin*') ? 'SA' : 'BA' }}
                </div>
                <div class="d-none d-md-block">
                    <div class="fw-semibold">{{ request()->is('admin*') ? 'Super Admin' : 'Branch Admin' }}</div>
                    <small class="text-muted">{{ request()->is('admin*') ? 'Super Admin' : 'Branch Admin' }}</small>
                </div>
                <i class="fas fa-chevron-down ms-2"></i>
            </button>
            
            <div class="dropdown-menu" id="profileDropdown">
                <a href="#" class="dropdown-item">
                    <i class="fas fa-user me-2"></i>
                    Profile
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-cog me-2"></i>
                    Settings
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-question-circle me-2"></i>
                    Help
                </a>
                <hr class="my-1">
                <a href="#" class="dropdown-item text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</header>
