<?php

namespace App\Controllers;

use App\Models\CUtilisateur;
use App\Services\JWTService;

class AuthController
{
    public static function login(array $mockInput = null): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }


        $input = $mockInput ?? json_decode(file_get_contents('php://input'), true);

        if (empty($input['login']) || empty($input['mot_de_passe'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Login et mot de passe requis']);
            return;
        }

        // Recherche par login OU email
        $utilisateur = CUtilisateur::getByLoginOrEmail($input['login']);
        // $sMotDePasseHashe = 
        if (!$utilisateur || !password_verify($input['mot_de_passe'], $utilisateur->getMotDePasse())) {
            http_response_code(401);
            echo json_encode(['error' => 'Identifiants invalides']);
            return;
        }

        // Construction du payload
        $payload = [
            'id' => $utilisateur->getId(),
            'login' => $utilisateur->getLogin(),
            'role' => $utilisateur->getRole()
        ];

        $token = JWTService::encode($payload);

        echo json_encode([
            'token' => $token,
            'utilisateur' => $utilisateur->toArray()
        ]);
    }
}
