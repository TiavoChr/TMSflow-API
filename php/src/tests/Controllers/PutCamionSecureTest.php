<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;
use App\Models\CCamion;

class PutCamionSecureTest extends TestCase
{
    private static string $adminToken;
    private static int $camionId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un administrateur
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

        // Créer un camion test
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type)
                       VALUES (?, ?, ?)")
            ->execute(['PUT-' . uniqid(), 1000, 'fourgon']);

        self::$camionId = $pdo->lastInsertId();
    }

    public function testModificationCamion(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        $data = [
            'capacite' => 1500,
            'type' => 'benne'
        ];

        ob_start();
        \App\Controllers\CamionController::update(self::$camionId, $data);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals('benne', $response['camion']['type']);
    }
}