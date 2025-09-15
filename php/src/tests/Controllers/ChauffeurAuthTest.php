<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Models\CChauffeur;
use App\Controllers\ChauffeurAuthController;
use App\Core\CDB;

class ChauffeurAuthTest extends TestCase
{
    private static string $testCodePin;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();
        self::$testCodePin = str_pad(strval(rand(1000, 9999)), 4, '0', STR_PAD_LEFT); // un PIN 4 chiffres


        // Insertion d'un chauffeur test
        $stmt = $pdo->prepare("INSERT INTO chauffeurs (nom, prenom, code_pin) VALUES (?, ?, ?)");
        $stmt->execute(['TestNom', 'TestPrenom', self::$testCodePin]);
    }

    public function testConnexionChauffeurReussie(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['CONTENT_TYPE'] = 'application/json';

        $data = json_encode(['code_pin' => self::$testCodePin]);
        file_put_contents('php://memory', $data);
        
        // Rediriger php://input
        stream_wrapper_unregister('php');
        stream_wrapper_register('php', MemoryStream::class);
        MemoryStream::$data = $data;

        ob_start();
        ChauffeurAuthController::login();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertArrayHasKey('token', $response);
        $this->assertArrayHasKey('chauffeur', $response);
        $this->assertEquals('TestNom', $response['chauffeur']['nom']);
    }
}

// Simule un flux php://input pour les tests
class MemoryStream {
    public static $data;
    public $position;

    public function stream_open($path, $mode, $options, &$opened_path) {
        $this->position = 0;
        return true;
    }

    public function stream_read($count) {
        $ret = substr(self::$data, $this->position, $count);
        $this->position += strlen($ret);
        return $ret;
    }

    public function stream_eof() {
        return $this->position >= strlen(self::$data);
    }

    public function stream_stat() {
        return [];
    }

    public function stream_seek($offset, $whence) {
        if ($whence === SEEK_SET) {
            $this->position = $offset;
            return true;
        }
        return false;
    }
}
