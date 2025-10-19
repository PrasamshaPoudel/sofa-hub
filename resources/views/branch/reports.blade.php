@extends('layouts.app')

@section('title', 'Branch Reports - Sofa Hub')
@section('page-title', 'Branch Reports')

@section('content')
<div class="page-header">
    <h1 class="page-title">Branch Reports</h1>
    <p class="page-subtitle">Analytics and insights for your branch</p>
</div>

<!-- Report Filters -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-3">
                <label class="form-label">Report Type</label>
                <select class="form-control" id="reportType">
                    <option value="sales">Sales Report</option>
                    <option value="inventory">Inventory Report</option>
                    <option value="customer">Customer Report</option>
                    <option value="performance">Performance Report</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Period</label>
                <select class="form-control" id="periodFilter">
                    <option value="7">Last 7 Days</option>
                    <option value="30" selected>Last 30 Days</option>
                    <option value="90">Last 3 Months</option>
                    <option value="365">Last Year</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" id="fromDate">
            </div>
            <div class="col-md-3">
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

<!-- Branch Key Metrics -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-dollar-sign fa-2x text-success mb-3"></i>
                <h4 class="card-title">$18,750</h4>
                <p class="card-text text-muted">Branch Revenue</p>
                <small class="text-success">+8.5% from last month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-2x text-primary mb-3"></i>
                <h4 class="card-title">156</h4>
                <p class="card-text text-muted">Total Orders</p>
                <small class="text-success">+12.3% from last month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-boxes fa-2x text-warning mb-3"></i>
                <h4 class="card-title">89</h4>
                <p class="card-text text-muted">Items Sold</p>
                <small class="text-success">+15.3% from last month</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-users fa-2x text-info mb-3"></i>
                <h4 class="card-title">45</h4>
                <p class="card-text text-muted">New Customers</p>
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
                <h5 class="card-title">Daily Sales Performance</h5>
            </div>
            <div class="card-body">
                <x-chart 
                    id="dailySalesChart"
                    type="line"
                    height="400px"
                    :data="[
                        'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                        'datasets' => [
                            [
                                'label' => 'This Month',
                                'data' => [4200, 4800, 5200, 4550],
                                'borderColor' => 'rgb(59, 130, 246)',
                                'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                                'tension' => 0.4
                            ],
                            [
                                'label' => 'Last Month',
                                'data' => [3800, 4200, 4500, 4100],
                                'borderColor' => 'rgb(16, 185, 129)',
                                'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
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
                <h5 class="card-title">Sales by Category</h5>
            </div>
            <div class="card-body">
                <x-chart 
                    id="categorySalesChart"
                    type="doughnut"
                    height="300px"
                    :data="[
                        'labels' => ['Sofas', 'Chairs', 'Tables', 'Accessories'],
                        'datasets' => [
                            [
                                'data' => [45, 30, 20, 5],
                                'backgroundColor' => [
                                    'rgb(59, 130, 246)',
                                    'rgb(16, 185, 129)',
                                    'rgb(245, 158, 11)',
                                    'rgb(239, 68, 68)'
                                ]
                            ]
                        ]
                    ]" />
            </div>
        </div>
    </div>
</div>

<!-- Top Products and Customer Insights -->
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
                                <td>12</td>
                                <td>$15,000</td>
                                <td><span class="text-success">+18%</span></td>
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
                                <td>8</td>
                                <td>$6,800</td>
                                <td><span class="text-success">+12%</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-warning rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Office Chair</div>
                                            <small class="text-muted">OC-004</small>
                                        </div>
                                    </div>
                                </td>
                                <td>15</td>
                                <td>$4,500</td>
                                <td><span class="text-danger">-5%</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-info rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Coffee Table</div>
                                            <small class="text-muted">COFF-005</small>
                                        </div>
                                    </div>
                                </td>
                                <td>6</td>
                                <td>$2,700</td>
                                <td><span class="text-success">+25%</span></td>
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
                <h5 class="card-title">Customer Insights</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="text-primary">45</h4>
                            <small class="text-muted">New Customers</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h4 class="text-success">78%</h4>
                            <small class="text-muted">Repeat Rate</small>
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th>Last Visit</th>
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
                                            <small class="text-muted">VIP Customer</small>
                                        </div>
                                    </div>
                                </td>
                                <td>5</td>
                                <td>$3,200</td>
                                <td>2 days ago</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="profile-avatar">JS</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Jane Smith</div>
                                            <small class="text-muted">Regular</small>
                                        </div>
                                    </div>
                                </td>
                                <td>3</td>
                                <td>$1,800</td>
                                <td>1 week ago</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="profile-avatar">MJ</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Mike Johnson</div>
                                            <small class="text-muted">New</small>
                                        </div>
                                    </div>
                                </td>
                                <td>1</td>
                                <td>$850</td>
                                <td>3 days ago</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="profile-avatar">SW</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Sarah Wilson</div>
                                            <small class="text-muted">Regular</small>
                                        </div>
                                    </div>
                                </td>
                                <td>2</td>
                                <td>$1,200</td>
                                <td>5 days ago</td>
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

