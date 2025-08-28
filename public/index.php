<?php
// public/index.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

$config = require_once __DIR__ . '/../config/config.php';
$routes = require_once __DIR__ . '/../routes/routes.php';

// Simple router
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$routeFound = false;
$params = [];

foreach ($routes as $pattern => $route) {
    if (preg_match('#^' . $pattern . '$#', $requestUri, $matches)) {
        $routeFound = true;
        array_shift($matches); // Remove full match
        $params = $matches;
        break;
    }
}

if (!$routeFound) {
    $route = $routes['/'];
    $params = [];
} else {
    $route = $route;
}

$controllerName = 'App\\Controllers\\' . $route['controller'];
$action = $route['action'];

if (class_exists($controllerName)) {
    $controller = new $controllerName($config);
    if (method_exists($controller, $action)) {
        call_user_func_array([$controller, $action], $params);
    } else {
        http_response_code(404);
        echo 'Action not found';
    }
} else {
    http_response_code(404);
    echo 'Controller not found';
}
