<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CLog {
    protected ?int $id = null;
    protected int $id_utilisateur;
    protected string $date_heure;
    protected string $message;
    protected string $type;
    protected bool $superadmin;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->id_utilisateur = $data['id_utilisateur'];
        $this->date_heure = $data['date_heure'] ?? date('Y-m-d H:i:s');
        $this->message = $data['message'];
        $this->type = $data['type'];
        $this->superadmin = (bool)($data['superadmin'] ?? false);
    }

    public function save(): bool {
        $pdo = CDB::getConnection();
        $sql = "INSERT INTO logs (id_utilisateur, date_heure, message, type, superadmin)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $this->id_utilisateur,
            $this->date_heure,
            $this->message,
            $this->type,
            (int)$this->superadmin
        ]);
    }

    public static function getRecent(int $limit = 10): array {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM logs ORDER BY date_heure DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'id_utilisateur' => $this->id_utilisateur,
            'date_heure' => $this->date_heure,
            'message' => $this->message,
            'type' => $this->type,
            'superadmin' => $this->superadmin
        ];
    }

    public static function getAll(): array {
        $pdo = \App\Core\CDB::getConnection();
        $stmt = $pdo->query("SELECT * FROM logs");
        $results = [];

        while ($row = $stmt->fetch()) {
            $results[] = new CLog($row);
        }

        return $results;
    }

}
