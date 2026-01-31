<?php
define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);
require_once ROOT_PATH . 'init.php';

// Get controller and action from URL
$controllerName = $_GET['controller'] ?? 'User';
$action = $_GET['action'] ?? 'login';

// ✅ Allow letters, numbers, and underscores (for actions like "createUser", "manageInventory")
$controllerName = preg_replace('/[^a-zA-Z]/', '', $controllerName);
$action = preg_replace('/[^a-zA-Z0-9_]/', '', $action);

// Handle special case: if action is empty after filtering, use default
if (empty($action)) {
    $action = 'login';
}

$className = $controllerName . 'Controller';

if (!class_exists($className)) {
    http_response_code(404);
    exit('Controller not found.');
}

$controller = new $className(new SecurityService());

if (!method_exists($controller, $action)) {
    // 🔍 DEBUG: Uncomment this line temporarily to see what's happening
    // error_log("Action '$action' not found in $className. Available methods: " . implode(', ', get_class_methods($controller)));
    
    http_response_code(404);
    exit('Action not found.');
}

// try {
//     $controller->$action();
// }  catch (Exception $e) {
//     error_log("App Error: " . $e->getMessage());
//     exit("An internal error occurred.");
// }
// DEBUG MODE: Show full error (remove in production!)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$controller->$action();