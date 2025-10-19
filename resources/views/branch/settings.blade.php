@extends('layouts.app')

@section('title', 'Branch Settings - Sofa Hub')
@section('page-title', 'Branch Settings')

@section('content')
<div class="page-header">
    <h1 class="page-title">Branch Settings</h1>
    <p class="page-subtitle">Manage your branch settings and preferences</p>
</div>

<div class="row">
    <!-- Settings Navigation -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Settings Menu</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="#profile" class="list-group-item list-group-item-action active" data-bs-toggle="tab">
                    <i class="fas fa-user me-2"></i>Profile Settings
                </a>
                <a href="#branch" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                    <i class="fas fa-building me-2"></i>Branch Info
                </a>
                <a href="#inventory" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                    <i class="fas fa-boxes me-2"></i>Inventory Settings
                </a>
                <a href="#notifications" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                    <i class="fas fa-bell me-2"></i>Notifications
                </a>
                <a href="#security" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                    <i class="fas fa-shield-alt me-2"></i>Security
                </a>
            </div>
        </div>
    </div>
    
    <!-- Settings Content -->
    <div class="col-md-9">
        <div class="tab-content">
            <!-- Profile Settings -->
            <div class="tab-pane fade show active" id="profile">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Profile Settings</h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="firstName" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstName" value="{{ Auth::user()->name }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="lastName" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" value="Manager" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" value="{{ Auth::user()->email }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="tel" class="form-control" id="phone" value="+1 (555) 123-4567">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control" id="bio" rows="4" placeholder="Tell us about yourself...">Branch Manager at Sofa Hub with expertise in furniture retail and customer service.</textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Branch Information -->
            <div class="tab-pane fade" id="branch">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Branch Information</h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <label for="branchName" class="form-label">Branch Name</label>
                                <input type="text" class="form-control" id="branchName" value="Mall Branch" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="branchAddress" class="form-label">Address</label>
                                <textarea class="form-control" id="branchAddress" rows="3" required>456 Mall Avenue, Shopping Center, Suite 200, City, State 12345</textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="branchPhone" class="form-label">Phone</label>
                                        <input type="tel" class="form-control" id="branchPhone" value="+1 (555) 234-5678" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="branchEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="branchEmail" value="mall@sofahub.com" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="branchManager" class="form-label">Branch Manager</label>
                                        <input type="text" class="form-control" id="branchManager" value="Sarah Johnson" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="branchStatus" class="form-label">Status</label>
                                        <select class="form-control" id="branchStatus" required>
                                            <option value="active" selected>Active</option>
                                            <option value="inactive">Inactive</option>
                                            <option value="maintenance">Maintenance</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="openingHours" class="form-label">Opening Hours</label>
                                        <input type="text" class="form-control" id="openingHours" value="9:00 AM - 9:00 PM">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employeeCount" class="form-label">Number of Employees</label>
                                        <input type="number" class="form-control" id="employeeCount" value="8" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Update Branch Info</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Inventory Settings -->
            <div class="tab-pane fade" id="inventory">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Inventory Settings</h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <label for="lowStockThreshold" class="form-label">Low Stock Threshold</label>
                                <input type="number" class="form-control" id="lowStockThreshold" value="10" min="1">
                                <small class="form-text text-muted">Items below this quantity will trigger low stock alerts</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="reorderPoint" class="form-label">Reorder Point</label>
                                <input type="number" class="form-control" id="reorderPoint" value="5" min="1">
                                <small class="form-text text-muted">Items below this quantity will trigger reorder alerts</small>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="autoReorder" checked>
                                <label class="form-check-label" for="autoReorder">
                                    Enable Automatic Reorder Alerts
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="inventoryTracking" checked>
                                <label class="form-check-label" for="inventoryTracking">
                                    Enable Real-time Inventory Tracking
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="barcodeScanning">
                                <label class="form-check-label" for="barcodeScanning">
                                    Enable Barcode Scanning
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label for="inventoryBackup" class="form-label">Inventory Backup Frequency</label>
                                <select class="form-control" id="inventoryBackup">
                                    <option value="daily" selected>Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Save Inventory Settings</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Notification Settings -->
            <div class="tab-pane fade" id="notifications">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Notification Settings</h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                <label class="form-check-label" for="emailNotifications">
                                    Email Notifications
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="orderNotifications" checked>
                                <label class="form-check-label" for="orderNotifications">
                                    New Order Notifications
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="inventoryNotifications" checked>
                                <label class="form-check-label" for="inventoryNotifications">
                                    Low Stock Notifications
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="customerNotifications" checked>
                                <label class="form-check-label" for="customerNotifications">
                                    Customer Service Notifications
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="reportNotifications">
                                <label class="form-check-label" for="reportNotifications">
                                    Daily Report Notifications
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label for="notificationFrequency" class="form-label">Notification Frequency</label>
                                <select class="form-control" id="notificationFrequency">
                                    <option value="immediate" selected>Immediate</option>
                                    <option value="hourly">Hourly</option>
                                    <option value="daily">Daily</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Save Notification Settings</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Security Settings -->
            <div class="tab-pane fade" id="security">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Security Settings</h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <label for="currentPassword" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="currentPassword" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="newPassword" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="newPassword" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirmPassword" required>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="twoFactorAuth">
                                <label class="form-check-label" for="twoFactorAuth">
                                    Enable Two-Factor Authentication
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="sessionTimeout" checked>
                                <label class="form-check-label" for="sessionTimeout">
                                    Enable Session Timeout (30 minutes)
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label for="loginAttempts" class="form-label">Max Login Attempts</label>
                                <select class="form-control" id="loginAttempts">
                                    <option value="3" selected>3 attempts</option>
                                    <option value="5">5 attempts</option>
                                    <option value="10">10 attempts</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Update Security Settings</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

