@extends('layouts.app')

@section('title', 'Raw Materials - Branch Dashboard')
@section('page-title', 'Raw Materials Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Raw Materials Management</h1>
    <p class="page-subtitle">Track and manage raw materials for your branch</p>
</div>

<!-- Branch Raw Materials Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-cube fa-2x text-primary mb-3"></i>
                <h4 class="card-title">28</h4>
                <p class="card-text text-muted">Material Types</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-warehouse fa-2x text-success mb-3"></i>
                <h4 class="card-title">1,250</h4>
                <p class="card-text text-muted">Total Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                <h4 class="card-title">5</h4>
                <p class="card-text text-muted">Low Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-truck fa-2x text-info mb-3"></i>
                <h4 class="card-title">3</h4>
                <p class="card-text text-muted">Pending Orders</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters and Actions -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-4">
                <select class="form-control" id="categoryFilter">
                    <option value="">All Categories</option>
                    <option value="fabric">Fabric</option>
                    <option value="wood">Wood</option>
                    <option value="foam">Foam</option>
                    <option value="hardware">Hardware</option>
                    <option value="finishing">Finishing</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" id="searchInput" placeholder="Search materials...">
            </div>
            <div class="col-md-4 text-end">
                <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addMaterialModal">
                    <i class="fas fa-plus me-2"></i>Add Material
                </button>
                <button class="btn btn-success">
                    <i class="fas fa-shopping-cart me-2"></i>Request Stock
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Raw Materials Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Branch Raw Materials Inventory</h5>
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
                        <th>Material</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Min. Level</th>
                        <th>Unit Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-primary rounded" style="width: 50px; height: 50px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Premium Leather</div>
                                    <small class="text-muted">Code: PL-001</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-primary">Fabric</span></td>
                        <td>75 sq ft</td>
                        <td>50 sq ft</td>
                        <td>$25/sq ft</td>
                        <td><span class="badge bg-success">In Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-info" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-success rounded" style="width: 50px; height: 50px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Oak Wood</div>
                                    <small class="text-muted">Code: OW-002</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-success">Wood</span></td>
                        <td>15 pieces</td>
                        <td>30 pieces</td>
                        <td>$45/piece</td>
                        <td><span class="badge bg-warning">Low Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger" title="Request Stock">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-warning rounded" style="width: 50px; height: 50px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">High-Density Foam</div>
                                    <small class="text-muted">Code: HDF-003</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-warning">Foam</span></td>
                        <td>40 sheets</td>
                        <td>100 sheets</td>
                        <td>$15/sheet</td>
                        <td><span class="badge bg-warning">Low Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger" title="Request Stock">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-info rounded" style="width: 50px; height: 50px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Stainless Steel Screws</div>
                                    <small class="text-muted">Code: SSS-004</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-info">Hardware</span></td>
                        <td>250 pieces</td>
                        <td>200 pieces</td>
                        <td>$0.50/piece</td>
                        <td><span class="badge bg-success">In Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-info" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Stock Request Modal -->
<x-modal id="addMaterialModal" title="Request Stock" size="lg">
    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="materialSelect" class="form-label">Material</label>
                    <select class="form-control" id="materialSelect" required>
                        <option value="">Select Material</option>
                        <option value="premium-leather">Premium Leather</option>
                        <option value="oak-wood">Oak Wood</option>
                        <option value="hd-foam">High-Density Foam</option>
                        <option value="steel-screws">Stainless Steel Screws</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" class="form-control" id="quantity" min="1" required>
                </div>
            </div>
        </div>
        
        <div class="row">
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
            <div class="col-md-6">
                <div class="form-group">
                    <label for="expectedDate" class="form-label">Expected Date</label>
                    <input type="date" class="form-control" id="expectedDate" required>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" rows="3" placeholder="Any special requirements or notes..."></textarea>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Submit Request</button>
    </x-slot>
</x-modal>
@endsection

