<?php

namespace App\Controllers;

use App\Models\CUtilisateur;
use App\Middleware\AuthMiddleware;

class UtilisateurController
{
    public static function getAll(): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = AuthMiddleware::check();
        if (!$auth) return;

        if ($auth['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Accès interdit']);
            return;
        }

        try {
            $users = CUtilisateur::getAll();
            $result = array_map(fn($u) => $u->toArray(), $users);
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

        if ($auth['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Seul un administrateur peut créer des utilisateurs']);
            return;
        }

        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['nom'], $input['prenom'], $input['login'], $input['email'], $input['mot_de_passe'], $input['role'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            return;
        }

        try {
            $utilisateur = new \App\Models\CUtilisateur([
                'nom' => $input['nom'],
                'prenom' => $input['prenom'],
                'login' => $input['login'],
                'email' => $input['email'],
                'mot_de_passe' => password_hash($input['mot_de_passe'], PASSWORD_DEFAULT),
                'role' => $input['role']
            ]);

            $utilisateur->save();

            http_response_code(201);
            echo json_encode(['success' => true, 'utilisateur' => $utilisateur->toArray()]);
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

        if ($auth['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Seul un administrateur peut modifier des utilisateurs']);
            return;
        }

        $utilisateur = \App\Models\CUtilisateur::getById($id);
        if (!$utilisateur) {
            http_response_code(404);
            echo json_encode(['error' => 'Utilisateur non trouvé']);
            return;
        }

        if (in_array($utilisateur->getRole(), ['admin', 'superadmin'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Modification de cet utilisateur non autorisée']);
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
            if (method_exists($utilisateur, $setter)) {
                $utilisateur->$setter($val);
            }
        }

        try {
            $utilisateur->save();
            echo json_encode(['success' => true, 'utilisateur' => $utilisateur->toArray()]);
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
            echo json_encode(['error' => 'Seul un administrateur peut supprimer un utilisateur']);
            return;
        }

        $utilisateur = \App\Models\CUtilisateur::getById($id);
        if (!$utilisateur) {
            http_response_code(404);
            echo json_encode(['error' => 'Utilisateur non trouvé']);
            return;
        }

        if (in_array($utilisateur->getRole(), ['admin', 'superadmin'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Suppression non autorisée pour cet utilisateur']);
            return;
        }

        try {
            $pdo = \App\Core\CDB::getConnection();
            $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['success' => true]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

        public static function me(): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = \App\Middleware\AuthMiddleware::check();
        if (!$auth) return;

        $utilisateur = \App\Models\CUtilisateur::getById((int)$auth['id']);

        if (!$utilisateur) {
            http_response_code(404);
            echo json_encode(['error' => 'Utilisateur introuvable']);
            return;
        }

        echo json_encode($utilisateur->toArray());
    }

}
