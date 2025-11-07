<?php
// config/constants.php

// Development Settings
define('DEVELOPMENT_MODE', true); // Set to false in production

// Database Configuration - UPDATE THESE FOR XAMPP!
define('DB_HOST', 'localhost');
define('DB_NAME', 'natija_database');
define('DB_USER', 'root');        // Default XAMPP username
define('DB_PASS', '');            // Default XAMPP password (empty)
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'Natija App');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/natija_app/public');
define('UPLOAD_PATH', dirname(__DIR__) . '/uploads/');

// Session Configuration
define('SESSION_TIMEOUT', 3600);

// User Roles
define('ROLE_PRINCIPAL', 'principal');
define('ROLE_REGISTRAR', 'registrar');
define('ROLE_TEACHER', 'teacher');