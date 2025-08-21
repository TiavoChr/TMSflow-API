<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CPosition;
use App\Core\CDB;

class CPositionTest extends TestCase
{
    private static int $voyageId;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        $immat = 'TEST-' . uniqid();
        $pdo->prepare("INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)")
            ->execute([$immat, 1000, 'fourgon']);
        $idCamion = $pdo->lastInsertId();

        $pdo->prepare("INSERT INTO chauffeurs (nom) VALUES ('Chauffeur TEST')")->execute();
        $idChauffeur = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut)
                               VALUES (?, NOW(), ?, ?, 'planifiee')");
        $stmt->execute(['TEST-' . uniqid(), $idCamion, $idChauffeur]);
        self::$voyageId = $pdo->lastInsertId();
    }

    public function testCreateAndSavePosition(): void
    {
        $position = new CPosition([
            'id_voyage' => self::$voyageId,
            'adresse' => '42 Rue des Tests',
            'adresse2' => 'Bâtiment B',
            'numero' => '42B',
            'code_postal' => '75001',
            'type' => 'livraison',
            'nom_destinataire' => 'Jean Dupont',
            'telephone_destinataire' => '0600000000',
            'mail_destinataire' => 'client@example.com',
            'expediteur' => 'Expéditeur TEST',
            'poids' => 250.5,
            'volume' => 1.2,
            'colis' => 4,
            'date_livraison' => date('Y-m-d H:i:s'),
            'statut' => 'en_attente',
            'remarques' => 'Livrer avant 17h'
        ]);

        $result = $position->save();

        $this->assertTrue($result);
        $this->assertNotNull($position->getId());
    }

    public function testGetById(): void
    {
        $pdo = CDB::getConnection();
        $id = $pdo->query("SELECT id FROM positions ORDER BY id DESC LIMIT 1")->fetchColumn();

        $position = CPosition::getById((int)$id);

        $this->assertInstanceOf(CPosition::class, $position);
        $this->assertEquals('42 Rue des Tests', $position->getAdresse());
        $this->assertEquals('Bâtiment B', $position->toArray()['adresse2']);
        $this->assertEquals('42B', $position->toArray()['numero']);
        $this->assertEquals('75001', $position->toArray()['code_postal']);
        $this->assertEquals('livraison', $position->toArray()['type']);
        $this->assertEquals('Jean Dupont', $position->toArray()['nom_destinataire']);
        $this->assertEquals('0600000000', $position->toArray()['telephone_destinataire']);
        $this->assertEquals('client@example.com', $position->toArray()['mail_destinataire']);
    }
}