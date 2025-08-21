<?php

namespace App\Models;

use App\Core\CDB;
use PDO;

class CPosition {
    protected ?int $id = null;
    protected ?int $id_voyage = null;

    protected ?int $id_facture = null;
    protected string $adresse;
    protected ?string $adresse2 = null;
    protected ?string $numero = null;
    protected ?string $code_postal = null;
    protected ?string $type = null;
    protected ?string $nom_destinataire = null;
    protected ?string $telephone_destinataire = null;
    protected ?string $mail_destinataire = null;
    protected ?string $expediteur;
    protected float $poids;
    protected float $volume;
    protected int $colis;
    protected string $date_livraison;
    protected string $statut;
    protected ?string $remarques;

    public function getId(): ?int { return $this->id; }

    public function getIdVoyage(): int { return $this->id_voyage; }
    public function setIdVoyage(int $id): void { $this->id_voyage = $id; }

    public function getIdFacture(): ?int { return $this->id_facture; }
    public function setIdFacture(?int $id): void { $this->id_facture = $id; }

    public function getAdresse(): string { return $this->adresse; }
    public function setAdresse(string $adresse): void { $this->adresse = $adresse; }

    public function getAdresse2(): ?string { return $this->adresse2; }
    public function setAdresse2(?string $adresse2): void { $this->adresse2 = $adresse2; }

    public function getNumero(): ?string { return $this->numero; }
    public function setNumero(?string $numero): void { $this->numero = $numero; }

    public function getCodePostal(): ?string { return $this->code_postal; }
    public function setCodePostal(?string $code_postal): void { $this->code_postal = $code_postal; }

    public function getType(): ?string { return $this->type; }
    public function setType(?string $type): void { $this->type = $type; }

    public function getNomDestinataire(): ?string { return $this->nom_destinataire; }
    public function setNomDestinataire(?string $nom_destinataire): void { $this->nom_destinataire = $nom_destinataire; }

    public function getTelephoneDestinataire(): ?string { return $this->telephone_destinataire; }
    public function setTelephoneDestinataire(?string $telephone_destinataire): void { $this->telephone_destinataire = $telephone_destinataire; }

    public function getMailDestinataire(): ?string { return $this->mail_destinataire; }
    public function setMailDestinataire(?string $mail_destinataire): void { $this->mail_destinataire = $mail_destinataire; }

    public function getExpediteur(): ?string { return $this->expediteur; }
    public function setExpediteur(?string $expediteur): void { $this->expediteur = $expediteur; }

    public function getPoids(): float { return $this->poids; }
    public function setPoids(float $poids): void { $this->poids = $poids; }

    public function getVolume(): float { return $this->volume; }
    public function setVolume(float $volume): void { $this->volume = $volume; }

    public function getColis(): int { return $this->colis; }
    public function setColis(int $colis): void { $this->colis = $colis; }

    public function getDateLivraison(): string { return $this->date_livraison; }
    public function setDateLivraison(string $date): void { $this->date_livraison = $date; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): void { $this->statut = $statut; }

    public function getRemarques(): ?string { return $this->remarques; }
    public function setRemarques(?string $remarques): void { $this->remarques = $remarques; }


    public function __construct(array $data) {
        $this->id = $data['id'] ?? null;
        $this->id_voyage = $data['id_voyage'];
        $this->id_facture = $data['id_facture'] ?? null;
        $this->adresse = $data['adresse'];
        $this->adresse2 = $data['adresse2'] ?? null;
        $this->numero = $data['numero'] ?? null;
        $this->code_postal = $data['code_postal'] ?? null;
        $this->type = $data['type'] ?? null;
        $this->nom_destinataire = $data['nom_destinataire'] ?? null;
        $this->telephone_destinataire = $data['telephone_destinataire'] ?? null;
        $this->mail_destinataire = $data['mail_destinataire'] ?? null;
        $this->expediteur = $data['expediteur'] ?? null;
        $this->poids = $data['poids'];
        $this->volume = $data['volume'];
        $this->colis = $data['colis'];
        $this->date_livraison = $data['date_livraison'];
        $this->statut = $data['statut'] ?? 'en_attente';
        $this->remarques = $data['remarques'] ?? null;
    }

    public function save(): bool {
        $pdo = CDB::getConnection();

        if ($this->id === null) {
            $sql = "INSERT INTO positions (id_voyage, id_facture, adresse, adresse2, numero, code_postal, type,
                    nom_destinataire, telephone_destinataire, mail_destinataire, expediteur, poids, volume, colis,
                    date_livraison, statut, remarques)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                $this->id_voyage, $this->id_facture, $this->adresse, $this->adresse2, $this->numero, $this->code_postal,
                $this->type, $this->nom_destinataire, $this->telephone_destinataire, $this->mail_destinataire,
                $this->expediteur, $this->poids, $this->volume, $this->colis, $this->date_livraison, $this->statut, $this->remarques
            ]);
            if ($success) {
                $this->id = $pdo->lastInsertId();
            }
            return $success;
        } else {
            return $this->update();
        }
    }

    public function update(): bool {
        $pdo = CDB::getConnection();
        $sql = "UPDATE positions SET id_voyage = ?, id_facture = ?, adresse = ?, adresse2 = ?, numero = ?, code_postal = ?, type = ?,
                nom_destinataire = ?, telephone_destinataire = ?, mail_destinataire = ?, expediteur = ?, poids = ?, volume = ?, colis = ?,
                date_livraison = ?, statut = ?, remarques = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $this->id_voyage, $this->id_facture, $this->adresse, $this->adresse2, $this->numero, $this->code_postal,
            $this->type, $this->nom_destinataire, $this->telephone_destinataire, $this->mail_destinataire,
            $this->expediteur, $this->poids, $this->volume, $this->colis, $this->date_livraison, $this->statut,
            $this->remarques, $this->id
        ]);
    }

    public static function getById(int $id): ?CPosition {
        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM positions WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new CPosition($data) : null;
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'id_voyage' => $this->id_voyage,
            'id_facture' => $this->id_facture,
            'adresse' => $this->adresse,
            'adresse2' => $this->adresse2,
            'numero' => $this->numero,
            'code_postal' => $this->code_postal,
            'type' => $this->type,
            'nom_destinataire' => $this->nom_destinataire,
            'telephone_destinataire' => $this->telephone_destinataire,
            'mail_destinataire' => $this->mail_destinataire,
            'expediteur' => $this->expediteur,
            'poids' => $this->poids,
            'volume' => $this->volume,
            'colis' => $this->colis,
            'date_livraison' => $this->date_livraison,
            'statut' => $this->statut,
            'remarques' => $this->remarques
        ];
    }

    public static function getAll(): array {
        $pdo = CDB::getConnection();
        $stmt = $pdo->query("SELECT * FROM positions");
        
        $results = [];
        while ($row = $stmt->fetch()) {
            $results[] = new CPosition($row);
        }
        return $results;
    }

    public function delete(): bool {
        if ($this->id === null) return false;

        $pdo = CDB::getConnection();
        $stmt = $pdo->prepare("DELETE FROM positions WHERE id = ?");
        return $stmt->execute([$this->id]);
    }

    public function estModifiable(): bool {
        if ($this->id_voyage !== null) return false;

        if ($this->id_facture !== null) {
            $pdo = \App\Core\CDB::getConnection();
            $stmt = $pdo->prepare('SELECT est_validee FROM factures WHERE id = ?');
            $stmt->execute([$this->id_facture]);
            $facture = $stmt->fetch();

            if ($facture && $facture['est_validee']) return false;
        }

        return true;
    }

    public function estSupprimable(): bool {
        if ($this->id_voyage !== null) return false;

        if ($this->id_facture !== null) {
            $pdo = \App\Core\CDB::getConnection();
            $stmt = $pdo->prepare("SELECT est_validee FROM factures WHERE id = ?");
            $stmt->execute([$this->id_facture]);
            $facture = $stmt->fetch();

            if ($facture && $facture['est_validee']) return false;
        }

        return true;
    }




}