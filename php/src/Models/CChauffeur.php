<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CChauffeur {
    protected ?int $id = null;
    protected string $nom;
    protected string $prenom;
    protected ?string $telephone = null;
    protected ?string $type_permis = null;
    protected ?string $numero_permis = null;
    protected ?string $code_pin = null;
    protected ?int $id_utilisateur = null;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->nom = $data['nom'];
        $this->prenom = $data['prenom'] ?? '';
        $this->telephone = $data['telephone'] ?? null;
        $this->type_permis = $data['type_permis'] ?? null;
        $this->numero_permis = $data['numero_permis'] ?? null;
        $this->code_pin = $data['code_pin'] ?? null;
        $this->id_utilisateur = $data['id_utilisateur'] ?? null;
    }

    public function save(): bool {
        $pdo = CDB::getConnection();

        if ($this->id === null) {
            $sql = "INSERT INTO chauffeurs (nom, prenom, telephone, type_permis, numero_permis, code_pin, id_utilisateur)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $this->nom,
                $this->prenom,
                $this->telephone,
                $this->type_permis,
                $this->numero_permis,
                $this->code_pin,
                $this->id_utilisateur
            ]);
            if ($success) $this->id = $pdo->lastInsertId();
            return $success;
        } else {
            $sql = "UPDATE chauffeurs SET nom = ?, prenom = ?, telephone = ?, type_permis = ?, numero_permis = ?, code_pin = ?, id_utilisateur = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $this->nom,
                $this->prenom,
                $this->telephone,
                $this->type_permis,
                $this->numero_permis,
                $this->code_pin,
                $this->id_utilisateur,
                $this->id
            ]);
        }
    }

    public static function getById(int $id): ?CChauffeur {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM chauffeurs WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new CChauffeur($data) : null;
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getTelephone(): ?string { return $this->telephone; }
    public function getTypePermis(): ?string { return $this->type_permis; }
    public function getNumeroPermis(): ?string { return $this->numero_permis; }
    public function getCodePin(): ?string { return $this->code_pin; }
    public function getIdUtilisateur(): ?int { return $this->id_utilisateur; }
    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom): void {
        $this->prenom = $prenom;
    }

    public function setTelephone(string $telephone): void {
        $this->telephone = $telephone;
    }

    public function setTypePermis(string $type): void {
        $this->type_permis = $type;
    }

    public function setNumeroPermis(string $numero): void {
        $this->numero_permis = $numero;
    }

    public function setCodePin(string $code): void {
        $this->code_pin = $code;
    }

    public function setIdUtilisateur(?int $id): void {
        $this->id_utilisateur = $id;
    }



    public function toArray(): array {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'telephone' => $this->telephone,
            'type_permis' => $this->type_permis,
            'numero_permis' => $this->numero_permis,
            'code_pin' => $this->code_pin,
            'id_utilisateur' => $this->id_utilisateur
        ];
    }
    public static function getAll(): array {
        $pdo = \App\Core\CDB::getConnection();
        $stmt = $pdo->query("SELECT * FROM chauffeurs");
        $results = [];

        while ($row = $stmt->fetch()) {
            $results[] = new CChauffeur($row);
        }

        return $results;
    }

}
