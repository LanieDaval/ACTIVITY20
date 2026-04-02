<?php
namespace App\Middleware;

use App\JWT;

class AuthMiddleware
{
    private static $secret;

    public static function setSecret($secret)
    {
        self::$secret = $secret;
        JWT::setSecret($secret);
    }

    public static function verify()
    {
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            return null;
        }

        if (!preg_match('/Bearer\s+(\S+)/', $headers['Authorization'], $matches)) {
            return null;
        }

        $token = $matches[1];
        return JWT::decode($token);
    }
}
