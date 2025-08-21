<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class PutVoyageSecureTest extends TestCase
{
    private static string $token;
    private static int $voyageId;
    private static string $numeroInitial;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un utilisateur exploitant
        $uniq = uniqid();
        $login = 'update_voyage_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Update', 'Voyage', $login, $email, password_hash('update123', PASSWORD_DEFAULT), 'exploitant']);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Camion + Chauffeur
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute(['PUT-' . uniqid(), 1200, 'fourgon']);
        $camionId = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur PUT')")->execute();
        $chauffeurId = $pdo->lastInsertId();

        // Voyage à modifier
        self::$numeroInitial = 'PUTVOYAGE-' . uniqid();
        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                       VALUES (?, NOW(), ?, ?, 'en_cours_de_planification')")
            ->execute([self::$numeroInitial, $camionId, $chauffeurId]);

        self::$voyageId = $pdo->lastInsertId();
    }

    public function testPutVoyageUpdate(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        $newNumero = self::$numeroInitial . '-MOD';

        $updateData = [
            'numero' => $newNumero,
            'statut' => 'en_cours'
        ];

        ob_start();
        \App\Controllers\VoyageController::update(self::$voyageId, $updateData);
        $output = ob_get_clean();

        var_dump($output);

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals($newNumero, $response['voyage']['numero']);
        $this->assertEquals('en_cours', $response['voyage']['statut']);
    }
}