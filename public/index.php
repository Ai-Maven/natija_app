<?php
// public/index.php
session_start();

require_once '../config/constants.php';
require_once '../config/database.php';
require_once '../app/core/Router.php';
require_once '../app/core/Database.php';
require_once '../app/core/Session.php';

// Initialize router
$router = new Router();

// Include route definitions
require_once '../app/routes.php';

// Get the clean URL path
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Remove the script name from the request URI to get the clean route
$path = str_replace(dirname($script_name), '', $request_uri);
$path = trim($path, '/');

// Dispatch the request (NO DEBUG OUTPUT)
$router->dispatch($path);