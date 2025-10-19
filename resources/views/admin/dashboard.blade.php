@extends('layouts.app')

@section('title', 'Super Admin Dashboard - Sofa Hub')
@section('page-title', 'Super Admin Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Super Admin Dashboard</h1>
    <p class="page-subtitle">Welcome back, Super Admin! Here's what's happening with your business.</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <x-stats-card 
        title="Total Revenue" 
        value="$125,430" 
        change="12.5" 
        change-type="positive"
        icon="fas fa-dollar-sign"
        color="success" />
    
    <x-stats-card 
        title="Total Orders" 
        value="1,234" 
        change="8.2" 
        change-type="positive"
        icon="fas fa-shopping-cart"
        color="primary" />
    
    <x-stats-card 
        title="Active Branches" 
        value="11" 
        change="0" 
        change-type="positive"
        icon="fas fa-building"
        color="warning" />
    
    <x-stats-card 
        title="Active Branches" 
        value="10" 
        change="0" 
        change-type="positive"
        icon="fas fa-building"
        color="danger" />
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Revenue Overview</h5>
            </div>
            <div class="card-body">
                <x-chart 
                    id="revenueChart"
                    type="line"
                    height="350px"
                    :data="[
                        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        'datasets' => [
                            [
                                'label' => 'Revenue',
                                'data' => [65000, 72000, 68000, 75000, 82000, 78000, 85000, 90000, 88000, 92000, 95000, 98000],
                                'borderColor' => 'rgb(59, 130, 246)',
                                'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                                'tension' => 0.4
                            ]
                        ]
                    ]" />
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Branch Performance</h5>
            </div>
            <div class="card-body">
                <x-chart 
                    id="branchChart"
                    type="doughnut"
                    height="300px"
                    :data="[
                        'labels' => ['Downtown', 'Mall Branch', 'Outlet', 'Online', 'Others'],
                        'datasets' => [
                            [
                                'data' => [35, 25, 20, 15, 5],
                                'backgroundColor' => [
                                    'rgb(59, 130, 246)',
                                    'rgb(16, 185, 129)',
                                    'rgb(245, 158, 11)',
                                    'rgb(239, 68, 68)',
                                    'rgb(107, 114, 128)'
                                ]
                            ]
                        ]
                    ]" />
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity and Top Products -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Recent Orders</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#1234</td>
                                <td>John Doe</td>
                                <td>$1,250</td>
                                <td><span class="badge bg-success">Delivered</span></td>
                                <td>2024-01-15</td>
                            </tr>
                            <tr>
                                <td>#1235</td>
                                <td>Jane Smith</td>
                                <td>$850</td>
                                <td><span class="badge bg-warning">Processing</span></td>
                                <td>2024-01-15</td>
                            </tr>
                            <tr>
                                <td>#1236</td>
                                <td>Mike Johnson</td>
                                <td>$2,100</td>
                                <td><span class="badge bg-primary">Shipped</span></td>
                                <td>2024-01-14</td>
                            </tr>
                            <tr>
                                <td>#1237</td>
                                <td>Sarah Wilson</td>
                                <td>$650</td>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                                <td>2024-01-14</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Top Selling Products</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Sales</th>
                                <th>Revenue</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-primary rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Modern Sofa Set</div>
                                            <small class="text-muted">Model: MS-001</small>
                                        </div>
                                    </div>
                                </td>
                                <td>45</td>
                                <td>$22,500</td>
                                <td><span class="badge bg-success">In Stock</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-success rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Leather Recliner</div>
                                            <small class="text-muted">Model: LR-002</small>
                                        </div>
                                    </div>
                                </td>
                                <td>32</td>
                                <td>$19,200</td>
                                <td><span class="badge bg-warning">Low Stock</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-warning rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Sectional Sofa</div>
                                            <small class="text-muted">Model: SS-003</small>
                                        </div>
                                    </div>
                                </td>
                                <td>28</td>
                                <td>$16,800</td>
                                <td><span class="badge bg-success">In Stock</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-danger rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Office Chair</div>
                                            <small class="text-muted">Model: OC-004</small>
                                        </div>
                                    </div>
                                </td>
                                <td>25</td>
                                <td>$7,500</td>
                                <td><span class="badge bg-success">In Stock</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.branches') }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-building me-2"></i>
                            Branches
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.raw-materials') }}" class="btn btn-secondary btn-lg w-100">
                            <i class="fas fa-cube me-2"></i>
                            Raw Materials
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.manufacturing') }}" class="btn btn-info btn-lg w-100">
                            <i class="fas fa-industry me-2"></i>
                            Manufacturing
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.inventory') }}" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-boxes me-2"></i>
                            Stock Management
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.sales') }}" class="btn btn-warning btn-lg w-100">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Sales & Dispatch
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.invoices') }}" class="btn btn-danger btn-lg w-100">
                            <i class="fas fa-file-invoice me-2"></i>
                            Invoices
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
