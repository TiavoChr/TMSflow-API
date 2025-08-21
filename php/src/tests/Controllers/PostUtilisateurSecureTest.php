<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class PostUtilisateurSecureTest extends TestCase
{
    private static string $adminToken;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Création d’un admin
        $uniq = uniqid();
        $login = 'admin_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'Test', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);
    }

    public function testCreationNouvelUtilisateur(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        $data = [
            'nom' => 'Utilisateur',
            'prenom' => 'Test',
            'login' => 'test_user_' . rand(1000, 9999),
            'email' => 'testuser' . rand(1000, 9999) . '@example.com',
            'mot_de_passe' => 'password123',
            'role' => 'exploitant'
        ];

        ob_start();
        \App\Controllers\UtilisateurController::create($data);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals($data['email'], $response['utilisateur']['email']);
    }
}