<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CUtilisateur;
use App\Controllers\AuthController;
use App\Services\JWTService;

class AuthControllerTest extends TestCase
{
    private static string $loginTest;
    private static string $mdpTest;

    public static function setUpBeforeClass(): void
    {
        $pdo = \App\Core\CDB::getConnection();

        self::$loginTest = 'testuser_' . rand(1000, 9999);
        self::$mdpTest = 'motdepasse';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role) 
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([
                'Testeur',
                'Unit',
                self::$loginTest,
                self::$loginTest . '@example.com',
                password_hash(self::$mdpTest, PASSWORD_DEFAULT),
                'exploitant'
            ]);
    }

    public function testConnexionReussie(): void
    {
        ob_start();

        AuthController::login([
            'login' => self::$loginTest,
            'mot_de_passe' => self::$mdpTest
        ]);

        $output = ob_get_clean();
        $response = json_decode($output, true);

        $this->assertArrayHasKey('token', $response);
        $this->assertArrayHasKey('utilisateur', $response);
        $this->assertEquals(self::$loginTest, $response['utilisateur']['login']);

        $decoded = JWTService::decode($response['token']);
        $this->assertEquals('exploitant', $decoded['role']);
    }
}