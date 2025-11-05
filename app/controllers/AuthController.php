<?php
// app/controllers/AuthController.php
class AuthController {
    public function login() {
        // Load login view
        require_once '../app/views/auth/login.php';
    }

    public function authenticate() {
        // Handle login logic (will implement later)
    }

    public function logout() {
        // Handle logout logic
    }
}