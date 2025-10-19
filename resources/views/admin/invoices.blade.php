@extends('layouts.app')

@section('title', 'Invoice Management - Sofa Hub')
@section('page-title', 'Invoice Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Invoice Management</h1>
    <p class="page-subtitle">Generate, manage, and track invoices across all branches</p>
</div>

<!-- Invoice Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-file-invoice fa-2x text-primary mb-3"></i>
                <h4 class="card-title">156</h4>
                <p class="card-text text-muted">Total Invoices</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-dollar-sign fa-2x text-success mb-3"></i>
                <h4 class="card-title">$125,430</h4>
                <p class="card-text text-muted">Total Revenue</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                <h4 class="card-title">23</h4>
                <p class="card-text text-muted">Pending Payment</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                <h4 class="card-title">8</h4>
                <p class="card-text text-muted">Overdue</p>
            </div>
        </div>
    </div>
</div>

<!-- Revenue Overview -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Revenue Overview (Last 6 Months)</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Payment Status</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Paid</span>
                    <span class="badge bg-success">125</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 80%"></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Pending</span>
                    <span class="badge bg-warning">23</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-warning" style="width: 15%"></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Overdue</span>
                    <span class="badge bg-danger">8</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-danger" style="width: 5%"></div>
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
                    <option value="draft">Draft</option>
                    <option value="sent">Sent</option>
                    <option value="paid">Paid</option>
                    <option value="overdue">Overdue</option>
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
                <input type="date" class="form-control" id="dateFrom" placeholder="From Date">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" id="dateTo" placeholder="To Date">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" id="searchInput" placeholder="Search invoices...">
            </div>
            <div class="col-md-2 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newInvoiceModal">
                    <i class="fas fa-plus me-2"></i>New Invoice
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Invoices Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Invoices</h5>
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
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Order ID</th>
                        <th>Branch</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>#INV-001</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">John Smith</div>
                                <small class="text-muted">john@email.com</small>
                            </div>
                        </td>
                        <td><span class="badge bg-info">#SO-001</span></td>
                        <td>Downtown Branch</td>
                        <td>2024-01-15</td>
                        <td>2024-01-30</td>
                        <td><strong>$1,250.00</strong></td>
                        <td><span class="badge bg-success">Paid</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Invoice">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-success" title="Download PDF">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="btn btn-info" title="Send Email">
                                    <i class="fas fa-envelope"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#INV-002</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Sarah Johnson</div>
                                <small class="text-muted">sarah@email.com</small>
                            </div>
                        </td>
                        <td><span class="badge bg-info">#SO-002</span></td>
                        <td>Mall Branch</td>
                        <td>2024-01-14</td>
                        <td>2024-01-29</td>
                        <td><strong>$1,800.00</strong></td>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Invoice">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-success" title="Download PDF">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="btn btn-info" title="Send Reminder">
                                    <i class="fas fa-bell"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#INV-003</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Mike Wilson</div>
                                <small class="text-muted">mike@email.com</small>
                            </div>
                        </td>
                        <td><span class="badge bg-info">#SO-003</span></td>
                        <td>Outlet Branch</td>
                        <td>2024-01-10</td>
                        <td>2024-01-25</td>
                        <td><strong>$2,500.00</strong></td>
                        <td><span class="badge bg-danger">Overdue</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Invoice">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-success" title="Download PDF">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="btn btn-danger" title="Send Overdue Notice">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>#INV-004</strong></td>
                        <td>
                            <div>
                                <div class="fw-semibold">Emily Davis</div>
                                <small class="text-muted">emily@email.com</small>
                            </div>
                        </td>
                        <td><span class="badge bg-info">#SO-004</span></td>
                        <td>Airport Branch</td>
                        <td>2024-01-16</td>
                        <td>2024-01-31</td>
                        <td><strong>$850.00</strong></td>
                        <td><span class="badge bg-info">Draft</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Invoice">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success" title="Send">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Recent Invoice Activity</h5>
    </div>
    <div class="card-body">
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-marker bg-success"></div>
                <div class="timeline-content">
                    <h6 class="timeline-title">Invoice #INV-001 Paid</h6>
                    <p class="timeline-text">Payment received from John Smith for $1,250.00</p>
                    <small class="text-muted">2 hours ago</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-marker bg-warning"></div>
                <div class="timeline-content">
                    <h6 class="timeline-title">Invoice #INV-002 Sent</h6>
                    <p class="timeline-text">Invoice sent to Sarah Johnson via email</p>
                    <small class="text-muted">4 hours ago</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-marker bg-danger"></div>
                <div class="timeline-content">
                    <h6 class="timeline-title">Invoice #INV-003 Overdue</h6>
                    <p class="timeline-text">Payment overdue for Mike Wilson - $2,500.00</p>
                    <small class="text-muted">1 day ago</small>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-marker bg-info"></div>
                <div class="timeline-content">
                    <h6 class="timeline-title">Invoice #INV-004 Created</h6>
                    <p class="timeline-text">New invoice created for Emily Davis</p>
                    <small class="text-muted">2 days ago</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Invoice Modal -->
<x-modal id="newInvoiceModal" title="Create New Invoice" size="lg">
    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="customerSelect" class="form-label">Customer</label>
                    <select class="form-control" id="customerSelect" required>
                        <option value="">Select Customer</option>
                        <option value="john">John Smith - john@email.com</option>
                        <option value="sarah">Sarah Johnson - sarah@email.com</option>
                        <option value="mike">Mike Wilson - mike@email.com</option>
                        <option value="emily">Emily Davis - emily@email.com</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="orderSelect" class="form-label">Order</label>
                    <select class="form-control" id="orderSelect" required>
                        <option value="">Select Order</option>
                        <option value="so-001">#SO-001 - 3-Seater Sofa - $1,250</option>
                        <option value="so-002">#SO-002 - Recliner Chair - $1,800</option>
                        <option value="so-003">#SO-003 - Sectional Sofa - $2,500</option>
                        <option value="so-004">#SO-004 - 2-Seater Sofa - $850</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="issueDate" class="form-label">Issue Date</label>
                    <input type="date" class="form-control" id="issueDate" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="dueDate" class="form-label">Due Date</label>
                    <input type="date" class="form-control" id="dueDate" required>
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
                    <label for="paymentTerms" class="form-label">Payment Terms</label>
                    <select class="form-control" id="paymentTerms" required>
                        <option value="net15">Net 15 Days</option>
                        <option value="net30" selected>Net 30 Days</option>
                        <option value="net45">Net 45 Days</option>
                        <option value="due_on_receipt">Due on Receipt</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" rows="3" placeholder="Additional notes for the invoice..."></textarea>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Create Invoice</button>
    </x-slot>
</x-modal>
@endsection

@push('scripts')
<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
        datasets: [{
            label: 'Revenue ($)',
            data: [18000, 22000, 25000, 28000, 32000, 35000],
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.4,
            fill: true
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

