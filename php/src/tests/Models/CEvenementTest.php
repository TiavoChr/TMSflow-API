<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CEvenement;
use App\Core\CDB;

class CEvenementTest extends TestCase
{
    private static int $positionId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute(['EVT-' . uniqid(), 500, 'test']);
        $idCamion = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur EVT')")->execute();
        $idChauffeur = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut) VALUES (?, ?, ?, ?, ?)")
            ->execute(['V-EVT-' . uniqid(), date('Y-m-d'), $idCamion, $idChauffeur, 'planifiee']);
        $idVoyage = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO positions (id_voyage, adresse, expediteur, poids, volume, colis, date_livraison, statut)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$idVoyage, 'Adresse test', 'Expéditeur', 100, 2.5, 3, date('Y-m-d H:i:s'), 'en_attente']);
        self::$positionId = $pdo->lastInsertId();
    }

    public function testCreateEvenement(): void
    {
        $evt = new CEvenement([
            'id_position' => self::$positionId,
            'code' => 'LIVRE',
            'libelle' => 'Position livrée',
            'description' => 'Colis livré sans problème',
            'type' => 'info'
        ]);

        $this->assertTrue($evt->save());
    }

    public function testGetByPosition(): void
    {
        $evts = CEvenement::getByPosition(self::$positionId);
        $this->assertIsArray($evts);
        $this->assertNotEmpty($evts);
        $this->assertEquals('LIVRE', $evts[0]['code']);
    }
}