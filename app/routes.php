<?php
// app/routes.php

// Home routes
$router->add('', 'HomeController', 'index');
$router->add('home', 'HomeController', 'index');

// Auth routes
$router->add('login', 'AuthController', 'login');
$router->add('authenticate', 'AuthController', 'authenticate');
$router->add('logout', 'AuthController', 'logout');

// Test routes
$router->add('test/database', 'TestController', 'database');
$router->add('test/session', 'TestController', 'session');