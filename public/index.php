<?php
/**
 * Front controller — every request goes through here.
 * Usage: index.php?route=NAME
 */
declare(strict_types=1);

require_once __DIR__ . '/../core/helpers.php';

// Autoload core classes
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Model.php';

// Autoload controllers (all)
foreach (glob(__DIR__ . '/../app/controllers/*.php') as $c) {
    require_once $c;
}

$routes = require __DIR__ . '/../routes/web.php';
$route  = $_GET['route'] ?? 'home';

if (!isset($routes[$route])) {
    http_response_code(404);
    echo '404 — page not found.';
    exit;
}

[$controllerName, $method] = $routes[$route];

if (!class_exists($controllerName)) {
    http_response_code(500);
    echo 'Controller not found: ' . e($controllerName);
    exit;
}

$controller = new $controllerName();
if (!method_exists($controller, $method)) {
    http_response_code(500);
    echo 'Method not found.';
    exit;
}

$controller->$method();