<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CVoyage;
use App\Core\CDB;

class CVoyageTest extends TestCase
{
    private static int $camionId;
    private static int $chauffeurId;
    private static string $date;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Générer un camion unique
        $immat = 'TEST-' . uniqid();
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute([$immat, 1000, 'fourgon']);
        self::$camionId = $pdo->lastInsertId();

        // Ajouter un chauffeur test
        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur de Test')")->execute();
        self::$chauffeurId = $pdo->lastInsertId();

        // Date du jour
        self::$date = date('Y-m-d');
    }

    public function testCreateVoyage(): void
    {
        $voyage = new CVoyage([
            'numero' => 'V-' . uniqid(), //  numéro unique
            'date' => self::$date,
            'id_camion' => self::$camionId,
            'id_chauffeur' => self::$chauffeurId,
            'statut' => 'planifiee'
        ]);

        $result = $voyage->save();

        $this->assertTrue($result);
        $this->assertNotNull($voyage->getId());
        $this->assertNotEmpty($voyage->getNumero());
    }


    public function testGetVoyage(): void
    {
        $pdo = CDB::getConnection();
        $id = $pdo->query("SELECT id FROM voyages ORDER BY id DESC LIMIT 1")->fetchColumn();

        $voyage = CVoyage::getById((int)$id);

        $this->assertInstanceOf(CVoyage::class, $voyage);
        $this->assertEquals(self::$camionId, $voyage->getIdCamion());
        $this->assertEquals(self::$chauffeurId, $voyage->getIdChauffeur());
    }

    public function testStatutIsPlanifiee(): void
    {
        $pdo = CDB::getConnection();
        $id = $pdo->query("SELECT id FROM voyages ORDER BY id DESC LIMIT 1")->fetchColumn();

        $voyage = CVoyage::getById((int)$id);
        $this->assertEquals('planifiee', $voyage->getStatut());
    }

}
