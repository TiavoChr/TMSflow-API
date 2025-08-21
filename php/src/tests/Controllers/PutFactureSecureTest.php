<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class PutFactureSecureTest extends TestCase
{
    private static string $token;
    private static int $factureId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        $uniq = uniqid();
        $login = 'facture_edit_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, 'exploitant')")
            ->execute(['Test', 'Edit', $login, $email, password_hash('test123', PASSWORD_DEFAULT)]);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'exploitant'
        ]);

        // Créer une facture déjà validée
        $pdo->prepare("INSERT INTO factures (date_emission, montant_ht, tva, total_ttc, tiers_facture, est_validee)
                       VALUES (?, ?, ?, ?, ?, 1)")
            ->execute([date('Y-m-d'), 200.0, 40.0, 240.0, 'Client Valide']);

        self::$factureId = $pdo->lastInsertId();
    }

    public function testModificationFactureValideeEchoue(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        $updateData = [
            'montant_ht' => 300.0,
            'tva' => 60.0,
            'total_ttc' => 360.0
        ];

        ob_start();
        \App\Controllers\FactureController::update(self::$factureId, $updateData);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('error', $response);
        $this->assertEquals('Impossible de modifier une facture validée', $response['error']);
    }
}