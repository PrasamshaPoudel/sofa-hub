@extends('layouts.app')

@section('title', 'Inventory Management - Sofa Hub')
@section('page-title', 'Inventory Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Inventory Management</h1>
    <p class="page-subtitle">Manage inventory across all branches</p>
</div>

<!-- Inventory Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-boxes fa-2x text-primary mb-3"></i>
                <h4 class="card-title">1,245</h4>
                <p class="card-text text-muted">Total Items</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                <h4 class="card-title">1,180</h4>
                <p class="card-text text-muted">In Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                <h4 class="card-title">45</h4>
                <p class="card-text text-muted">Low Stock</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
        <div class="card-body">
                <i class="fas fa-times-circle fa-2x text-danger mb-3"></i>
                <h4 class="card-title">20</h4>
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
                <select class="form-control" id="branchFilter">
                    <option value="">All Branches</option>
                    <option value="downtown">Downtown Branch</option>
                    <option value="mall">Mall Branch</option>
                    <option value="outlet">Outlet Branch</option>
                    <option value="airport">Airport Branch</option>
                </select>
            </div>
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
            <div class="col-md-3 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="fas fa-plus me-2"></i>Add New Item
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
                <h5 class="card-title mb-0">Inventory Items</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search items..." id="searchInput">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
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
                        <th>Branch</th>
                        <th>Stock</th>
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
                        <td>Downtown</td>
                        <td>25</td>
                        <td>$1,250</td>
                        <td><span class="badge bg-success">In Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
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
                        <td>Mall Branch</td>
                        <td>3</td>
                        <td>$850</td>
                        <td><span class="badge bg-warning">Low Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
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
                        <td>Outlet</td>
                        <td>0</td>
                        <td>$2,100</td>
                        <td><span class="badge bg-danger">Out of Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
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
                        <td>Airport</td>
                        <td>15</td>
                        <td>$300</td>
                        <td><span class="badge bg-success">In Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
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
                        <td>Suburban</td>
                        <td>8</td>
                        <td>$450</td>
                        <td><span class="badge bg-success">In Stock</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-success" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning" title="Adjust Stock">
                                    <i class="fas fa-warehouse"></i>
                                </button>
                                <button class="btn btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Item Modal -->
<x-modal id="addItemModal" title="Add New Inventory Item" size="lg">
    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="itemName" class="form-label">Item Name</label>
                    <input type="text" class="form-control" id="itemName" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="itemSku" class="form-label">SKU</label>
                    <input type="text" class="form-control" id="itemSku" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="itemCategory" class="form-label">Category</label>
                    <select class="form-control" id="itemCategory" required>
                        <option value="">Select Category</option>
                        <option value="sofa">Sofa</option>
                        <option value="chair">Chair</option>
                        <option value="table">Table</option>
                        <option value="accessory">Accessory</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="itemBranch" class="form-label">Branch</label>
                    <select class="form-control" id="itemBranch" required>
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
                    <label for="itemPrice" class="form-label">Price</label>
                    <input type="number" class="form-control" id="itemPrice" step="0.01" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="itemStock" class="form-label">Initial Stock</label>
                    <input type="number" class="form-control" id="itemStock" required>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="itemDescription" class="form-label">Description</label>
            <textarea class="form-control" id="itemDescription" rows="3"></textarea>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Add Item</button>
    </x-slot>
</x-modal>
@endsection

