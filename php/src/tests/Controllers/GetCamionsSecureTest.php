<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class GetCamionsSecureTest extends TestCase
{
    private static string $adminToken;
    private static string $immatTest;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un administrateur
        $login = 'admin_' . uniqid();
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'List', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);

        // Créer un camion test
        self::$immatTest = 'GTCAMION-' . uniqid();
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type)
                       VALUES (?, ?, ?)")
            ->execute([self::$immatTest, 900, 'fourgon']);
    }

    public function testListeCamions(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\CamionController::getAll();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $this->assertNotEmpty($response);

        $immatriculations = array_column($response, 'immatriculation');
        $this->assertContains(self::$immatTest, $immatriculations);
    }
}