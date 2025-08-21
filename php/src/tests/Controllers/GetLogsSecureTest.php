<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Core\CDB;
use App\Services\JWTService;

class GetLogsSecureTest extends TestCase
{
    private static string $token;
    private static int $logId;
    private static string $messageTest;

    public static function setUpBeforeClass(): void
    {
        $pdo = CDB::getConnection();

        // Créer un superadmin
        $uniq = uniqid();
        $login = 'superlog_' . $uniq;
        $email = $login . '@example.com';

        $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                       VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Super', 'Log', $login, $email, password_hash('logadmin', PASSWORD_DEFAULT), 'superadmin']);

        $userId = $pdo->lastInsertId();

        self::$token = JWTService::encode([
            'id' => $userId,
            'login' => $login,
            'role' => 'superadmin'
        ]);

        self::$messageTest = 'Log test ' . uniqid();

        // Insérer un log
        $stmt = $pdo->prepare("INSERT INTO logs (id_utilisateur, date_heure, message, type, superadmin)
                               VALUES (?, NOW(), ?, ?, ?)");
        $stmt->execute([$userId, self::$messageTest, 'info', true]);

        self::$logId = $pdo->lastInsertId();
    }

    public function testGetLogsAsSuperadmin(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . self::$token;

        ob_start();
        \App\Controllers\LogController::getAll();
        $output = ob_get_clean();

        $response = json_decode($output, true);

        $this->assertIsArray($response);
        $messages = array_column($response, 'message');
        $this->assertContains(self::$messageTest, $messages);
    }
}