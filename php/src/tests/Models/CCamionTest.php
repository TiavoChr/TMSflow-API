<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CCamion;
use App\Core\CDB;

class CCamionTest extends TestCase
{
    private static int $camionId;
    private static string $immatTest;

    public static function setUpBeforeClass(): void
    {
        self::$immatTest = 'TEST-' . uniqid();
    }

    public function testCreateCamion(): void
    {
        $camion = new CCamion([
            'immatriculation' => self::$immatTest,
            'capacite' => 1200.0,
            'type' => 'fourgon'
        ]);

        $result = $camion->save();

        $this->assertTrue($result);
        $this->assertNotNull($camion->getId());

        self::$camionId = $camion->getId();
    }

    public function testGetCamion(): void
    {
        $camion = CCamion::getById(self::$camionId);

        $this->assertInstanceOf(CCamion::class, $camion);
        $this->assertEquals(self::$immatTest, $camion->getImmatriculation());
        $this->assertEquals(1200.0, $camion->getCapacite());
        $this->assertEquals('fourgon', $camion->getType());
    }

    public function testToArray(): void
    {
        $camion = CCamion::getById(self::$camionId);
        $data = $camion->toArray();

        $this->assertIsArray($data);
        $this->assertEquals(self::$immatTest, $data['immatriculation']);
        $this->assertEquals(1200.0, $data['capacite']);
    }
}
