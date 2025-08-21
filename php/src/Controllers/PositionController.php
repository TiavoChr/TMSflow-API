<?php

namespace App\Controllers;

use App\Models\CPosition;
use App\Middleware\AuthMiddleware;

class PositionController
{
    public static function getAll(): void
    {
         if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        // 🔐 Protection via JWT
        $auth = AuthMiddleware::check();
        if (!$auth) return;

        $positions = CPosition::getAll();
        $result = array_map(fn($p) => $p->toArray(), $positions);

        echo json_encode($result);
    }

    public static function create(array $mockInput = null): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = AuthMiddleware::check();
        if (!$auth) return;

        if (!in_array($auth['role'], ['admin', 'exploitant'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Accès interdit']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['id_voyage'], $input['adresse'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            return;
        }

        try {
            $position = new CPosition($input);
            $result = $position->save();

            if ($result) {
                http_response_code(201);
                echo json_encode(['success' => true, 'position' => $position->toArray()]);
            } else {
                throw new \Exception("Erreur d'enregistrement.");
            }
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

        $position = \App\Models\CPosition::getById($id);

        if (!$position || !$position->estModifiable()) {
            http_response_code(403);
            echo json_encode(['error' => 'Position non modifiable']);
            return;
        }


        $auth = AuthMiddleware::check();
        if (!$auth) return;

        if (!in_array($auth['role'], ['admin', 'exploitant'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Accès interdit']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Données invalides']);
            return;
        }

        $position = CPosition::getById($id);
        if (!$position) {
            http_response_code(404);
            echo json_encode(['error' => 'Position non trouvée']);
            return;
        }

        // Mise à jour des champs
        foreach ($input as $key => $val) {
            $setter = 'set' . str_replace(' ', '', ucwords(str_replace('_', ' ', $key)));
            if (method_exists($position, $setter)) {
                $position->$setter($val);
            }
        }

        try {
            $position->save();
            echo json_encode(['success' => true, 'position' => $position->toArray()]);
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
            echo json_encode(['error' => 'Seuls les administrateurs peuvent supprimer une position']);
            return;
        }

        $position = \App\Models\CPosition::getById($id);
        if (!$position->estSupprimable()) {
            http_response_code(403);
            echo json_encode(['error' => 'Position non supprimable']);
            return;
        }


        if (!$position) {
            http_response_code(404);
            echo json_encode(['error' => 'Position non trouvée']);
            return;
        }

        try {
            $success = $position->delete();
            echo json_encode(['success' => $success]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }


}
