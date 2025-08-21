<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class DeletePositionSecureTest extends TestCase
{
    private static string $adminToken;
    private static int $positionId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer utilisateur admin
        $uniq = uniqid();
        $login = 'admin_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Admin', 'Delete', $login, $email, password_hash('admin123', PASSWORD_DEFAULT), 'admin']);

        self::$adminToken = JWTService::encode([
            'id' => $pdo->lastInsertId(),
            'login' => $login,
            'role' => 'admin'
        ]);

        // Créer un voyage
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute(['DEL-' . uniqid(), 1000, 'fourgon']);
        $camionId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur DELETE')")->execute();
        $chauffeurId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                       VALUES (?, NOW(), ?, ?, 'planifiee')")
            ->execute(['DEL-' . uniqid(), $camionId, $chauffeurId]);
        $voyageId = $pdo->lastInsertId();

        // Créer la position à supprimer
        $pdo->prepare("INSERT INTO positions (id_voyage, adresse, poids, volume, colis, date_livraison, statut)
                       VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute([$voyageId, 'Position à supprimer', 100.0, 1.2, 3, date('Y-m-d H:i:s'), 'en_attente']);

        self::$positionId = $pdo->lastInsertId();
    }

    public function testDeletePositionAsAdmin(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$adminToken;

        ob_start();
        \App\Controllers\PositionController::delete(self::$positionId);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
    }
}