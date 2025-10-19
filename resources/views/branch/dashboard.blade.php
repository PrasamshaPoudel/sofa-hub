@extends('layouts.app')

@section('title', 'Branch Dashboard - Sofa Hub')
@section('page-title', 'Branch Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Branch Dashboard</h1>
    <p class="page-subtitle">Welcome back, Branch Manager! Here's your branch overview.</p>
</div>

<!-- Branch Stats -->
<div class="stats-grid">
    <x-stats-card 
        title="Branch Revenue" 
        value="$18,750" 
        change="8.5" 
        change-type="positive"
        icon="fas fa-dollar-sign"
        color="success" />
    
    <x-stats-card 
        title="Orders Today" 
        value="23" 
        change="12.3" 
        change-type="positive"
        icon="fas fa-shopping-cart"
        color="primary" />
    
    <x-stats-card 
        title="Inventory Items" 
        value="156" 
        change="-2.1" 
        change-type="negative"
        icon="fas fa-boxes"
        color="warning" />
    
    <x-stats-card 
        title="Low Stock Items" 
        value="8" 
        change="3" 
        change-type="positive"
        icon="fas fa-exclamation-triangle"
        color="danger" />
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Daily Sales Trend</h5>
            </div>
            <div class="card-body">
                <x-chart 
                    id="dailySalesChart"
                    type="line"
                    height="350px"
                    :data="[
                        'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        'datasets' => [
                            [
                                'label' => 'Sales',
                                'data' => [1200, 1500, 1800, 2200, 1900, 2500, 2100],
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
                <h5 class="card-title">Product Categories</h5>
            </div>
            <div class="card-body">
                <x-chart 
                    id="categoryChart"
                    type="doughnut"
                    height="300px"
                    :data="[
                        'labels' => ['Sofas', 'Chairs', 'Tables', 'Accessories'],
                        'datasets' => [
                            [
                                'data' => [45, 25, 20, 10],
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

<!-- Recent Orders and Low Stock Items -->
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
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#1234</td>
                                <td>John Doe</td>
                                <td>$1,250</td>
                                <td><span class="badge bg-success">Completed</span></td>
                                <td>2 hours ago</td>
                            </tr>
                            <tr>
                                <td>#1235</td>
                                <td>Jane Smith</td>
                                <td>$850</td>
                                <td><span class="badge bg-warning">Processing</span></td>
                                <td>4 hours ago</td>
                            </tr>
                            <tr>
                                <td>#1236</td>
                                <td>Mike Johnson</td>
                                <td>$2,100</td>
                                <td><span class="badge bg-primary">New</span></td>
                                <td>6 hours ago</td>
                            </tr>
                            <tr>
                                <td>#1237</td>
                                <td>Sarah Wilson</td>
                                <td>$650</td>
                                <td><span class="badge bg-info">Shipped</span></td>
                                <td>1 day ago</td>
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
                <h5 class="card-title">Low Stock Alert</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Current Stock</th>
                                <th>Min. Required</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-warning rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Leather Recliner</div>
                                            <small class="text-muted">LR-002</small>
                                        </div>
                                    </div>
                                </td>
                                <td>3</td>
                                <td>10</td>
                                <td><button class="btn btn-warning btn-sm">Reorder</button></td>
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
                                <td>1</td>
                                <td>5</td>
                                <td><button class="btn btn-danger btn-sm">Urgent</button></td>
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
                                <td>4</td>
                                <td>8</td>
                                <td><button class="btn btn-warning btn-sm">Reorder</button></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <div class="bg-success rounded" style="width: 40px; height: 40px;"></div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Side Table</div>
                                            <small class="text-muted">SIDE-006</small>
                                        </div>
                                    </div>
                                </td>
                                <td>6</td>
                                <td>10</td>
                                <td><button class="btn btn-warning btn-sm">Reorder</button></td>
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
                        <a href="{{ route('branch.raw-materials') }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-cube me-2"></i>
                            Raw Materials
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('branch.manufacturing') }}" class="btn btn-secondary btn-lg w-100">
                            <i class="fas fa-industry me-2"></i>
                            Manufacturing
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('branch.inventory') }}" class="btn btn-info btn-lg w-100">
                            <i class="fas fa-boxes me-2"></i>
                            Stock Management
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('branch.sales') }}" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Sales & Dispatch
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('branch.invoices') }}" class="btn btn-warning btn-lg w-100">
                            <i class="fas fa-file-invoice me-2"></i>
                            Invoices
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('branch.reports') }}" class="btn btn-dark btn-lg w-100">
                            <i class="fas fa-chart-bar me-2"></i>
                            Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
