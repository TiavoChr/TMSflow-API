<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTService
{
    private static string $secret = 'super_secret_key_change_this'; 
    private static string $algo = 'HS256';
    private static int $expire = 3600; // 1 heure

    public static function encode(array $payload): string
    {
        $payload['iat'] = time();
        $payload['exp'] = time() + self::$expire;

        return JWT::encode($payload, self::$secret, self::$algo);
    }

    public static function decode(string $token): ?array
    {
        try {
            return (array) JWT::decode($token, new Key(self::$secret, self::$algo));
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function setSecret(string $key): void
    {
        self::$secret = $key;
    }

    public static function setExpire(int $seconds): void
    {
        self::$expire = $seconds;
    }
}