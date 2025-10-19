@extends('layouts.app')

@section('title', 'Reports & Analytics - Sofa Hub')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="page-header">
    <h1 class="page-title">Reports & Analytics</h1>
    <p class="page-subtitle">Comprehensive business insights and analytics</p>
</div>

<!-- Report Filters -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2">
                <label class="form-label">Report Type</label>
                <select class="form-control" id="reportType">
                    <option value="sales">Sales Report</option>
                    <option value="inventory">Inventory Report</option>
                    <option value="employee">Employee Report</option>
                    <option value="financial">Financial Report</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Branch</label>
                <select class="form-control" id="branchFilter">
                    <option value="">All Branches</option>
                    <option value="downtown">Downtown</option>
                    <option value="mall">Mall Branch</option>
                    <option value="outlet">Outlet</option>
                    <option value="airport">Airport</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Period</label>
                <select class="form-control" id="periodFilter">
                    <option value="7">Last 7 Days</option>
                    <option value="30">Last 30 Days</option>
                    <option value="90">Last 3 Months</option>
                    <option value="365">Last Year</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" id="fromDate">
            </div>
            <div class="col-md-2">
                <label class="form-label">To Date</label>
                <input type="date" class="form-control" id="toDate">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button class="btn btn-primary">
                        <i class="fas fa-chart-bar me-2"></i>Generate Report
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Key Metrics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-dollar-sign fa-2x text-success mb-3"></i>
                <h4 class="card-title">$125,430</h4>
                <p class="card-text text-muted">Total Revenue</p>
                <small class="text-success">+12.5% from last month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-2x text-primary mb-3"></i>
                <h4 class="card-title">1,234</h4>
                <p class="card-text text-muted">Total Orders</p>
                <small class="text-success">+8.2% from last month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-boxes fa-2x text-warning mb-3"></i>
                <h4 class="card-title">1,245</h4>
                <p class="card-text text-muted">Items Sold</p>
                <small class="text-success">+15.3% from last month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-users fa-2x text-info mb-3"></i>
                <h4 class="card-title">89</h4>
                <p class="card-text text-muted">Active Customers</p>
                <small class="text-success">+5.1% from last month</small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Sales Trend</h5>
            </div>
            <div class="card-body">
                <x-chart 
                    id="salesTrendChart"
                    type="line"
                    height="400px"
                    :data="[
                        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        'datasets' => [
                            [
                                'label' => 'Revenue',
                                'data' => [65000, 72000, 68000, 75000, 82000, 78000, 85000, 90000, 88000, 92000, 95000, 98000],
                                'borderColor' => 'rgb(59, 130, 246)',
                                'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                                'tension' => 0.4
                            ],
                            [
                                'label' => 'Orders',
                                'data' => [120, 135, 128, 145, 158, 142, 165, 172, 168, 175, 182, 185],
                                'borderColor' => 'rgb(16, 185, 129)',
                                'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                                'tension' => 0.4,
                                'yAxisID' => 'y1'
                            ]
                        ]
                    ]"
                    :options="[
                        'scales' => [
                            'y' => [
                                'type' => 'linear',
                                'display' => true,
                                'position' => 'left'
                            ],
                            'y1' => [
                                'type' => 'linear',
                                'display' => true,
                                'position' => 'right',
                                'grid' => [
                                    'drawOnChartArea' => false
                                ]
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
                    id="branchPerformanceChart"
                    type="doughnut"
                    height="300px"
                    :data="[
                        'labels' => ['Downtown', 'Mall', 'Outlet', 'Airport', 'Suburban'],
                        'datasets' => [
                            [
                                'data' => [35, 25, 20, 12, 8],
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

<!-- Product Performance and Top Customers -->
<div class="row">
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
                                <th>Growth</th>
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
                                            <small class="text-muted">MS-001</small>
                                        </div>
                                    </div>
                                </td>
                                <td>45</td>
                                <td>$22,500</td>
                                <td><span class="text-success">+15%</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-success rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Leather Recliner</div>
                                            <small class="text-muted">LR-002</small>
                                        </div>
                                    </div>
                                </td>
                                <td>32</td>
                                <td>$19,200</td>
                                <td><span class="text-success">+8%</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-warning rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Sectional Sofa</div>
                                            <small class="text-muted">SS-003</small>
                                        </div>
                                    </div>
                                </td>
                                <td>28</td>
                                <td>$16,800</td>
                                <td><span class="text-danger">-3%</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-danger rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Office Chair</div>
                                            <small class="text-muted">OC-004</small>
                                        </div>
                                    </div>
                                </td>
                                <td>25</td>
                                <td>$7,500</td>
                                <td><span class="text-success">+22%</span></td>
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
                <h5 class="card-title">Top Customers</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th>Last Order</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="profile-avatar">JD</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">John Doe</div>
                                            <small class="text-muted">john@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>12</td>
                                <td>$8,500</td>
                                <td>2024-01-15</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="profile-avatar">JS</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Jane Smith</div>
                                            <small class="text-muted">jane@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>8</td>
                                <td>$6,200</td>
                                <td>2024-01-12</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="profile-avatar">MJ</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Mike Johnson</div>
                                            <small class="text-muted">mike@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>6</td>
                                <td>$4,800</td>
                                <td>2024-01-10</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="profile-avatar">SW</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Sarah Wilson</div>
                                            <small class="text-muted">sarah@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>5</td>
                                <td>$3,900</td>
                                <td>2024-01-08</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Options -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Export Reports</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-success btn-lg w-100">
                            <i class="fas fa-file-excel me-2"></i>
                            Export to Excel
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-danger btn-lg w-100">
                            <i class="fas fa-file-pdf me-2"></i>
                            Export to PDF
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-info btn-lg w-100">
                            <i class="fas fa-envelope me-2"></i>
                            Email Report
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-print me-2"></i>
                            Print Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

