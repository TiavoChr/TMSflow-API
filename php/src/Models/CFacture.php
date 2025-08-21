<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CFacture {
    protected ?int $id = null;
    protected string $numero; 
    protected string $date_emission;
    protected float $montant_ht;
    protected float $tva;
    protected float $total_ttc;
    protected string $tiers_facture;
    protected ?string $numero_temp = null;
    protected bool $est_validee = false;



    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->numero = $data['numero'] ?? ''; // Valeur par défaut
        $this->date_emission = $data['date_emission'];
        $this->montant_ht = $data['montant_ht'];
        $this->tva = $data['tva'];
        $this->total_ttc = $data['total_ttc'];
        $this->tiers_facture = $data['tiers_facture'];
        $this->numero_temp = $data['numero_temp'] ?? null;
        $this->est_validee = (bool)($data['est_validee'] ?? false);

    }

    public function save(): bool {
        $pdo = CDB::getConnection();

        if ($this->id === null) {
            $sql = "INSERT INTO factures (numero, date_emission, montant_ht, tva, total_ttc, tiers_facture)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $this->numero,
                $this->date_emission,
                $this->montant_ht,
                $this->tva,
                $this->total_ttc,
                $this->tiers_facture
            ]);
            if ($success) {
                $this->id = $pdo->lastInsertId();
            }
            return $success;
        } else {
            $sql = "UPDATE factures SET numero = ?, date_emission = ?, montant_ht = ?, tva = ?, total_ttc = ?, tiers_facture = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $this->numero,
                $this->date_emission,
                $this->montant_ht,
                $this->tva,
                $this->total_ttc,
                $this->tiers_facture,
                $this->id
            ]);
        }
    }

    public static function getById(int $id): ?CFacture {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM factures WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new CFacture($data) : null;
    }

    public function getId(): ?int { return $this->id; }
    public function getNumero(): string { return $this->numero; }
    public function getDateEmission(): string { return $this->date_emission; }
    public function getMontantHT(): float { return $this->montant_ht; }
    public function getTVA(): float { return $this->tva; }
    public function getTotalTTC(): float { return $this->total_ttc; }
    public function getTiersFacture(): string { return $this->tiers_facture; }

    public function getNumeroTemp(): ?string { return $this->numero_temp; }
    public function setNumeroTemp(?string $num): void { $this->numero_temp = $num; }
    public function isValidee(): bool { return $this->est_validee; }
    public function setEstValidee(bool $etat): void { $this->est_validee = $etat; }



    public function toArray(): array {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'numero_temp' => $this->numero_temp,
            'date_emission' => $this->date_emission,
            'montant_ht' => $this->montant_ht,
            'tva' => $this->tva,
            'total_ttc' => $this->total_ttc,
            'est_validee' => $this->est_validee,
            'tiers_facture' => $this->tiers_facture
        ];
    }

    public static function getAll(): array {
        $pdo = \App\Core\CDB::getConnection();
        $stmt = $pdo->query("SELECT * FROM factures");
        $results = [];

        while ($row = $stmt->fetch()) {
            $results[] = new CFacture($row);
        }

        return $results;
    }

}
