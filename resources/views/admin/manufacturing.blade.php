@extends('layouts.app')

@section('title', 'Manufacturing Records - Sofa Hub')
@section('page-title', 'Manufacturing Records')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manufacturing Records</h1>
    <p class="page-subtitle">Track production processes and manufacturing activities across all branches</p>
</div>

<!-- Manufacturing Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-industry fa-2x text-primary mb-3"></i>
                <h4 class="card-title">28</h4>
                <p class="card-text text-muted">Active Orders</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                <h4 class="card-title">156</h4>
                <p class="card-text text-muted">Completed Today</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                <h4 class="card-title">12</h4>
                <p class="card-text text-muted">In Progress</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                <h4 class="card-title">3</h4>
                <p class="card-text text-muted">Delayed</p>
            </div>
        </div>
    </div>
</div>

<!-- Production Overview Chart -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Production Overview (Last 7 Days)</h5>
            </div>
            <div class="card-body">
                <canvas id="productionChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Production Status</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Completed</span>
                    <span class="badge bg-success">75%</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 75%"></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>In Progress</span>
                    <span class="badge bg-warning">20%</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-warning" style="width: 20%"></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Pending</span>
                    <span class="badge bg-info">5%</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-info" style="width: 5%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters and Actions -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-3">
                <select class="form-control" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="in-progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="delayed">Delayed</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-control" id="productFilter">
                    <option value="">All Products</option>
                    <option value="sofa-3-seater">3-Seater Sofa</option>
                    <option value="sofa-2-seater">2-Seater Sofa</option>
                    <option value="recliner">Recliner</option>
                    <option value="sectional">Sectional</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" id="dateFilter">
            </div>
            <div class="col-md-3 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductionModal">
                    <i class="fas fa-plus me-2"></i>Start Production
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Manufacturing Records Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Manufacturing Records</h5>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-success me-2">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <button class="btn btn-info">
                    <i class="fas fa-sync me-2"></i>Refresh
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
                        <th>Product</th>
                        <th>Branch</th>
                        <th>Start Date</th>
                        <th>Expected Completion</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>#MFG-001</strong></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-primary rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">3-Seater Sofa</div>
                                    <small class="text-muted">Model: Classic-3S</small>
                                </div>
                            </div>
                        </td>
                        <td>Downtown Branch</td>
                        <td>2024-01-15</td>
                        <td>2024-01-20</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="progress me-2" style="width: 100px; height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 85%"></div>
                                </div>
                                <span class="text-muted">85%</span>
                            </div>
                        </td>
                        <td><span class="badge bg-success">In Progress</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Update Progress">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Track">
                                    <i class="fas fa-map-marker-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#MFG-002</strong></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-success rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Recliner Chair</div>
                                    <small class="text-muted">Model: Comfort-RC</small>
                                </div>
                            </div>
                        </td>
                        <td>Mall Branch</td>
                        <td>2024-01-14</td>
                        <td>2024-01-18</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="progress me-2" style="width: 100px; height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 100%"></div>
                                </div>
                                <span class="text-muted">100%</span>
                            </div>
                        </td>
                        <td><span class="badge bg-success">Completed</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-success" title="Quality Check">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                                <button class="btn btn-info" title="Dispatch">
                                    <i class="fas fa-truck"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#MFG-003</strong></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-warning rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Sectional Sofa</div>
                                    <small class="text-muted">Model: Modern-SS</small>
                                </div>
                            </div>
                        </td>
                        <td>Outlet Branch</td>
                        <td>2024-01-16</td>
                        <td>2024-01-22</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="progress me-2" style="width: 100px; height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 45%"></div>
                                </div>
                                <span class="text-muted">45%</span>
                            </div>
                        </td>
                        <td><span class="badge bg-warning">In Progress</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Update Progress">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-info" title="Track">
                                    <i class="fas fa-map-marker-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#MFG-004</strong></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-danger rounded" style="width: 40px; height: 40px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">2-Seater Sofa</div>
                                    <small class="text-muted">Model: Compact-2S</small>
                                </div>
                            </div>
                        </td>
                        <td>Airport Branch</td>
                        <td>2024-01-10</td>
                        <td>2024-01-15</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="progress me-2" style="width: 100px; height: 6px;">
                                    <div class="progress-bar bg-danger" style="width: 60%"></div>
                                </div>
                                <span class="text-muted">60%</span>
                            </div>
                        </td>
                        <td><span class="badge bg-danger">Delayed</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Update Progress">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger" title="Escalate">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Start Production Modal -->
<x-modal id="addProductionModal" title="Start New Production" size="lg">
    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="productSelect" class="form-label">Product</label>
                    <select class="form-control" id="productSelect" required>
                        <option value="">Select Product</option>
                        <option value="sofa-3-seater">3-Seater Sofa</option>
                        <option value="sofa-2-seater">2-Seater Sofa</option>
                        <option value="recliner">Recliner Chair</option>
                        <option value="sectional">Sectional Sofa</option>
                    </select>
                </div>
            </div>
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
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" class="form-control" id="quantity" min="1" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="priority" class="form-label">Priority</label>
                    <select class="form-control" id="priority" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="startDate" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="startDate" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="expectedCompletion" class="form-label">Expected Completion</label>
                    <input type="date" class="form-control" id="expectedCompletion" required>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" rows="3" placeholder="Any special instructions or notes..."></textarea>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Start Production</button>
    </x-slot>
</x-modal>
@endsection

@push('scripts')
<script>
// Production Chart
const productionCtx = document.getElementById('productionChart').getContext('2d');
new Chart(productionCtx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Completed',
            data: [12, 19, 15, 25, 22, 18, 24],
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.4
        }, {
            label: 'In Progress',
            data: [8, 12, 10, 15, 18, 14, 16],
            borderColor: '#ffc107',
            backgroundColor: 'rgba(255, 193, 7, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush

