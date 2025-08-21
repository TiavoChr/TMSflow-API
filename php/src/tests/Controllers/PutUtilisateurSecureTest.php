<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;
use App\Models\CUtilisateur;

class PutUtilisateurSecureTest extends TestCase
{
    private static string $adminToken;
    private static int $utilisateurId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un administrateur
        $uniq = uniqid();
        $adminLogin = 'admin_' . $uniq;
        $adminEmail = $adminLogin . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Admin', 'PUT', ?, ?, ?, 'admin')")
            ->execute([$adminLogin, $adminEmail, password_hash('adminpass', PASSWORD_DEFAULT)]);

        $adminId = $pdo->lastInsertId();

        self::$adminToken = JWTService::encode([
            'id' => $adminId,
            'login' => $adminLogin,
            'role' => 'admin'
        ]);

        // Créer un utilisateur à modifier
        $login = 'modif_' . uniqid();
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES ('Ancien', 'Nom', ?, ?, ?, 'exploitant')")
            ->execute([$login, $email, password_hash('testpass', PASSWORD_DEFAULT)]);

        self::$utilisateurId = $pdo->lastInsertId();
    }

    public function testModificationUtilisateur(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        $updateData = [
            'nom' => 'Modifié',
            'prenom' => 'Utilisateur',
            'email' => 'modifie_' . rand(1000, 9999) . '@example.com'
        ];

        ob_start();
        \App\Controllers\UtilisateurController::update(self::$utilisateurId, $updateData);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals('Modifié', $response['utilisateur']['nom']);
    }
}