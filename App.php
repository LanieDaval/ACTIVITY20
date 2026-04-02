<?php
namespace App;

use App\Middleware\AuthMiddleware;

class App
{
    public static function bootstrap()
    {
        // Environment variables are loaded in index.php
        // Set JWT secret
        AuthMiddleware::setSecret($_ENV['JWT_SECRET'] ?? 'secret_key_123');

        // Initialize database connection
        Database::getInstance();
    }

    public static function sendJSON($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        echo json_encode($data);
        exit;
    }

    public static function requireAuth()
    {
        $payload = AuthMiddleware::verify();
        if (!$payload) {
            self::sendJSON(['success' => false, 'message' => 'Invalid or missing token'], 401);
        }
        return $payload;
    }

    public static function getRequestPath()
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = preg_replace('#^/ACTIVITY20|^/public#', '', $path);
        return ltrim($path, '/');
    }

    public static function getRequestBody()
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}
