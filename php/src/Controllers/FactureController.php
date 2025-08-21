<?php

namespace App\Controllers;

use App\Models\CFacture;
use App\Middleware\AuthMiddleware;

class FactureController
{
    public static function getAll(): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = AuthMiddleware::check();
        if (!$auth) return;

        try {
            $factures = CFacture::getAll();
            $result = array_map(fn($f) => $f->toArray(), $factures);
            echo json_encode($result);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function create(array $mockInput = null): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        if (!in_array($auth['role'], ['admin', 'exploitant'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Accès interdit']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['date_emission'], $input['montant_ht'], $input['tva'], $input['total_ttc'], $input['tiers_facture'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            return;
        }

        try {
            $facture = new \App\Models\CFacture($input);
            $facture->save();
            http_response_code(201);
            echo json_encode(['success' => true, 'facture' => $facture->toArray()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function getById(int $id): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        if (!in_array($auth['role'], ['admin', 'exploitant'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Accès refusé']);
            return;
        }

        try {
            $facture = \App\Models\CFacture::getById($id);

            if (!$facture) {
                http_response_code(404);
                echo json_encode(['error' => 'Facture non trouvée']);
                return;
            }

            echo json_encode($facture->toArray());

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public static function valider(int $id): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        if (!in_array($auth['role'], ['admin', 'exploitant'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Accès interdit']);
            return;
        }

        $facture = \App\Models\CFacture::getById($id);
        if (!$facture) {
            http_response_code(404);
            echo json_encode(['error' => 'Facture non trouvée']);
            return;
        }

        if ($facture->isValidee()) {
            http_response_code(400);
            echo json_encode(['error' => 'Facture déjà validée']);
            return;
        }

        try {
            $pdo = \App\Core\CDB::getConnection();
            $stmt = $pdo->prepare("UPDATE factures SET est_validee = 1 WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['success' => true]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function update(int $id, array $mockInput = null): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        if (!in_array($auth['role'], ['admin', 'exploitant'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Accès interdit']);
            return;
        }

        $facture = \App\Models\CFacture::getById($id);
        if (!$facture) {
            http_response_code(404);
            echo json_encode(['error' => 'Facture non trouvée']);
            return;
        }

        if ($facture->isValidee()) {
            http_response_code(403);
            echo json_encode(['error' => 'Impossible de modifier une facture validée']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Données invalides']);
            return;
        }

        // Appliquer les modifications
        foreach ($input as $key => $val) {
            $setter = 'set' . str_replace(' ', '', ucwords(str_replace('_', ' ', $key)));
            if (method_exists($facture, $setter)) {
                $facture->$setter($val);
            }
        }

        try {
            $facture->save();
            echo json_encode(['success' => true, 'facture' => $facture->toArray()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }



}
