<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple PSR-4 Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $classPath = substr($class, strlen($prefix));
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', $classPath) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Load dotenv manually if needed
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

use App\App;
use App\Controllers\AuthController;
use App\Controllers\SoftwareController;

// Bootstrap application
App::bootstrap();

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get request details
$method = $_SERVER['REQUEST_METHOD'];
$path = App::getRequestPath();
$body = App::getRequestBody();

// Initialize controllers
$authController = new AuthController();
$softwareController = new SoftwareController();

// ===== ROUTES =====

// Health check
if ($path === 'health') {
    App::sendJSON(['status' => 'ok']);
}

// POST /api/register
if ($method === 'POST' && $path === 'api/register') {
    $result = $authController->register(
        $body['username'] ?? null,
        $body['email'] ?? null,
        $body['password'] ?? null
    );
    App::sendJSON($result, $result['success'] ? 201 : 400);
}

// POST /api/login
if ($method === 'POST' && $path === 'api/login') {
    $result = $authController->login(
        $body['email'] ?? null,
        $body['password'] ?? null
    );
    App::sendJSON($result, $result['success'] ? 200 : 401);
}

// POST /api/logout
if ($method === 'POST' && $path === 'api/logout') {
    App::requireAuth();
    App::sendJSON(['success' => true, 'message' => 'Logout successful']);
}

// ===== PROTECTED ROUTES =====

// GET /api/products or /api/software
if ($method === 'GET' && ($path === 'api/products' || $path === 'api/software')) {
    App::requireAuth();
    $products = $softwareController->getAll();
    App::sendJSON(['success' => true, 'data' => $products]);
}

// GET /api/products/{id} or /api/software/{id}
if ($method === 'GET' && (preg_match('/^api\/products\/(\d+)$/', $path, $m) || preg_match('/^api\/software\/(\d+)$/', $path, $m))) {
    App::requireAuth();
    $product = $softwareController->getById($m[1]);
    if (!$product) {
        App::sendJSON(['success' => false, 'message' => 'Software not found'], 404);
    }
    App::sendJSON(['success' => true, 'data' => $product]);
}

// POST /api/products or /api/software
if ($method === 'POST' && ($path === 'api/products' || $path === 'api/software')) {
    App::requireAuth();
    $result = $softwareController->create(
        $body['name'] ?? null,
        $body['description'] ?? '',
        $body['version'] ?? '',
        $body['category'] ?? '',
        $body['price'] ?? 0
    );
    App::sendJSON($result, $result['success'] ? 201 : 400);
}

// PUT /api/products/{id} or /api/software/{id}
if ($method === 'PUT' && (preg_match('/^api\/products\/(\d+)$/', $path, $m) || preg_match('/^api\/software\/(\d+)$/', $path, $m))) {
    App::requireAuth();
    $result = $softwareController->update($m[1], $body);
    App::sendJSON($result, $result['success'] ? 200 : 400);
}

// DELETE /api/products/{id} or /api/software/{id}
if ($method === 'DELETE' && (preg_match('/^api\/products\/(\d+)$/', $path, $m) || preg_match('/^api\/software\/(\d+)$/', $path, $m))) {
    App::requireAuth();
    $result = $softwareController->delete($m[1]);
    App::sendJSON($result, $result['success'] ? 200 : 400);
}

// 404 Not found
App::sendJSON(['success' => false, 'message' => 'Endpoint not found'], 404);
