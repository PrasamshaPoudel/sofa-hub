<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sofa Hub Admin Dashboard - Demo</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Dashboard CSS -->
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    </head>
<body>
    <div class="min-h-screen bg-light">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">
                    <i class="fas fa-couch me-2"></i>
                    Sofa Hub Admin Dashboard
                </a>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 fw-bold text-primary mb-3">
                        <i class="fas fa-couch me-3"></i>
                        Sofa Hub Dashboard
                    </h1>
                    <p class="lead text-muted mb-5">
                        Simple, powerful dashboard for managing your sofa business. 
                        Track inventory, process orders, and monitor performance across all branches.
                    </p>
                </div>
                </div>

            <!-- Quick Access Cards -->
            <div class="row g-4 justify-content-center">
                <!-- Super Admin Card -->
                <div class="col-lg-5 col-md-6">
                    <div class="card h-100 shadow-lg border-0 hover-lift">
                        <div class="card-body p-4 text-center">
                            <div class="bg-primary bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                                <i class="fas fa-crown text-white fa-3x"></i>
                            </div>
                            <h3 class="card-title fw-bold mb-3">Super Admin</h3>
                            <p class="text-muted mb-4">Complete business overview and management</p>
                            
                            <div class="row text-center mb-4">
                                <div class="col-4">
                                    <div class="text-primary fw-bold fs-4">11</div>
                                    <small class="text-muted">Branches</small>
                                </div>
                                <div class="col-4">
                                    <div class="text-success fw-bold fs-4">1,245</div>
                                    <small class="text-muted">Products</small>
                                </div>
                                <div class="col-4">
                                    <div class="text-warning fw-bold fs-4">1,234</div>
                                    <small class="text-muted">Orders</small>
                                </div>
                            </div>

                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-arrow-right me-2"></i>
                                Enter Dashboard
                            </a>
                        </div>
                    </div>
                                </div>

                <!-- Branch Admin Card -->
                <div class="col-lg-5 col-md-6">
                    <div class="card h-100 shadow-lg border-0 hover-lift">
                        <div class="card-body p-4 text-center">
                            <div class="bg-success bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                                <i class="fas fa-store text-white fa-3x"></i>
                            </div>
                            <h3 class="card-title fw-bold mb-3">Branch Manager</h3>
                            <p class="text-muted mb-4">Manage your branch operations efficiently</p>
                            
                            <div class="row text-center mb-4">
                                <div class="col-4">
                                    <div class="text-primary fw-bold fs-4">156</div>
                                    <small class="text-muted">Items</small>
                                </div>
                                <div class="col-4">
                                    <div class="text-success fw-bold fs-4">23</div>
                                    <small class="text-muted">Today's Orders</small>
                            </div>
                                <div class="col-4">
                                    <div class="text-warning fw-bold fs-4">8</div>
                                    <small class="text-muted">Low Stock</small>
                                </div>
                                </div>

                            <a href="{{ route('branch.dashboard') }}" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-arrow-right me-2"></i>
                                Enter Dashboard
                            </a>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- Quick Actions -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Quick Actions</h4>
                        <p class="text-muted">Jump directly to what you need</p>
                    </div>
                    <div class="row g-3 justify-content-center">
                        <div class="col-auto">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                            </a>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('admin.inventory') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-boxes me-2"></i>Inventory
                            </a>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('admin.sales') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-shopping-cart me-2"></i>Sales & Dispatch
                            </a>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('admin.reports') }}" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-chart-bar me-2"></i>Reports
                            </a>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('branch.dashboard') }}" class="btn btn-outline-success btn-lg">
                                <i class="fas fa-store me-2"></i>Branch Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-light py-4 mt-5">
            <div class="container text-center">
                <p class="mb-0">&copy; 2024 Sofa Hub Admin Dashboard. Built with Laravel Blade, Bootstrap 5, and Chart.js.</p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Add dynamic animations and interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });

            // Add hover effects to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.classList.add('btn-hover');
            });

            // Add click animation to main action buttons
            const mainButtons = document.querySelectorAll('.btn-lg');
            mainButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 150);
                });
            });

            // Add counter animation to stats
            const statNumbers = document.querySelectorAll('.fs-4');
            statNumbers.forEach(stat => {
                const finalValue = parseInt(stat.textContent.replace(/,/g, ''));
                let currentValue = 0;
                const increment = finalValue / 50;
                const timer = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= finalValue) {
                        stat.textContent = finalValue.toLocaleString();
                        clearInterval(timer);
                    } else {
                        stat.textContent = Math.floor(currentValue).toLocaleString();
                    }
                }, 30);
            });
        });
    </script>
    </body>
</html>