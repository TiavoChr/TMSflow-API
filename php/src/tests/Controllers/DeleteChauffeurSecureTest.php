<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class DeleteChauffeurSecureTest extends TestCase
{
    private static string $adminToken;
    private static int $chauffeurId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un admin
        $login = 'admin_' . uniqid();
        $email = $login . '@example.com';
        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'DelChauffeur', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();
        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);

        // Créer un chauffeur à supprimer
        $pdo->prepare("INSERT INTO chauffeurs (nom, prenom, telephone, type_permis, numero_permis, code_pin)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Supprimable', 'Test', '0600000000', 'B', 'DEL123', '9999']);

        self::$chauffeurId = $pdo->lastInsertId();
    }

    public function testSuppressionChauffeur(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\ChauffeurController::delete(self::$chauffeurId);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
    }
}