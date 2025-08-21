<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CChauffeur;
use App\Core\CDB;

class CChauffeurTest extends TestCase
{
    private static int $chauffeurId;
    private static string $nomTest;
    private static string $prenomTest;
    private static string $numeroPermis;

    public static function setUpBeforeClass(): void
    {
        self::$nomTest = 'Chauffeur ' . uniqid();
        self::$prenomTest = 'Jean';
        self::$numeroPermis = 'PERMIS-' . rand(1000, 9999);
    }

    public function testCreateChauffeur(): void
    {
        $chauffeur = new CChauffeur([
            'nom' => self::$nomTest,
            'prenom' => self::$prenomTest,
            'telephone' => '0600000000',
            'type_permis' => 'B',
            'numero_permis' => self::$numeroPermis,
            'code_pin' => '1234',
            'id_utilisateur' => null
        ]);

        $result = $chauffeur->save();

        $this->assertTrue($result);
        $this->assertNotNull($chauffeur->getId());

        self::$chauffeurId = $chauffeur->getId();
    }

    public function testGetChauffeur(): void
    {
        $chauffeur = CChauffeur::getById(self::$chauffeurId);

        $this->assertInstanceOf(CChauffeur::class, $chauffeur);
        $this->assertEquals(self::$nomTest, $chauffeur->getNom());
        $this->assertEquals(self::$prenomTest, $chauffeur->getPrenom());
        $this->assertEquals('0600000000', $chauffeur->getTelephone());
        $this->assertEquals('B', $chauffeur->getTypePermis());
        $this->assertEquals(self::$numeroPermis, $chauffeur->getNumeroPermis());
        $this->assertEquals('1234', $chauffeur->getCodePin());
    }
}
