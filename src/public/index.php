<?php

// Enable error reporting (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Define root path
define('BASE_PATH', dirname(__DIR__));

// Autoload controllers & models
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . "/app/controllers/$class.php",
        BASE_PATH . "/app/models/$class.php",
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Simple router (GET ?route=controller/action)
$route = isset($_GET['route']) ? $_GET['route'] : 'home/index';

// Split "controller/action"
list($controllerName, $methodName) = explode("/", $route);

// Convert controller name to class name (HomeController)
$controllerName = ucfirst($controllerName) . "Controller";

// Check controller file
if (!class_exists($controllerName)) {
    die("Controller '$controllerName' not found.");
}

$controller = new $controllerName();

// Check method
if (!method_exists($controller, $methodName)) {
    die("Method '$methodName' not found in controller '$controllerName'.");
}

// Call the controller method
$controller->$methodName();
