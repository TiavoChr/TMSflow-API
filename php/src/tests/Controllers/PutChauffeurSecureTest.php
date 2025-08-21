<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class PutChauffeurSecureTest extends TestCase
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
                       VALUES ('Admin', 'PutChauffeur', ?, ?, ?, 'admin')")
            ->execute([$login, $email, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();
        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $login,
            'role' => 'admin'
        ]);

        // Créer un chauffeur à modifier
        $pdo->prepare("INSERT INTO chauffeurs (nom, prenom, telephone, type_permis, numero_permis, code_pin)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Modif', 'Initial', '0707070707', 'B', 'PERM001', '0000']);

        self::$chauffeurId = $pdo->lastInsertId();
    }

    public function testModificationChauffeur(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        $data = [
            'nom' => 'Modif',
            'prenom' => 'MisAJour',
            'telephone' => '0612345678'
        ];

        ob_start();
        \App\Controllers\ChauffeurController::update(self::$chauffeurId, $data);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals('MisAJour', $response['chauffeur']['prenom']);
    }
}