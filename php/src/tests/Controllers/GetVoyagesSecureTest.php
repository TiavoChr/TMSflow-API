<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class GetVoyagesSecureTest extends TestCase
{
    private static string $token;
    private static string $numeroVoyage;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer utilisateur test (exploitant)
        $uniq = uniqid();
        $login = 'voyageur_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Voyager', 'Test', $login, $email, password_hash('test123', PASSWORD_DEFAULT), 'exploitant']);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Créer camion
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute(['VOY-' . uniqid(), 1000, 'fourgon']);
        $camionId = $pdo->lastInsertId();

        // Créer chauffeur
        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur Voyage')")->execute();
        $chauffeurId = $pdo->lastInsertId();

        // Créer un voyage
        self::$numeroVoyage = 'VOYAGE-' . uniqid();
        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                       VALUES (?, NOW(), ?, ?, 'planifiee')")
            ->execute([self::$numeroVoyage, $camionId, $chauffeurId]);
    }

    public function testGetVoyagesWithValidToken(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        ob_start();
        \App\Controllers\VoyageController::getAll();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $this->assertNotEmpty($response);

        $voyageNombres = array_column($response, 'numero');
        $this->assertContains(self::$numeroVoyage, $voyageNombres);
    }
}