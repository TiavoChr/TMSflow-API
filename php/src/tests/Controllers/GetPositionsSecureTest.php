<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CPosition;
use App\Services\JWTService;
use App\Core\CDB;

class GetPositionsSecureTest extends TestCase
{
    private static string $token;
    private static ?string $adresseTest = null;


    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Générer un login/email uniques
        $uniq = uniqid();
        $login = 'pos_test_' . $uniq;
        $email = $login . '@example.com';

        // Insèrer un utilisateur test
        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([
                'Test',
                'User',
                $login,
                $email,
                password_hash('pass123', PASSWORD_DEFAULT),
                'exploitant'
            ]);

        // Génère un token JWT
        self::$token = JWTService::encode([
            'id' => $pdo->lastInsertId(),
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Camion unique
        $immat = 'POS-' . uniqid();
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute([$immat, 1000, 'fourgon']);
        $camionId = $pdo->lastInsertId();

        // Chauffeur test
        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur POS')")->execute();
        $chauffeurId = $pdo->lastInsertId();

        // Tournée
        $numeroVoyage = 'VOYAGE-' . uniqid();
        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                       VALUES (?, NOW(), ?, ?, 'planifiee')")
            ->execute([$numeroVoyage, $camionId, $chauffeurId]);
        $voyageId = $pdo->lastInsertId();

        // Position test
        self::$adresseTest = 'Adresse test ' . uniqid();
        $pdo->prepare("INSERT INTO positions (id_voyage, adresse, poids, volume, colis, date_livraison, statut)
                       VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute([$voyageId, self::$adresseTest, 150, 1.1, 2, date('Y-m-d H:i:s'), 'en_attente']);
    }

    public function testGetPositionsWithValidToken(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        ob_start();
        \App\Controllers\PositionController::getAll();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $this->assertNotEmpty($response);
        $this->assertTrue(in_array(self::$adresseTest, array_column($response, 'adresse')));
    }

}
