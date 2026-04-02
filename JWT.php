<?php
namespace App;

class JWT
{
    private static $secret;

    public static function setSecret($secret)
    {
        self::$secret = $secret;
    }

    public static function encode($payload)
    {
        $header = self::base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $payload_json = self::base64UrlEncode(json_encode($payload));
        
        $signature = hash_hmac('sha256', "$header.$payload_json", self::$secret, true);
        $signature_b64 = self::base64UrlEncode($signature);
        
        return "$header.$payload_json.$signature_b64";
    }

    public static function decode($token)
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        list($header_b64, $payload_b64, $signature_b64) = $parts;
        
        $signature = hash_hmac('sha256', "$header_b64.$payload_b64", self::$secret, true);
        $expected_sig = self::base64UrlEncode($signature);
        
        if ($signature_b64 !== $expected_sig) {
            return null;
        }
        
        $payload = json_decode(self::base64UrlDecode($payload_b64), true);
        if (!$payload || $payload['exp'] < time()) {
            return null;
        }
        
        return $payload;
    }

    private static function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($data)
    {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 3 - (3 + strlen($data)) % 4));
    }
}
