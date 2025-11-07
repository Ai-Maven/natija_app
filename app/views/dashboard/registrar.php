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
                        <h1 class="h3 mb-1">Registrar Dashboard</h1>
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

        <!-- Registrar-specific content -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Registrar Functions</h5>
                    </div>
                    <div class="card-body">
                        <p>Registrar dashboard content will go here.</p>
                        <p>Manage student registrations, teacher assignments, and academic sessions.</p>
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