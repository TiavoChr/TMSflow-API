<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\CDB;

$pdo = CDB::getConnection();
$hash = password_hash('demo123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE login = ?");
$stmt->execute([$hash, 'demo_user']);

echo "Mot de passe mis à jour ✔️\n";
