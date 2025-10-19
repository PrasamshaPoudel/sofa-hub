@extends('layouts.app')

@section('title', 'Raw Materials Management - Sofa Hub')
@section('page-title', 'Raw Materials Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Raw Materials Management</h1>
    <p class="page-subtitle">Track and manage raw materials across all branches</p>
</div>

<!-- Raw Materials Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-cube fa-2x text-primary mb-3"></i>
                <h4 class="card-title">45</h4>
                <p class="card-text text-muted">Material Types</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-warehouse fa-2x text-success mb-3"></i>
                <h4 class="card-title">2,450</h4>
                <p class="card-text text-muted">Total Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                <h4 class="card-title">12</h4>
                <p class="card-text text-muted">Low Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-truck fa-2x text-info mb-3"></i>
                <h4 class="card-title">8</h4>
                <p class="card-text text-muted">Pending Orders</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters and Actions -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-3">
                <select class="form-control" id="categoryFilter">
                    <option value="">All Categories</option>
                    <option value="fabric">Fabric</option>
                    <option value="wood">Wood</option>
                    <option value="foam">Foam</option>
                    <option value="hardware">Hardware</option>
                    <option value="finishing">Finishing</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-control" id="branchFilter">
                    <option value="">All Branches</option>
                    <option value="downtown">Downtown</option>
                    <option value="mall">Mall Branch</option>
                    <option value="outlet">Outlet</option>
                    <option value="airport">Airport</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" id="searchInput" placeholder="Search materials...">
            </div>
            <div class="col-md-3 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMaterialModal">
                    <i class="fas fa-plus me-2"></i>Add Material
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
                <h5 class="card-title mb-0">Raw Materials Inventory</h5>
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
                        <th>Supplier</th>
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
                        <td>Leather Works Ltd.</td>
                        <td>150 sq ft</td>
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
                        <td>Timber Supply Co.</td>
                        <td>25 pieces</td>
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
                                    <div class="bg-warning rounded" style="width: 50px; height: 50px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">High-Density Foam</div>
                                    <small class="text-muted">Code: HDF-003</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-warning">Foam</span></td>
                        <td>Foam Solutions Inc.</td>
                        <td>80 sheets</td>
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
                                    <div class="bg-info rounded" style="width: 50px; height: 50px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Stainless Steel Screws</div>
                                    <small class="text-muted">Code: SSS-004</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-info">Hardware</span></td>
                        <td>Hardware Plus</td>
                        <td>500 pieces</td>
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

<!-- Add Material Modal -->
<x-modal id="addMaterialModal" title="Add Raw Material" size="lg">
    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="materialName" class="form-label">Material Name</label>
                    <input type="text" class="form-control" id="materialName" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="materialCode" class="form-label">Material Code</label>
                    <input type="text" class="form-control" id="materialCode" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="materialCategory" class="form-label">Category</label>
                    <select class="form-control" id="materialCategory" required>
                        <option value="">Select Category</option>
                        <option value="fabric">Fabric</option>
                        <option value="wood">Wood</option>
                        <option value="foam">Foam</option>
                        <option value="hardware">Hardware</option>
                        <option value="finishing">Finishing</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="supplier" class="form-label">Supplier</label>
                    <input type="text" class="form-control" id="supplier" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="currentStock" class="form-label">Current Stock</label>
                    <input type="number" class="form-control" id="currentStock" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="minLevel" class="form-label">Minimum Level</label>
                    <input type="number" class="form-control" id="minLevel" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="unitPrice" class="form-label">Unit Price</label>
                    <input type="number" class="form-control" id="unitPrice" step="0.01" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="unit" class="form-label">Unit</label>
                    <select class="form-control" id="unit" required>
                        <option value="">Select Unit</option>
                        <option value="sq ft">Square Feet</option>
                        <option value="pieces">Pieces</option>
                        <option value="sheets">Sheets</option>
                        <option value="kg">Kilograms</option>
                        <option value="meters">Meters</option>
                    </select>
                </div>
            </div>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Add Material</button>
    </x-slot>
</x-modal>
@endsection

