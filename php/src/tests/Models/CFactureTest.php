<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CFacture;
use App\Core\CDB;

class CFactureTest extends TestCase
{
    private static int $factureId;
    private static string $tiersTest;

    public static function setUpBeforeClass(): void
    {
        self::$tiersTest = 'Client Test ' . uniqid();
    }

    public function testCreateFacture(): void
    {
        $facture = new CFacture([
            'numero' => 'F-' . uniqid(),
            'date_emission' => date('Y-m-d H:i:s'),
            'montant_ht' => 250.0,
            'tva' => 50.0,
            'total_ttc' => 300.0,
            'tiers_facture' => self::$tiersTest
        ]);


        $result = $facture->save();

        $this->assertTrue($result);
        $this->assertNotNull($facture->getId());

        self::$factureId = $facture->getId();
    }

    public function testGetFacture(): void
    {
        $facture = CFacture::getById(self::$factureId);

        $this->assertInstanceOf(CFacture::class, $facture);
        $this->assertEquals(self::$tiersTest, $facture->getTiersFacture());
        $this->assertEquals(250.0, $facture->getMontantHT());
        $this->assertEquals(50.0, $facture->getTVA());
        $this->assertEquals(300.0, $facture->getTotalTTC());
    }

    public function testToArray(): void
    {
        $facture = CFacture::getById(self::$factureId);
        $data = $facture->toArray();

        $this->assertIsArray($data);
        $this->assertEquals(self::$factureId, $data['id']);
        $this->assertEquals(300.0, $data['total_ttc']);
        $this->assertArrayHasKey('numero', $data);
        $this->assertStringStartsWith('F-', $data['numero']);
    }
}
