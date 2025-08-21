<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CUtilisateur;
use App\Core\CDB;

class CUtilisateurTest extends TestCase
{
    private static string $testEmail;

    public static function setUpBeforeClass(): void
    {
        self::$testEmail = 'utilisateur.test.' . uniqid() . '@example.com';
    }

    public function testCreateUtilisateur(): void
    {
        $utilisateur = new CUtilisateur([
            'nom' => 'Utilisateur',
            'prenom' => 'Test',
            'login' => 'testuser_' . rand(1000, 9999),
            'email' => self::$testEmail,
            'mot_de_passe' => password_hash('motdepasse', PASSWORD_DEFAULT),
            'role' => 'exploitant'
        ]);


        $result = $utilisateur->save();

        $this->assertTrue($result);
        $this->assertNotNull($utilisateur->getId());
    }

    public function testGetByEmail(): void
    {
        $utilisateur = CUtilisateur::getByEmail(self::$testEmail);

        $this->assertInstanceOf(CUtilisateur::class, $utilisateur);
        $this->assertEquals(self::$testEmail, $utilisateur->getEmail());
    }

    public function testRoleIsCorrect(): void
    {
        $utilisateur = CUtilisateur::getByEmail(self::$testEmail);
        $this->assertEquals('exploitant', $utilisateur->getRole());
    }

    public function testToArray(): void
    {
        $utilisateur = CUtilisateur::getByEmail(self::$testEmail);
        $array = $utilisateur->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('email', $array);
        $this->assertEquals(self::$testEmail, $array['email']);
        $this->assertArrayHasKey('login', $array);
        $this->assertArrayHasKey('prenom', $array);
        $this->assertNotEmpty($array['login']);
    }
}
