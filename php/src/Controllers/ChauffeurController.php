<?php

namespace App\Controllers;

use App\Models\CChauffeur;
use App\Middleware\AuthMiddleware;

class ChauffeurController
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
            echo json_encode(['error' => 'Seul un administrateur peut créer un chauffeur']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['nom'], $input['prenom'], $input['telephone'], $input['type_permis'], $input['numero_permis'], $input['code_pin'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            return;
        }

        try {
            $chauffeur = new CChauffeur([
                'nom' => $input['nom'],
                'prenom' => $input['prenom'],
                'telephone' => $input['telephone'],
                'type_permis' => $input['type_permis'],
                'numero_permis' => $input['numero_permis'],
                'code_pin' => $input['code_pin'],
                'id_utilisateur' => $input['id_utilisateur'] ?? null
            ]);

            $chauffeur->save();

            http_response_code(201);
            echo json_encode(['success' => true, 'chauffeur' => $chauffeur->toArray()]);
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

        $chauffeurs = \App\Models\CChauffeur::getAll();
        $result = array_map(fn($c) => $c->toArray(), $chauffeurs);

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
            echo json_encode(['error' => 'Seul un administrateur peut modifier un chauffeur']);
            return;
        }

        $chauffeur = \App\Models\CChauffeur::getById($id);
        if (!$chauffeur) {
            http_response_code(404);
            echo json_encode(['error' => 'Chauffeur non trouvé']);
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
            if (method_exists($chauffeur, $setter)) {
                $chauffeur->$setter($val);
            }
        }

        try {
            $chauffeur->save();
            echo json_encode(['success' => true, 'chauffeur' => $chauffeur->toArray()]);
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
            echo json_encode(['error' => 'Seul un administrateur peut supprimer un chauffeur']);
            return;
        }

        $chauffeur = \App\Models\CChauffeur::getById($id);
        if (!$chauffeur) {
            http_response_code(404);
            echo json_encode(['error' => 'Chauffeur non trouvé']);
            return;
        }

        try {
            $pdo = \App\Core\CDB::getConnection();
            $stmt = $pdo->prepare("DELETE FROM chauffeurs WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['success' => true]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

}
