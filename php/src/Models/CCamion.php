<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CCamion {
    protected ?int $id = null;
    protected string $immatriculation;
    protected ?float $capacite;
    protected ?string $type;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->immatriculation = $data['immatriculation'];
        $this->capacite = $data['capacite'] ?? null;
        $this->type = $data['type'] ?? null;
    }

    public function save(): bool {
        $pdo = CDB::getConnection();

        if ($this->id === null) {
            $sql = "INSERT INTO camions (immatriculation, capacite, type) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([$this->immatriculation, $this->capacite, $this->type]);
            if ($success) {
                $this->id = $pdo->lastInsertId();
            }
            return $success;
        } else {
            $sql = "UPDATE camions SET immatriculation = ?, capacite = ?, type = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$this->immatriculation, $this->capacite, $this->type, $this->id]);
        }
    }

    public static function getById(int $id): ?CCamion {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM camions WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new CCamion($data) : null;
    }

    public function getId(): ?int { return $this->id; }
    public function getImmatriculation(): string { return $this->immatriculation; }
    public function getCapacite(): ?float { return $this->capacite; }
    public function getType(): ?string { return $this->type; }

    public function setType(string $type): void {
        $this->type = $type;
    }

    public function setCapacite(float $capacite): void {
        $this->capacite = $capacite;
    }



    public function toArray(): array {
        return [
            'id' => $this->id,
            'immatriculation' => $this->immatriculation,
            'capacite' => $this->capacite,
            'type' => $this->type
        ];
    }

    public static function getAll(): array {
        $pdo = \App\Core\CDB::getConnection();
        $stmt = $pdo->query("SELECT * FROM camions");
        $results = [];

        while ($row = $stmt->fetch()) {
            $results[] = new CCamion($row);
        }

        return $results;
    }

    

}
