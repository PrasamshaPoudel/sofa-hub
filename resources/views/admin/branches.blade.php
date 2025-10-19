@extends('layouts.app')

@section('title', 'Branches Management - Sofa Hub')
@section('page-title', 'Branches Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">Branches Management</h1>
    <p class="page-subtitle">Manage all 11 branches across different locations</p>
</div>

<!-- Branch Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-building fa-2x text-primary mb-3"></i>
                <h4 class="card-title">11</h4>
                <p class="card-text text-muted">Total Branches</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                <h4 class="card-title">10</h4>
                <p class="card-text text-muted">Active Branches</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-users fa-2x text-warning mb-3"></i>
                <h4 class="card-title">89</h4>
                <p class="card-text text-muted">Total Employees</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-dollar-sign fa-2x text-danger mb-3"></i>
                <h4 class="card-title">$125K</h4>
                <p class="card-text text-muted">Total Revenue</p>
            </div>
        </div>
    </div>
</div>

<!-- Branches Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title mb-0">All Branches</h5>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBranchModal">
                    <i class="fas fa-plus me-2"></i>Add New Branch
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <x-data-table 
            id="branchesTable"
            :headers="['Branch Name', 'Location', 'Manager', 'Employees', 'Revenue', 'Status', 'Actions']"
            :data="[
                [
                    'name' => 'Downtown Branch',
                    'location' => '123 Main St, Downtown',
                    'manager' => 'John Smith',
                    'employees' => '12',
                    'revenue' => '$25,430',
                    'status' => '<span class=\"badge bg-success\">Active</span>',
                    'actions' => [
                        ['url' => '#', 'class' => 'primary', 'icon' => 'fas fa-edit', 'title' => 'Edit'],
                        ['url' => '#', 'class' => 'success', 'icon' => 'fas fa-eye', 'title' => 'View'],
                        ['url' => '#', 'class' => 'danger', 'icon' => 'fas fa-trash', 'title' => 'Delete']
                    ]
                ],
                [
                    'name' => 'Mall Branch',
                    'location' => '456 Mall Ave, Shopping Center',
                    'manager' => 'Sarah Johnson',
                    'employees' => '8',
                    'revenue' => '$18,750',
                    'status' => '<span class=\"badge bg-success\">Active</span>',
                    'actions' => [
                        ['url' => '#', 'class' => 'primary', 'icon' => 'fas fa-edit', 'title' => 'Edit'],
                        ['url' => '#', 'class' => 'success', 'icon' => 'fas fa-eye', 'title' => 'View'],
                        ['url' => '#', 'class' => 'danger', 'icon' => 'fas fa-trash', 'title' => 'Delete']
                    ]
                ],
                [
                    'name' => 'Outlet Branch',
                    'location' => '789 Outlet Blvd, Factory Outlet',
                    'manager' => 'Mike Wilson',
                    'employees' => '6',
                    'revenue' => '$15,200',
                    'status' => '<span class=\"badge bg-warning\">Maintenance</span>',
                    'actions' => [
                        ['url' => '#', 'class' => 'primary', 'icon' => 'fas fa-edit', 'title' => 'Edit'],
                        ['url' => '#', 'class' => 'success', 'icon' => 'fas fa-eye', 'title' => 'View'],
                        ['url' => '#', 'class' => 'danger', 'icon' => 'fas fa-trash', 'title' => 'Delete']
                    ]
                ],
                [
                    'name' => 'Airport Branch',
                    'location' => 'Terminal 2, Airport Plaza',
                    'manager' => 'Lisa Brown',
                    'employees' => '4',
                    'revenue' => '$12,800',
                    'status' => '<span class=\"badge bg-success\">Active</span>',
                    'actions' => [
                        ['url' => '#', 'class' => 'primary', 'icon' => 'fas fa-edit', 'title' => 'Edit'],
                        ['url' => '#', 'class' => 'success', 'icon' => 'fas fa-eye', 'title' => 'View'],
                        ['url' => '#', 'class' => 'danger', 'icon' => 'fas fa-trash', 'title' => 'Delete']
                    ]
                ],
                [
                    'name' => 'Suburban Branch',
                    'location' => '321 Suburb St, Residential Area',
                    'manager' => 'David Lee',
                    'employees' => '10',
                    'revenue' => '$22,100',
                    'status' => '<span class=\"badge bg-success\">Active</span>',
                    'actions' => [
                        ['url' => '#', 'class' => 'primary', 'icon' => 'fas fa-edit', 'title' => 'Edit'],
                        ['url' => '#', 'class' => 'success', 'icon' => 'fas fa-eye', 'title' => 'View'],
                        ['url' => '#', 'class' => 'danger', 'icon' => 'fas fa-trash', 'title' => 'Delete']
                    ]
                ]
            ]" />
    </div>
</div>

<!-- Add Branch Modal -->
<x-modal id="addBranchModal" title="Add New Branch" size="lg">
    <form>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="branchName" class="form-label">Branch Name</label>
                    <input type="text" class="form-control" id="branchName" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="branchCode" class="form-label">Branch Code</label>
                    <input type="text" class="form-control" id="branchCode" required>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="branchAddress" class="form-label">Address</label>
            <textarea class="form-control" id="branchAddress" rows="3" required></textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="branchCity" class="form-label">City</label>
                    <input type="text" class="form-control" id="branchCity" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="branchState" class="form-label">State</label>
                    <input type="text" class="form-control" id="branchState" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="branchPhone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="branchPhone" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="branchEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="branchEmail" required>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="branchManager" class="form-label">Branch Manager</label>
            <select class="form-control" id="branchManager" required>
                <option value="">Select Manager</option>
                <option value="1">John Smith</option>
                <option value="2">Sarah Johnson</option>
                <option value="3">Mike Wilson</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="branchStatus" class="form-label">Status</label>
            <select class="form-control" id="branchStatus" required>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Add Branch</button>
    </x-slot>
</x-modal>
@endsection

