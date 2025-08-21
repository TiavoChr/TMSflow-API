<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CUtilisateur {
    protected ?int $id = null;
    protected string $nom;
    protected string $prenom;
    protected string $login;    
    protected string $email;
    protected string $mot_de_passe;
    protected string $role;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->nom = $data['nom'];
        $this->prenom = $data['prenom'] ?? '';
        $this->login = $data['login'] ?? '';
        $this->email = $data['email'];
        $this->mot_de_passe = $data['mot_de_passe'];
        $this->role = $data['role'];
    }

    public function save(): bool {
        $pdo = CDB::getConnection();

        if ($this->id === null) {
            $sql = "INSERT INTO utilisateurs (nom, prenom, login, email, mot_de_passe, role)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $this->nom,
                $this->prenom,
                $this->login,
                $this->email,
                $this->mot_de_passe,
                $this->role
            ]);
            if ($success) {
                $this->id = $pdo->lastInsertId();
            }
            return $success;
        } else {
            $sql = "UPDATE utilisateurs SET nom = ?, prenom = ?, login = ?, email = ?, mot_de_passe = ?, role = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $this->nom,
                $this->prenom,
                $this->login,
                $this->email,
                $this->mot_de_passe,
                $this->role,
                $this->id
            ]);
        }
    }

    public static function getByEmail(string $email): ?CUtilisateur {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $data = $stmt->fetch();
        return $data ? new CUtilisateur($data) : null;
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getLogin(): string { return $this->login; }
    public function getEmail(): string { return $this->email; }
    public function getMotDePasse(): string { return $this->mot_de_passe; }
    public function getRole(): string { return $this->role; }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'login' => $this->login,
            'email' => $this->email,
            'mot_de_passe' => $this->mot_de_passe,
            'role' => $this->role
        ];
    }

    public static function getByLoginOrEmail(string $value): ?CUtilisateur {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = ? OR email = ?");
        $stmt->execute([$value, $value]);
        $data = $stmt->fetch();
        return $data ? new CUtilisateur($data) : null;
    }

    public static function getAll(): array {
        $pdo = \App\Core\CDB::getConnection();
        $stmt = $pdo->query("SELECT * FROM utilisateurs");
        $results = [];

        while ($row = $stmt->fetch()) {
            $results[] = new CUtilisateur($row);
        }

        return $results;
    }

    public static function getById(int $id): ?CUtilisateur {
        $pdo = \App\Core\CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        return $data ? new CUtilisateur($data) : null;
    }





}
