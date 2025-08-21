<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Services\LogService;
use App\Models\CUtilisateur;
use App\Core\CDB;

class LogServiceTest extends TestCase
{
    private static int $utilisateurId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Génère un utilisateur pour simuler l’utilisateur courant
        $email = 'logservice_' . uniqid() . '@example.com';
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Logger Service', $email, password_hash('secret', PASSWORD_DEFAULT), 'admin']);

        self::$utilisateurId = $pdo->lastInsertId();
    }

    public function testLogServiceCreatesLog(): void
    {
        $utilisateur = CUtilisateur::getByEmail(
            $this->getEmailById(self::$utilisateurId)
        );

        LogService::log($utilisateur, "Test de log via LogService", "info");

        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM logs WHERE id_utilisateur = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([self::$utilisateurId]);
        $log = $stmt->fetch();

        $this->assertIsArray($log);
        $this->assertEquals("info", $log['type']);
        $this->assertEquals("Test de log via LogService", $log['message']);
    }

    private function getEmailById(int $id): string
    {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT email FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn();
    }
}
