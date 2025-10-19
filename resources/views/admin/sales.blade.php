@extends('layouts.app')

@section('title', 'Sales & Dispatch Management - Sofa Hub')
@section('page-title', 'Sales & Dispatch Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Sales & Dispatch Management</h1>
    <p class="page-subtitle">Manage sales orders and dispatch operations across all branches</p>
</div>

<!-- Sales Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-shopping-cart fa-2x text-primary mb-3"></i>
                <h4 class="card-title">$45,230</h4>
                <p class="card-text text-muted">Today's Sales</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-truck fa-2x text-success mb-3"></i>
                <h4 class="card-title">28</h4>
                <p class="card-text text-muted">Dispatched Today</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                <h4 class="card-title">15</h4>
                <p class="card-text text-muted">Pending Dispatch</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-undo fa-2x text-danger mb-3"></i>
                <h4 class="card-title">3</h4>
                <p class="card-text text-muted">Returns</p>
            </div>
        </div>
    </div>
</div>

<!-- Sales Overview -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Sales Performance (Last 30 Days)</h5>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Top Selling Products</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-semibold">3-Seater Sofa</div>
                        <small class="text-muted">Classic Series</small>
                    </div>
                    <span class="badge bg-primary">45 units</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-semibold">Recliner Chair</div>
                        <small class="text-muted">Comfort Series</small>
                    </div>
                    <span class="badge bg-success">32 units</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-semibold">Sectional Sofa</div>
                        <small class="text-muted">Modern Series</small>
                    </div>
                    <span class="badge bg-warning">28 units</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">2-Seater Sofa</div>
                        <small class="text-muted">Compact Series</small>
                    </div>
                    <span class="badge bg-info">22 units</span>
                </div>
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
                    <option value="confirmed">Confirmed</option>
                    <option value="processing">Processing</option>
                    <option value="dispatched">Dispatched</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control" id="branchFilter">
                    <option value="">All Branches</option>
                    <option value="downtown">Downtown</option>
                    <option value="mall">Mall Branch</option>
                    <option value="outlet">Outlet</option>
                    <option value="airport">Airport</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" id="dateFilter">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" id="searchInput" placeholder="Search orders...">
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#newOrderModal">
                    <i class="fas fa-plus me-2"></i>New Order
                </button>
                <button class="btn btn-success">
                    <i class="fas fa-download me-2"></i>Export
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Sales Orders Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Sales Orders</h5>
            </div>
            <div class="col-md-6 text-end">
                <div class="btn-group">
                    <button class="btn btn-outline-primary active">All Orders</button>
                    <button class="btn btn-outline-primary">Pending</button>
                    <button class="btn btn-outline-primary">Dispatched</button>
                </div>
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
                        <th>Product</th>
                        <th>Branch</th>
                        <th>Order Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>#SO-001</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">John Smith</div>
                                <small class="text-muted">john@email.com</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-primary rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">3-Seater Sofa</div>
                                    <small class="text-muted">Qty: 1</small>
                                </div>
                            </div>
                        </td>
                        <td>Downtown Branch</td>
                        <td>2024-01-15</td>
                        <td><strong>$1,250.00</strong></td>
                        <td><span class="badge bg-success">Dispatched</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-info" title="Track Order">
                                    <i class="fas fa-map-marker-alt"></i>
                                </button>
                                <button class="btn btn-success" title="Generate Invoice">
                                    <i class="fas fa-file-invoice"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#SO-002</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Sarah Johnson</div>
                                <small class="text-muted">sarah@email.com</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-success rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Recliner Chair</div>
                                    <small class="text-muted">Qty: 2</small>
                                </div>
                            </div>
                        </td>
                        <td>Mall Branch</td>
                        <td>2024-01-14</td>
                        <td><strong>$1,800.00</strong></td>
                        <td><span class="badge bg-warning">Processing</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Update Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Dispatch">
                                    <i class="fas fa-truck"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#SO-003</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Mike Wilson</div>
                                <small class="text-muted">mike@email.com</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-warning rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Sectional Sofa</div>
                                    <small class="text-muted">Qty: 1</small>
                                </div>
                            </div>
                        </td>
                        <td>Outlet Branch</td>
                        <td>2024-01-16</td>
                        <td><strong>$2,500.00</strong></td>
                        <td><span class="badge bg-info">Confirmed</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Update Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success" title="Process">
                                    <i class="fas fa-cog"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#SO-004</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Emily Davis</div>
                                <small class="text-muted">emily@email.com</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-danger rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">2-Seater Sofa</div>
                                    <small class="text-muted">Qty: 1</small>
                                </div>
                            </div>
                        </td>
                        <td>Airport Branch</td>
                        <td>2024-01-13</td>
                        <td><strong>$850.00</strong></td>
                        <td><span class="badge bg-danger">Cancelled</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-secondary" title="Refund">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Dispatch Management -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Dispatch Management</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Ready for Dispatch</h6>
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>#SO-001</strong> - 3-Seater Sofa
                            <br><small class="text-muted">John Smith - Downtown Branch</small>
                        </div>
                        <button class="btn btn-success btn-sm">Dispatch</button>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>#SO-005</strong> - Recliner Chair
                            <br><small class="text-muted">Lisa Brown - Mall Branch</small>
                        </div>
                        <button class="btn btn-success btn-sm">Dispatch</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h6>Out for Delivery</h6>
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>#SO-006</strong> - Sectional Sofa
                            <br><small class="text-muted">Tom Wilson - Outlet Branch</small>
                        </div>
                        <span class="badge bg-info">In Transit</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>#SO-007</strong> - 2-Seater Sofa
                            <br><small class="text-muted">Anna Lee - Airport Branch</small>
                        </div>
                        <span class="badge bg-warning">Delayed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Order Modal -->
<x-modal id="newOrderModal" title="Create New Order" size="lg">
    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="customerName" class="form-label">Customer Name</label>
                    <input type="text" class="form-control" id="customerName" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="customerEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="customerEmail" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="productSelect" class="form-label">Product</label>
                    <select class="form-control" id="productSelect" required>
                        <option value="">Select Product</option>
                        <option value="sofa-3-seater">3-Seater Sofa - $1,250</option>
                        <option value="sofa-2-seater">2-Seater Sofa - $850</option>
                        <option value="recliner">Recliner Chair - $900</option>
                        <option value="sectional">Sectional Sofa - $2,500</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" class="form-control" id="quantity" min="1" value="1" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="branchSelect" class="form-label">Branch</label>
                    <select class="form-control" id="branchSelect" required>
                        <option value="">Select Branch</option>
                        <option value="downtown">Downtown Branch</option>
                        <option value="mall">Mall Branch</option>
                        <option value="outlet">Outlet Branch</option>
                        <option value="airport">Airport Branch</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="deliveryDate" class="form-label">Delivery Date</label>
                    <input type="date" class="form-control" id="deliveryDate" required>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="deliveryAddress" class="form-label">Delivery Address</label>
            <textarea class="form-control" id="deliveryAddress" rows="3" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" rows="2" placeholder="Any special instructions..."></textarea>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Create Order</button>
    </x-slot>
</x-modal>
@endsection

@push('scripts')
<script>
// Sales Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'bar',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{
            label: 'Sales ($)',
            data: [12000, 19000, 15000, 25000],
            backgroundColor: 'rgba(52, 152, 219, 0.8)',
            borderColor: 'rgba(52, 152, 219, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>
@endpush

