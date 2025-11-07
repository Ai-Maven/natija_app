<?php
// app/routes.php

// Home routes
$router->add('', 'HomeController', 'index');
$router->add('home', 'HomeController', 'index');

// Auth routes
$router->add('login', 'AuthController', 'login');
$router->add('authenticate', 'AuthController', 'authenticate');
$router->add('logout', 'AuthController', 'logout');

// Dashboard routes
$router->add('dashboard', 'DashboardController', 'index');

$router->add('reset-password', 'TestController', 'resetPassword');

// Development-only routes
if (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE === true) {
    $router->add('test/database', 'TestController', 'database');
    $router->add('test/session', 'TestController', 'session');
}