<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class PostFacturesSecureTest extends TestCase
{
    private static string $token;
    private static string $tiersFacture;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un utilisateur exploitant
        $uniq = uniqid();
        $login = 'facture_post_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Facture', 'Posteur', $login, $email, password_hash('post123', PASSWORD_DEFAULT), 'exploitant']);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'exploitant'
        ]);

        self::$tiersFacture = 'Client POST ' . uniqid();
    }

    public function testPostFactureCreation(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        $data = [
            'date_emission' => date('Y-m-d'),
            'montant_ht' => 300.0,
            'tva' => 60.0,
            'total_ttc' => 360.0,
            'numero_temp' => 'TMP-' . uniqid(),
            'tiers_facture' => self::$tiersFacture
        ];

        ob_start();
        \App\Controllers\FactureController::create($data);
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('success', $response);
        $this->assertTrue($response['success']);
        $this->assertEquals(self::$tiersFacture, $response['facture']['tiers_facture']);
        $this->assertEquals(360.0, $response['facture']['total_ttc']);
        $this->assertEquals($data['numero_temp'], $response['facture']['numero_temp']);
    }
}