<?php

namespace App\Middleware;

use App\Services\JWTService;

class AuthMiddleware
{
    /**
     * Vérifie la validité du token JWT dans le header Authorization.
     * @return array|null Le payload du token si valide, sinon null
     */
    public static function check(): ?array
    {
        if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Authorization header missing']);
            return null;
        }

        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];

        if (!preg_match('/Bearer\\s(.*)/', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode(['error' => 'Token invalide']);
            return null;
        }

        $token = $matches[1];
        $decoded = JWTService::decode($token);

        if (!$decoded) {
            http_response_code(401);
            echo json_encode(['error' => 'Token expiré ou invalide']);
            return null;
        }

        return $decoded; // récupérer id, login, role
    }
}
