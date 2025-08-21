<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class DeleteUtilisateurSecureTest extends TestCase
{
    private static string $adminToken;
    private static int $utilisateurId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un admin
        $login = 'admin_' . uniqid();
        $email = $login . '@example.com';
        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'Del', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);

        // Créer un utilisateur à supprimer
        $loginToDelete = 'user_' . uniqid();
        $emailToDelete = $loginToDelete . '@example.com';
        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('ToDelete', 'User', ?, ?, ?, 'exploitant')")
            ->execute([$loginToDelete, $emailToDelete, password_hash('userpass', PASSWORD_DEFAULT)]);

        self::$utilisateurId = $pdo->lastInsertId();
    }

    public function testSuppressionUtilisateur(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\UtilisateurController::delete(self::$utilisateurId);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
    }
}