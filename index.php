<?php
session_start();

// Autoloader for our classes
spl_autoload_register(function ($class_name) {
    // Convert namespace to full file path
    // App\Controllers\HomeController -> app/Controllers/HomeController.php
    $file = str_replace('\\', DIRECTORY_SEPARATOR, $class_name) . '.php';
    // The base directory is the current directory, but "App" needs to be mapped to "app" (lowercase)
    $file = lcfirst($file);
    
    if (file_exists(__DIR__ . '/' . $file)) {
        require_once __DIR__ . '/' . $file;
    }
});

// Simple Router
$url = isset($_GET['url']) ? $_GET['url'] : 'auth/login';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$urlParts = explode('/', $url);

// Determine Controller and Method
$controllerName = 'App\\Controllers\\' . ucfirst($urlParts[0] ?? 'Auth') . 'Controller';
$methodName = $urlParts[1] ?? 'index';

// Remove controller and method from parts to get parameters
$params = array_slice($urlParts, 2);

// Check if this is a request for a missing static file in public directory
if ($urlParts[0] === 'public') {
    header("HTTP/1.0 404 Not Found");
    die("Error 404: The requested file was not found on the server.");
}

// Check if controller exists
if (class_exists($controllerName)) {
    $controller = new $controllerName();
    
    // Check if method exists in controller
    if (method_exists($controller, $methodName)) {
        // Call the method with any parameters
        call_user_func_array([$controller, $methodName], $params);
    } else {
        header("HTTP/1.0 404 Not Found");
        die("Error 404: Page not found.");
    }
} else {
    header("HTTP/1.0 404 Not Found");
    die("Error 404: Page not found.");
}
?>
