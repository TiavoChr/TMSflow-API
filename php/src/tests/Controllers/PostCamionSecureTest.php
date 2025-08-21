<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class PostCamionSecureTest extends TestCase
{
    private static string $adminToken;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un admin
        $login = 'admin_' . uniqid();
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'Camion', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);
    }

    public function testAjoutCamion(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        $data = [
            'immatriculation' => 'C-' . uniqid(),
            'capacite' => 1200,
            'type' => 'semi-remorque'
        ];

        ob_start();
        \App\Controllers\CamionController::create($data);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals($data['type'], $response['camion']['type']);
    }
}