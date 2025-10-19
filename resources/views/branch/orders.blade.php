@extends('layouts.app')

@section('title', 'Branch Orders - Sofa Hub')
@section('page-title', 'Branch Orders')

@section('content')
<div class="page-header">
    <h1 class="page-title">Branch Orders</h1>
    <p class="page-subtitle">Manage orders for your branch</p>
</div>

<!-- Branch Order Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-2x text-primary mb-3"></i>
                <h4 class="card-title">23</h4>
                <p class="card-text text-muted">Orders Today</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                <h4 class="card-title">5</h4>
                <p class="card-text text-muted">Pending</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-truck fa-2x text-info mb-3"></i>
                <h4 class="card-title">8</h4>
                <p class="card-text text-muted">In Progress</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                <h4 class="card-title">10</h4>
                <p class="card-text text-muted">Completed</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters and Actions -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2">
                <select class="form-control" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" id="dateFrom" placeholder="From Date">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" id="dateTo" placeholder="To Date">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" id="orderSearch" placeholder="Search orders...">
            </div>
            <div class="col-md-3 text-end">
                <button class="btn btn-primary me-2">
                    <i class="fas fa-filter me-2"></i>Apply Filters
                </button>
                <button class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>New Order
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Branch Orders</h5>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-info me-2">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <button class="btn btn-warning">
                    <i class="fas fa-print me-2"></i>Print
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>#1234</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">John Doe</div>
                                <small class="text-muted">john@example.com</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary">3 Items</span>
                        </td>
                        <td><strong>$1,250</strong></td>
                        <td><span class="badge bg-success">Delivered</span></td>
                        <td>2024-01-15</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Print Invoice">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#1235</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Jane Smith</div>
                                <small class="text-muted">jane@example.com</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary">1 Item</span>
                        </td>
                        <td><strong>$850</strong></td>
                        <td><span class="badge bg-warning">Processing</span></td>
                        <td>2024-01-15</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Print Invoice">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#1236</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Mike Johnson</div>
                                <small class="text-muted">mike@example.com</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary">2 Items</span>
                        </td>
                        <td><strong>$2,100</strong></td>
                        <td><span class="badge bg-info">Shipped</span></td>
                        <td>2024-01-14</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Print Invoice">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#1237</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Sarah Wilson</div>
                                <small class="text-muted">sarah@example.com</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary">1 Item</span>
                        </td>
                        <td><strong>$650</strong></td>
                        <td><span class="badge bg-danger">Cancelled</span></td>
                        <td>2024-01-14</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Print Invoice">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#1238</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">David Lee</div>
                                <small class="text-muted">david@example.com</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary">4 Items</span>
                        </td>
                        <td><strong>$3,200</strong></td>
                        <td><span class="badge bg-warning">Processing</span></td>
                        <td>2024-01-13</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Print Invoice">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<x-modal id="orderDetailsModal" title="Order Details" size="xl">
    <div class="row">
        <div class="col-md-6">
            <h6 class="fw-semibold">Customer Information</h6>
            <div class="card">
                <div class="card-body">
                    <p><strong>Name:</strong> John Doe</p>
                    <p><strong>Email:</strong> john@example.com</p>
                    <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                    <p><strong>Address:</strong> 123 Main St, Downtown, City, State 12345</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h6 class="fw-semibold">Order Information</h6>
            <div class="card">
                <div class="card-body">
                    <p><strong>Order ID:</strong> #1234</p>
                    <p><strong>Date:</strong> January 15, 2024</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Delivered</span></p>
                    <p><strong>Branch:</strong> Mall Branch</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <h6 class="fw-semibold">Order Items</h6>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Modern Sofa Set</td>
                        <td>1</td>
                        <td>$1,000</td>
                        <td>$1,000</td>
                    </tr>
                    <tr>
                        <td>Leather Recliner</td>
                        <td>1</td>
                        <td>$850</td>
                        <td>$850</td>
                    </tr>
                    <tr>
                        <td>Shipping</td>
                        <td>1</td>
                        <td>$50</td>
                        <td>$50</td>
                    </tr>
                    <tr class="table-active">
                        <td colspan="3"><strong>Total</strong></td>
                        <td><strong>$1,900</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-4">
        <h6 class="fw-semibold">Order Actions</h6>
        <div class="d-flex gap-2">
            <button class="btn btn-success">
                <i class="fas fa-check me-2"></i>Mark as Delivered
            </button>
            <button class="btn btn-warning">
                <i class="fas fa-truck me-2"></i>Update Status
            </button>
            <button class="btn btn-info">
                <i class="fas fa-print me-2"></i>Print Invoice
            </button>
            <button class="btn btn-primary">
                <i class="fas fa-envelope me-2"></i>Email Customer
            </button>
        </div>
    </div>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save Changes</button>
    </x-slot>
</x-modal>
@endsection

