<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class PostPositionSecureTest extends TestCase
{
    private static string $token;
    private static int $voyageId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        $uniq = uniqid();
        $login = 'poster_' . $uniq;
        $email = $login . '@example.com';

        // Créer utilisateur test
        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Posteur', 'Secure', $login, $email, password_hash('test123', PASSWORD_DEFAULT), 'exploitant']);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Camion
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute(['IMM-' . uniqid(), 1000, 'fourgon']);
        $camionId = $pdo->lastInsertId();

        // Chauffeur
        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur POST')")->execute();
        $chauffeurId = $pdo->lastInsertId();

        // Voyage
        $numero = 'POST-' . uniqid();
        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                       VALUES (?, NOW(), ?, ?, 'planifiee')")
            ->execute([$numero, $camionId, $chauffeurId]);

        self::$voyageId = $pdo->lastInsertId();
    }

    public function testPostPosition(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        $data = [
            'id_voyage' => self::$voyageId,
            'adresse' => '12 Rue des Tests',
            'poids' => 300.5,
            'volume' => 1.5,
            'colis' => 3,
            'date_livraison' => date('Y-m-d H:i:s'),
            'statut' => 'en_attente'
        ];

        ob_start();
        \App\Controllers\PositionController::create($data);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        print_r($response); // Pour debug temporaire

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals('12 Rue des Tests', $response['position']['adresse']);
    }

}