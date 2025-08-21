<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class GetUtilisateursSecureTest extends TestCase
{
    private static string $adminToken;
    private static string $emailTest;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer utilisateur admin
        $uniq = uniqid();
        $login = 'admin_user_' . $uniq;
        self::$emailTest = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Admin', 'User', $login, self::$emailTest, password_hash('adminpass', PASSWORD_DEFAULT), 'admin']);

        $userId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'admin'
        ]);
    }

    public function testGetUtilisateursAsAdmin(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\UtilisateurController::getAll();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $emails = array_column($response, 'email');
        $this->assertContains(self::$emailTest, $emails);
    }
}