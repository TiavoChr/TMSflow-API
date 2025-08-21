<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\JWTService;
use App\Core\CDB;

class PutPositionSecureTest extends TestCase
{
    private static string $token;
    private static int $positionId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        $uniq = uniqid();
        $login = 'modif_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Modif', 'Test', $login, $email, password_hash('mod123', PASSWORD_DEFAULT), 'exploitant']);

        self::$token = JWTService::encode([
            'id' => $pdo->lastInsertId(),
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Camion
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute(['MODIF-' . uniqid(), 1000, 'fourgon']);
        $camionId = $pdo->lastInsertId();

        // Chauffeur
        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur MODIF')")->execute();
        $chauffeurId = $pdo->lastInsertId();

        // Voyage
        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                       VALUES (?, NOW(), ?, ?, 'planifiee')")
            ->execute(['MODIF-' . uniqid(), $camionId, $chauffeurId]);
        //$voyageId = $pdo->lastInsertId();
        $voyageId = null;

        // Position
        $pdo->prepare("INSERT INTO positions (id_voyage, adresse, poids, volume, colis, date_livraison, statut)
                       VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute([$voyageId, 'Adresse originale', 100.0, 0.8, 2, date('Y-m-d H:i:s'), 'en_attente']);

        self::$positionId = $pdo->lastInsertId();
    }

    public function testPutPositionUpdate(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        $updateData = [
            'adresse' => 'Adresse modifiée',
            'colis' => 4,
            'poids' => 120.5,
            'statut' => 'livree'
        ];

        ob_start();
        \App\Controllers\PositionController::update(self::$positionId, $updateData);
        $output = ob_get_clean();

        echo "\n\nOUTPUT:\n" . $output . "\n\n"; // 🔍 utile en debug

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals('Adresse modifiée', $response['position']['adresse']);
        $this->assertEquals(4, $response['position']['colis']);
        $this->assertEquals(120.5, $response['position']['poids']);
        $this->assertEquals('livree', $response['position']['statut']);
    }


    public function testModificationPositionLiaisonFactureOuTournée(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        $pdo = \App\Core\CDB::getConnection();

        // Crée une facture validée
        $pdo->prepare("INSERT INTO factures (date_emission, montant_ht, tva, total_ttc, tiers_facture, est_validee)
                    VALUES (NOW(), 100, 20, 120, 'ClientX', 1)")->execute();
        $idFacture = $pdo->lastInsertId();

        // Crée une position liée à cette facture
        $pdo->prepare("INSERT INTO positions (id_voyage, id_facture, adresse, poids, volume, colis, date_livraison, statut)
                    VALUES (NULL, ?, 'Non modifiable', 50, 1, 1, NOW(), 'en_attente')")->execute([$idFacture]);
        $idPosition = $pdo->lastInsertId();

        // Appel PUT
        ob_start();
        \App\Controllers\PositionController::update($idPosition, ['adresse' => 'Tentative de modif']);
        $output = ob_get_clean();

        $response = json_decode($output, true);
        $this->assertEquals('Position non modifiable', $response['error']);
    }

}