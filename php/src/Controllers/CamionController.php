<?php

namespace App\Controllers;

use App\Models\CCamion;
use App\Middleware\AuthMiddleware;

class CamionController
{
    public static function create(array $mockInput = null): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = AuthMiddleware::check();
        if (!$auth) return;

        if ($auth['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Seul un administrateur peut ajouter un camion']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['immatriculation'], $input['capacite'], $input['type'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            return;
        }

        try {
            $camion = new CCamion([
                'immatriculation' => $input['immatriculation'],
                'capacite' => $input['capacite'],
                'type' => $input['type']
            ]);
            $camion->save();

            http_response_code(201);
            echo json_encode(['success' => true, 'camion' => $camion->toArray()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public static function getAll(): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        if ($auth['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Accès interdit']);
            return;
        }

        $camions = \App\Models\CCamion::getAll();
        $result = array_map(fn($c) => $c->toArray(), $camions);

        echo json_encode($result);
    }

    public static function update(int $id, array $mockInput = null): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        if ($auth['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Seul un administrateur peut modifier un camion']);
            return;
        }

        $camion = \App\Models\CCamion::getById($id);
        if (!$camion) {
            http_response_code(404);
            echo json_encode(['error' => 'Camion non trouvé']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Données invalides']);
            return;
        }

        foreach ($input as $key => $val) {
            $setter = 'set' . str_replace(' ', '', ucwords(str_replace('_', ' ', $key)));
            if (method_exists($camion, $setter)) {
                $camion->$setter($val);
            }
        }

        try {
            $camion->save();
            echo json_encode(['success' => true, 'camion' => $camion->toArray()]);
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
            echo json_encode(['error' => 'Seul un administrateur peut supprimer un camion']);
            return;
        }

        $camion = \App\Models\CCamion::getById($id);
        if (!$camion) {
            http_response_code(404);
            echo json_encode(['error' => 'Camion non trouvé']);
            return;
        }

        try {
            $pdo = \App\Core\CDB::getConnection();
            $stmt = $pdo->prepare("DELETE FROM camions WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['success' => true]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

}
