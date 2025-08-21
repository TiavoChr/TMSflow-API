<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class DeleteCamionSecureTest extends TestCase
{
    private static string $adminToken;
    private static int $camionId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Admin
        $login = 'admin_' . uniqid();
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'DelCamion', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);

        // Camion à supprimer
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type)
                       VALUES (?, ?, ?)")
            ->execute(['DEL-' . uniqid(), 800, 'benne']);

        self::$camionId = $pdo->lastInsertId();
    }

    public function testSuppressionCamion(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\CamionController::delete(self::$camionId);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
    }
}