<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class GetFactureByIdSecureTest extends TestCase
{
    private static string $token;
    private static int $factureId;
    private static string $tiers;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer utilisateur
        $uniq = uniqid();
        $login = 'get_fact_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Facture', 'Lecteur', $login, $email, password_hash('get123', PASSWORD_DEFAULT), 'exploitant']);

        self::$token = JWTService::encode([
            'id' => $pdo->lastInsertId(),
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Créer facture
        self::$tiers = 'Client GETID ' . uniqid();
        $pdo->prepare("INSERT INTO factures (date_emission, montant_ht, tva, total_ttc, tiers_facture)
                       VALUES (?, ?, ?, ?, ?)")
            ->execute([date('Y-m-d'), 100.0, 20.0, 120.0, self::$tiers]);

        self::$factureId = $pdo->lastInsertId();
    }

    public function testGetFactureById(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        ob_start();
        \App\Controllers\FactureController::getById(self::$factureId);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $this->assertEquals(self::$factureId, $response['id']);
        $this->assertEquals(self::$tiers, $response['tiers_facture']);
        $this->assertEquals(120.0, $response['total_ttc']);
    }
}