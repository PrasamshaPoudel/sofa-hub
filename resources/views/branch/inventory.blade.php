@extends('layouts.app')

@section('title', 'Branch Inventory - Sofa Hub')
@section('page-title', 'Branch Inventory')

@section('content')
<div class="page-header">
    <h1 class="page-title">Branch Inventory</h1>
    <p class="page-subtitle">Manage inventory for your branch</p>
</div>

<!-- Branch Inventory Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-boxes fa-2x text-primary mb-3"></i>
                <h4 class="card-title">156</h4>
                <p class="card-text text-muted">Total Items</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                <h4 class="card-title">148</h4>
                <p class="card-text text-muted">In Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                <h4 class="card-title">8</h4>
                <p class="card-text text-muted">Low Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-times-circle fa-2x text-danger mb-3"></i>
                <h4 class="card-title">0</h4>
                <p class="card-text text-muted">Out of Stock</p>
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
                    <option value="sofa">Sofas</option>
                    <option value="chair">Chairs</option>
                    <option value="table">Tables</option>
                    <option value="accessory">Accessories</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-control" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="in-stock">In Stock</option>
                    <option value="low-stock">Low Stock</option>
                    <option value="out-of-stock">Out of Stock</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control" id="searchInput" placeholder="Search items...">
            </div>
            <div class="col-md-3 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                    <i class="fas fa-warehouse me-2"></i>Adjust Stock
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Inventory Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">Branch Inventory Items</h5>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-success me-2">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <button class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Item
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Min. Stock</th>
                        <th>Price</th>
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
                                    <div class="fw-semibold">Modern Sofa Set</div>
                                    <small class="text-muted">3-Seater with Ottoman</small>
                                </div>
                            </div>
                        </td>
                        <td>SOFA-001</td>
                        <td><span class="badge bg-primary">Sofa</span></td>
                        <td>25</td>
                        <td>10</td>
                        <td>$1,250</td>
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
                                    <div class="fw-semibold">Leather Recliner</div>
                                    <small class="text-muted">Single Seater with Footrest</small>
                                </div>
                            </div>
                        </td>
                        <td>RECL-002</td>
                        <td><span class="badge bg-success">Chair</span></td>
                        <td>3</td>
                        <td>10</td>
                        <td>$850</td>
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
                                    <div class="fw-semibold">Sectional Sofa</div>
                                    <small class="text-muted">L-Shaped 5-Piece Set</small>
                                </div>
                            </div>
                        </td>
                        <td>SECT-003</td>
                        <td><span class="badge bg-primary">Sofa</span></td>
                        <td>15</td>
                        <td>8</td>
                        <td>$2,100</td>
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
                                    <div class="bg-danger rounded" style="width: 50px; height: 50px;"></div>
                                </div>
                                <div>
                                    <div class="fw-semibold">Office Chair</div>
                                    <small class="text-muted">Ergonomic with Lumbar Support</small>
                                </div>
                            </div>
                        </td>
                        <td>OFFC-004</td>
                        <td><span class="badge bg-success">Chair</span></td>
                        <td>1</td>
                        <td>5</td>
                        <td>$300</td>
                        <td><span class="badge bg-danger">Low Stock</span></td>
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
                                    <div class="fw-semibold">Coffee Table</div>
                                    <small class="text-muted">Glass Top with Wooden Base</small>
                                </div>
                            </div>
                        </td>
                        <td>COFF-005</td>
                        <td><span class="badge bg-warning">Table</span></td>
                        <td>4</td>
                        <td>8</td>
                        <td>$450</td>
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
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Adjust Stock Modal -->
<x-modal id="adjustStockModal" title="Adjust Stock" size="md">
    <form>
        <div class="form-group">
            <label for="productSelect" class="form-label">Select Product</label>
            <select class="form-control" id="productSelect" required>
                <option value="">Choose a product...</option>
                <option value="sofa-001">Modern Sofa Set (SOFA-001)</option>
                <option value="recl-002">Leather Recliner (RECL-002)</option>
                <option value="sect-003">Sectional Sofa (SECT-003)</option>
                <option value="offc-004">Office Chair (OFFC-004)</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="adjustmentType" class="form-label">Adjustment Type</label>
            <select class="form-control" id="adjustmentType" required>
                <option value="">Select type...</option>
                <option value="add">Add Stock</option>
                <option value="remove">Remove Stock</option>
                <option value="set">Set Stock Level</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" class="form-control" id="quantity" min="1" required>
        </div>
        
        <div class="form-group">
            <label for="reason" class="form-label">Reason</label>
            <select class="form-control" id="reason" required>
                <option value="">Select reason...</option>
                <option value="delivery">New Delivery</option>
                <option value="sale">Sale/Order</option>
                <option value="damage">Damaged Item</option>
                <option value="return">Customer Return</option>
                <option value="transfer">Transfer to/from Branch</option>
                <option value="other">Other</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" rows="3" placeholder="Additional notes..."></textarea>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Adjust Stock</button>
    </x-slot>
</x-modal>
@endsection

