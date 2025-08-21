<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class GetMeSecureTest extends TestCase
{
    private static string $token;
    private static string $login;
    private static string $email;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Utilisateur test
        self::$login = 'me_user_' . uniqid();
        self::$email = self::$login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Profil', 'Test', ?, ?, ?, 'exploitant')")
            ->execute([
                self::$login,
                self::$email,
                password_hash('motdepasse', PASSWORD_DEFAULT)
            ]);

        $id = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $id,
            'login' => self::$login,
            'role' => 'exploitant'
        ]);
    }

    public function testGetMe(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        ob_start();
        \App\Controllers\UtilisateurController::me();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('login', $response);
        $this->assertEquals(self::$login, $response['login']);
        $this->assertEquals(self::$email, $response['email']);
        $this->assertEquals('exploitant', $response['role']);
    }
}