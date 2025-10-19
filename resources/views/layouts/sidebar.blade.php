<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="fas fa-couch me-2"></i>
            <span class="nav-text">Sofa Hub</span>
        </a>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
        @if(request()->is('admin*'))
            <!-- Super Admin Menu -->
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('admin.branches') }}" class="nav-link {{ request()->routeIs('admin.branches*') ? 'active' : '' }}">
                    <i class="fas fa-building nav-icon"></i>
                    <span class="nav-text">Branches</span>
                </a>
            </li>
            
                <li class="nav-item">
                    <a href="{{ route('admin.raw-materials') }}" class="nav-link {{ request()->routeIs('admin.raw-materials*') ? 'active' : '' }}">
                        <i class="fas fa-cube nav-icon"></i>
                        <span class="nav-text">Raw Materials</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('admin.manufacturing') }}" class="nav-link {{ request()->routeIs('admin.manufacturing*') ? 'active' : '' }}">
                        <i class="fas fa-industry nav-icon"></i>
                        <span class="nav-text">Manufacturing</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('admin.inventory') }}" class="nav-link {{ request()->routeIs('admin.inventory*') ? 'active' : '' }}">
                        <i class="fas fa-boxes nav-icon"></i>
                        <span class="nav-text">Stock Management</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('admin.sales') }}" class="nav-link {{ request()->routeIs('admin.sales*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart nav-icon"></i>
                        <span class="nav-text">Sales & Dispatch</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('admin.invoices') }}" class="nav-link {{ request()->routeIs('admin.invoices*') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice nav-icon"></i>
                        <span class="nav-text">Invoices</span>
                    </a>
                </li>
            
            
            <li class="nav-item">
                <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar nav-icon"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                    <i class="fas fa-cog nav-icon"></i>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
            
        @elseif(request()->is('branch*'))
            <!-- Branch Admin Menu -->
            <li class="nav-item">
                <a href="{{ route('branch.dashboard') }}" class="nav-link {{ request()->routeIs('branch.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('branch.raw-materials') }}" class="nav-link {{ request()->routeIs('branch.raw-materials*') ? 'active' : '' }}">
                    <i class="fas fa-cube nav-icon"></i>
                    <span class="nav-text">Raw Materials</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('branch.manufacturing') }}" class="nav-link {{ request()->routeIs('branch.manufacturing*') ? 'active' : '' }}">
                    <i class="fas fa-industry nav-icon"></i>
                    <span class="nav-text">Manufacturing</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('branch.inventory') }}" class="nav-link {{ request()->routeIs('branch.inventory*') ? 'active' : '' }}">
                    <i class="fas fa-boxes nav-icon"></i>
                    <span class="nav-text">Stock Management</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('branch.sales') }}" class="nav-link {{ request()->routeIs('branch.sales*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart nav-icon"></i>
                    <span class="nav-text">Sales & Dispatch</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('branch.invoices') }}" class="nav-link {{ request()->routeIs('branch.invoices*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice nav-icon"></i>
                    <span class="nav-text">Invoices</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('branch.reports') }}" class="nav-link {{ request()->routeIs('branch.reports*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar nav-icon"></i>
                    <span class="nav-text">Reports</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="{{ route('branch.settings') }}" class="nav-link {{ request()->routeIs('branch.settings*') ? 'active' : '' }}">
                    <i class="fas fa-cog nav-icon"></i>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
        @endif
        </ul>
    </nav>
</aside>
