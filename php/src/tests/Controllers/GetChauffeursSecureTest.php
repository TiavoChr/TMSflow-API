<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class GetChauffeursSecureTest extends TestCase
{
    private static string $adminToken;
    private static string $chauffeurNom;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Admin
        $login = 'admin_' . uniqid();
        $email = $login . '@example.com';
        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'ListChauffeur', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);

        // Chauffeur test
        self::$chauffeurNom = 'Chauffeur-' . uniqid();
        $pdo->prepare("INSERT INTO chauffeurs (nom, prenom, telephone, type_permis, numero_permis, code_pin)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([self::$chauffeurNom, 'Jean', '0700000000', 'B', 'XYZ123', '1234']);
    }

    public function testListeChauffeurs(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\ChauffeurController::getAll();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $this->assertNotEmpty($response);

        $noms = array_column($response, 'nom');
        $this->assertContains(self::$chauffeurNom, $noms);
    }
}