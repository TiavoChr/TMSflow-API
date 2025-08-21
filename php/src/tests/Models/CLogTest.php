<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CLog;
use App\Core\CDB;

class CLogTest extends TestCase
{
    private static int $utilisateurId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        $email = 'logtest_' . uniqid() . '@example.com';
        $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)")
            ->execute(['Logger', $email, password_hash('123456', PASSWORD_DEFAULT), 'admin']);

        self::$utilisateurId = $pdo->lastInsertId();
    }

    public function testLogCreation(): void
    {
        $log = new CLog([
            'id_utilisateur' => self::$utilisateurId,
            'message' => 'Connexion à l\'interface admin',
            'type' => 'info',
            'superadmin' => false
        ]);

        $this->assertTrue($log->save());
    }

    public function testLogToArray(): void
    {
        $log = new CLog([
            'id_utilisateur' => self::$utilisateurId,
            'message' => 'Action critique',
            'type' => 'erreur',
            'superadmin' => true
        ]);

        $log->save();
        $data = $log->toArray();

        $this->assertIsArray($data);
        $this->assertEquals('erreur', $data['type']);
        $this->assertTrue($data['superadmin']);
    }
}
