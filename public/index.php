<?php
// public/index.php
session_start();

require_once '../config/constants.php';
require_once '../app/core/Router.php';
require_once '../app/core/Database.php';
require_once '../app/core/Session.php';
require_once '../app/core/Auth.php';

// Initialize router
$router = new Router();

// Include route definitions
require_once '../app/routes.php';

// Dispatch the request
$router->dispatch($_SERVER['REQUEST_URI']);