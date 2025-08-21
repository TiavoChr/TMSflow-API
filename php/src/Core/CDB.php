<?php

// declare(strict_types=1); // ← optionnel mais recommandé

namespace App\Core;

use PDO;
use PDOException;
use App\Config\CConfig;

require_once __DIR__ . '/../Config/CConfig.php';

class CDB {
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO {
        if (self::$pdo === null) {
            $config = CConfig::getInstance();

            $host = $config->get('db.host');
            $dbname = $config->get('db.name');
            $user = $config->get('db.user');
            $pass = $config->get('db.pass');
            $charset = $config->get('db.charset', 'utf8mb4');

            $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

            try {
                self::$pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]);
            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): ?array {
        try {
            $stmt = self::getConnection()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            self::logError($e->getMessage(), $sql);
            return null;
        }
    }

    public static function execute(string $sql, array $params = []): bool {
        try {
            $stmt = self::getConnection()->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            self::logError($e->getMessage(), $sql);
            return false;
        }
    }

    public static function lastInsertId(): ?string {
        return self::getConnection()->lastInsertId();
    }

    public static function beginTransaction(): void {
        self::getConnection()->beginTransaction();
    }

    public static function commit(): void {
        self::getConnection()->commit();
    }

    public static function rollback(): void {
        self::getConnection()->rollBack();
    }

    private static function logError(string $message, string $query): void {
        $log = sprintf("[%s] ERREUR SQL : %s | Requête : %s\n", date('Y-m-d H:i:s'), $message, $query);
        file_put_contents(__DIR__ . '/../../logs/db_errors.log', $log, FILE_APPEND);
    }
}
