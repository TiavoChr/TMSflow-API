<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CVoyage {
    protected ?int $id = null;
    protected string $numero;
    protected string $date;
    protected int $id_camion;
    protected int $id_chauffeur;
    protected string $statut;

    const CVOYAGE_CONFIRME = 2;
    const CVOYAGE_ABANDONNE = 3;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->numero = $data['numero'] ?? ''; // 👈 valeur par défaut
        $this->date = $data['date'];
        $this->id_camion = $data['id_camion'];
        $this->id_chauffeur = $data['id_chauffeur'];
        $this->statut = $data['statut'] ?? 'planifiee';
    }

    public function save(): bool {
        $pdo = CDB::getConnection();

        if ($this->id === null) {
            $sql = "INSERT INTO voyages (numero, date, id_camion, id_chauffeur, statut) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $this->numero,
                $this->date,
                $this->id_camion,
                $this->id_chauffeur,
                $this->statut
            ]);
            if ($success) {
                $this->id = $pdo->lastInsertId();
            }
            return $success;
        } else {
            $sql = "UPDATE voyages SET numero = ?, date = ?, id_camion = ?, id_chauffeur = ?, statut = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $this->numero,
                $this->date,
                $this->id_camion,
                $this->id_chauffeur,
                $this->statut,
                $this->id
            ]);
        }
    }

    public static function getById(int $id): ?CVoyage {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM voyages WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new CVoyage($data) : null;
    }

    public function getId(): ?int { return $this->id; }
    public function getNumero(): string { return $this->numero; }
    public function getDate(): string { return $this->date; }
    public function getIdCamion(): int { return $this->id_camion; }
    public function getIdChauffeur(): int { return $this->id_chauffeur; }
    public function getStatut(): string { return $this->statut; }

    
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setNumero(string $numero): void {
        $this->numero = $numero;
    }

    public function setDate(string $date): void {
        $this->date = $date;
    }

    public function setIdCamion(int $id_camion): void {
        $this->id_camion = $id_camion;
    }

    public function setIdChauffeur(int $id_chauffeur): void {
        $this->id_chauffeur = $id_chauffeur;
    }

    public function setStatut(string $statut): void {
        $this->statut = $statut;
    }

    public function estModifiable(): bool {
        return $this->statut === 'en_cours_de_planification';
    }
    public function estSupprimable(): bool {
        return $this->statut === 'en_cours_de_planification';
    }





    public function toArray(): array {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'date' => $this->date,
            'id_camion' => $this->id_camion,
            'id_chauffeur' => $this->id_chauffeur,
            'statut' => $this->statut
        ];
    }

    public static function getAll(): array {
        $pdo = CDB::getConnection();
        $stmt = $pdo->query("SELECT * FROM voyages");
        $results = [];

        while ($row = $stmt->fetch()) {
            $results[] = new CVoyage($row);
        }

        return $results;
    }

    public function delete(): bool {
        if ($this->id === null) return false;

        $pdo = \App\Core\CDB::getConnection();
        $stmt = $pdo->prepare("DELETE FROM voyages WHERE id = ?");
        return $stmt->execute([$this->id]);
    }



}
