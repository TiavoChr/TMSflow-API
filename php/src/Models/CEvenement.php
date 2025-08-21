<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CEvenement {
    protected ?int $id = null;
    protected int $id_position;
    protected string $code;
    protected string $libelle;
    protected ?string $description;
    protected string $type;
    protected string $date_heure;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->id_position = $data['id_position'];
        $this->code = $data['code'];
        $this->libelle = $data['libelle'];
        $this->description = $data['description'] ?? null;
        $this->type = $data['type'];
        $this->date_heure = $data['date_heure'] ?? date('Y-m-d H:i:s');
    }

    public function save(): bool {
        $pdo = CDB::getConnection();
        $sql = "INSERT INTO evenements (id_position, code, libelle, description, type, date_heure)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $this->id_position,
            $this->code,
            $this->libelle,
            $this->description,
            $this->type,
            $this->date_heure
        ]);
    }

    public static function getByPosition(int $id_position): array {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM evenements WHERE id_position = ? ORDER BY date_heure ASC");
        $stmt->execute([$id_position]);
        return $stmt->fetchAll();
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'id_position' => $this->id_position,
            'code' => $this->code,
            'libelle' => $this->libelle,
            'description' => $this->description,
            'type' => $this->type,
            'date_heure' => $this->date_heure
        ];
    }
}