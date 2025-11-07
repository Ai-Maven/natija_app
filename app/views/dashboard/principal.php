<?php ob_start(); ?>

<div class="dashboard-container">
    <div class="container-fluid">
        <!-- Header -->
         <!-- Flash Messages -->
<?php $flash = Session::getFlash(); ?>
<?php if ($flash): ?>
    <div class="row mb-3">
        <div class="col-12">
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>
<?php endif; ?>

        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-1">Principal Dashboard</h1>
                        <p class="text-muted mb-0">Welcome back, <?= $user_name ?> | <?= $school_name ?></p>
                    </div>
                    <div>
                        <a href="logout" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h4 class="card-title text-primary">156</h4>
                                <p class="card-text text-muted mb-0">Total Students</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-people-fill text-primary fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h4 class="card-title text-success">24</h4>
                                <p class="card-text text-muted mb-0">Teachers</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-person-badge-fill text-success fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h4 class="card-title text-warning">12</h4>
                                <p class="card-text text-muted mb-0">Classes</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-house-door-fill text-warning fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h4 class="card-title text-info">85%</h4>
                                <p class="card-text text-muted mb-0">Attendance Rate</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="bi bi-graph-up-arrow text-info fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="#" class="btn btn-outline-primary w-100 h-100 py-3">
                                    <i class="bi bi-people-fill fs-1 d-block mb-2"></i>
                                    Manage Students
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="#" class="btn btn-outline-success w-100 h-100 py-3">
                                    <i class="bi bi-person-badge fs-1 d-block mb-2"></i>
                                    Manage Teachers
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="#" class="btn btn-outline-warning w-100 h-100 py-3">
                                    <i class="bi bi-clipboard-data fs-1 d-block mb-2"></i>
                                    View Reports
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="#" class="btn btn-outline-info w-100 h-100 py-3">
                                    <i class="bi bi-gear-fill fs-1 d-block mb-2"></i>
                                    System Settings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Flash Messages Handler -->
<script>
// Handle URL parameters for success/error messages
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Check for success message
    if (urlParams.has('success')) {
        const successMessage = decodeURIComponent(urlParams.get('success'));
        showSuccessToast(successMessage);
        
        // Remove success from URL without reloading
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
    }
    
    // Check for error message
    if (urlParams.has('error')) {
        const errorMessage = decodeURIComponent(urlParams.get('error'));
        showErrorToast(errorMessage);
        
        // Remove error from URL without reloading
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
    }

    // Logout confirmation
    const logoutBtn = document.querySelector('a[href="logout"]');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showConfirmation('Are you sure you want to logout?', function() {
                showLoading('Logging out...');
                window.location.href = 'logout';
            });
        });
    }
});
</script>
<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/base.php';