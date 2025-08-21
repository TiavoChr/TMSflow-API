<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class GetFacturesSecureTest extends TestCase
{
    private static string $token;
    private static string $tiersTest;
    private static int $factureId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer utilisateur (exploitant)
        $uniq = uniqid();
        $login = 'facture_user_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Facture', 'User', $login, $email, password_hash('facture123', PASSWORD_DEFAULT), 'exploitant']);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'exploitant'
        ]);

        self::$tiersTest = 'Client Tiers ' . uniqid();

        // Créer une facture de test
        $pdo->prepare("INSERT INTO factures (date_emission, montant_ht, tva, total_ttc, tiers_facture, numero_temp)
                       VALUES (?, ?, ?, ?, ?)")
            ->execute([date('Y-m-d'), 200, 40, 240, self::$tiersTest, 'GETID-TMP-' . uniqid()]);

        self::$factureId = $pdo->lastInsertId();
    }

    public function testGetFacturesWithToken(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        ob_start();
        \App\Controllers\FactureController::getAll();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $this->assertNotEmpty($response);

        $tiersList = array_column($response, 'tiers_facture');
        $this->assertContains(self::$tiersTest, $tiersList);
        $this->assertEquals('GETID-TMP-', substr($response['numero_temp'], 0, 10));
    }
}