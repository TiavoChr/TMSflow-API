<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Middleware\AuthMiddleware;

class AuthMiddlewareTest extends TestCase
{
    private static string $validToken;
    private static string $invalidToken = 'fake.invalid.token';

    public static function setUpBeforeClass(): void
    {
        // Générer un token JWT valide
        self::$validToken = JWTService::encode([
            'id' => 1,
            'login' => 'testuser',
            'role' => 'admin'
        ]);
    }

    public function testValidTokenReturnsPayload(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$validToken;

        $payload = AuthMiddleware::check();

        $this->assertIsArray($payload);
        $this->assertEquals('admin', $payload['role']);
        $this->assertEquals('testuser', $payload['login']);
    }

    public function testInvalidTokenReturnsNull(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$invalidToken;

        ob_start();
        $payload = AuthMiddleware::check();
        ob_end_clean();

        $this->assertNull($payload);
    }

    public function testMissingHeaderReturnsNull(): void
    {
        unset($_SERVER['HTTP_AUTHORIZATION']);

        ob_start();
        $payload = AuthMiddleware::check();
        ob_end_clean();

        $this->assertNull($payload);
    }
}