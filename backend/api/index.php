<?php
// KolkataCommercials Central Entry Point & Router
// Configures headers, error wrappers, and delegates calls to MVC controllers

// 1. CORS Headers configuration
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 2. Centralized Error Handlers
set_error_handler(function($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return; // Retain standard suppression settings
    }
    throw new \ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function($e) {
    // Log real stack trace locally
    error_log("Unhandled Exception: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    
    // Respond cleanly
    header('Content-Type: application/json; charset=UTF-8');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Internal Server Error. Please contact backend support.'
    ]);
    exit;
});

// 3. Load autoloader & routes
require_once __DIR__ . '/../autoload.php';
$routes = require_once __DIR__ . '/../routes/routes.php';

// 4. Resolve Request URL and Method
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Clean request URI to support subdirectory deployments (e.g. /real_estate-main/backend/api/auth/login)
$apiPos = strpos($requestUri, '/api/');
if ($apiPos !== false) {
    $requestUri = substr($requestUri, $apiPos);
}

$method = $_SERVER['REQUEST_METHOD'];

$routeMatched = false;
$matchedController = null;
$matchedAction = null;
$params = [];

// 5. Match request against defined routes
if (isset($routes[$method])) {
    foreach ($routes[$method] as $pattern => $handler) {
        // Match regex pattern (escaped delimiters)
        $regex = '#^' . $pattern . '$#i';
        if (preg_match($regex, $requestUri, $matches)) {
            $routeMatched = true;
            array_shift($matches); // Remove first match
            $params = $matches; // Dynamic parameters like ID

            // Split controller and action handler
            list($controllerName, $actionName) = explode('@', $handler);
            $matchedController = "App\\Controllers\\" . $controllerName;
            $matchedAction = $actionName;
            break;
        }
    }
}

// 6. Execute Controller Action
if ($routeMatched) {
    if (class_exists($matchedController)) {
        $controllerInstance = new $matchedController();
        if (method_exists($controllerInstance, $matchedAction)) {
            call_user_func_array([$controllerInstance, $matchedAction], $params);
            exit;
        }
    }
    error_log("Router Error: Class '{$matchedController}' or action '{$matchedAction}' is missing.");
}

// 7. Route Not Found
header('Content-Type: application/json; charset=UTF-8');
http_response_code(404);
echo json_encode([
    'success' => false,
    'message' => "API endpoint '{$requestUri}' [{$method}] not found."
]);
exit;
