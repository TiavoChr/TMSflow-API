<?php

namespace App\Controllers;

use App\Models\CVoyage;
use App\Middleware\AuthMiddleware;

class VoyageController
{
    public static function getAll(): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = AuthMiddleware::check();
        if (!$auth) return;

        try {
            $voyages = CVoyage::getAll();
            $result = array_map(fn($v) => $v->toArray(), $voyages);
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

        if (!$input || !isset($input['numero'], $input['date'], $input['id_camion'], $input['id_chauffeur'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            return;
        }

        try {
            $voyage = new \App\Models\CVoyage($input);
            $voyage->save();
            http_response_code(201);
            echo json_encode(['success' => true, 'voyage' => $voyage->toArray()]);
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

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Aucune donnée reçue']);
            return;
        }

        $voyage = \App\Models\CVoyage::getById($id);
        
        if (!$voyage || !$voyage->estModifiable()) {
            http_response_code(403);
            echo json_encode(['error' => 'Voyage non modifiable']);
            return;
        }
        if (!$voyage) {
            http_response_code(404);
            echo json_encode(['error' => 'Voyage non trouvé']);
            return;
        }

        foreach ($input as $key => $value) {
            $setter = 'set' . str_replace(' ', '', ucwords(str_replace('_', ' ', $key)));
            if (method_exists($voyage, $setter)) {
                $voyage->$setter($value);
            }
        }

        try {
            $voyage->save();
            echo json_encode(['success' => true, 'voyage' => $voyage->toArray()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function delete(int $id): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        if ($auth['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Seuls les administrateurs peuvent supprimer un voyage']);
            return;
        }

        $voyage = \App\Models\CVoyage::getById($id);
        if (!$voyage->estSupprimable()) {
            http_response_code(403);
            echo json_encode(['error' => 'Voyage non supprimable']);
            return;
        }
        if (!$voyage) {
            http_response_code(404);
            echo json_encode(['error' => 'Voyage non trouvé']);
            return;
        }

        try {
            $success = $voyage->delete();
            echo json_encode(['success' => $success]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    

}
