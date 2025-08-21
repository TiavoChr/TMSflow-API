<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class DeleteVoyageSecureTest extends TestCase
{
    private static string $adminToken;
    private static int $voyageId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un utilisateur admin
        $uniq = uniqid();
        $login = 'admin_delvoy_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Admin', 'DelVoyage', $login, $email, password_hash('admin123', PASSWORD_DEFAULT), 'admin']);

        self::$adminToken = JWTService::encode([
            'id' => $pdo->lastInsertId(),
            'login' => $login,
            'role' => 'admin'
        ]);

        // Camion + Chauffeur
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type)
                       VALUES (?, ?, ?)")
            ->execute(['DEL-' . uniqid(), 1000, 'fourgon']);
        $camionId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur Delete')")->execute();
        $chauffeurId = $pdo->lastInsertId();

        // Voyage
        $numero = 'DELVOY-' . uniqid();
        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                       VALUES (?, NOW(), ?, ?, 'planifiee')")
            ->execute([$numero, $camionId, $chauffeurId]);

        self::$voyageId = $pdo->lastInsertId();
    }

    public function testDeleteVoyageAsAdmin(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\VoyageController::delete(self::$voyageId);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
    }
}