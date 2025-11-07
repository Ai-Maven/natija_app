<?php
$title = "Login - Natija App";
$body_class = "login-page";
?>
<?php ob_start(); ?>

<!-- Login Section -->
<section class="login-section d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 col-sm-8">
                <div class="login-card shadow-lg border-0 rounded-3">
                    <div class="card-body p-4 p-sm-5">
                        <!-- Logo -->
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">Natija App</h2>
                            <p class="text-muted">Islamic Schools Result Management</p>
                        </div>

                        <!-- Login Form -->
                        <form action="authenticate" method="POST" id="loginForm">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-envelope text-muted"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control border-start-0" 
                                           id="email" 
                                           name="email" 
                                           placeholder="Enter your email" 
                                           required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-lock text-muted"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control border-start-0" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Enter your password" 
                                           required>
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </button>
                            </div>

                            <div class="text-center">
                                <small class="text-muted">
                                    Forgot password? <a href="#" class="text-decoration-none">Contact Administrator</a>
                                </small>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Role Information -->
                <div class="text-center mt-4">
                    <small class="text-muted">
                        <strong>Supported Roles:</strong> Principal • Registrar • Teacher
                    </small>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Handle URL parameters for errors
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('error')) {
        const errorMessage = decodeURIComponent(urlParams.get('error'));
        showErrorToast(errorMessage);
        
        // Remove error from URL without reloading
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
    }

    // Form submission with loading
    const loginForm = document.getElementById('loginForm');
    loginForm.addEventListener('submit', function() {
        showLoading('Logging in...');
    });
});
</script>

<?php 
$content = ob_get_clean();
include __DIR__ . '/../layouts/base.php';