<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class PostVoyagesSecureTest extends TestCase
{
    private static string $token;

    private static int $camionId;
    private static int $chauffeurId;
    private static string $numeroVoyage;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer utilisateur exploitant
        $uniq = uniqid();
        $login = 'poster_voyage_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Posteur', 'Voyage', $login, $email, password_hash('voy123', PASSWORD_DEFAULT), 'exploitant']);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Créer camion
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type)
                       VALUES (?, ?, ?)")
            ->execute(['POSTVOY-' . uniqid(), 1500, 'semi']);
        self::$camionId = $pdo->lastInsertId();

        // Créer chauffeur
        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur POST VOY')")->execute();
        self::$chauffeurId = $pdo->lastInsertId();

        self::$numeroVoyage = 'POSTVOYAGE-' . uniqid();
    }

    public function testPostVoyageCreation(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        $data = [
            'numero' => self::$numeroVoyage,
            'date' => date('Y-m-d'),
            'id_camion' => self::$camionId,
            'id_chauffeur' => self::$chauffeurId,
            'statut' => 'planifiee'
        ];

        ob_start();
        \App\Controllers\VoyageController::create($data);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals(self::$numeroVoyage, $response['voyage']['numero']);
    }
}