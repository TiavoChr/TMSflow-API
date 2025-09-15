<?php

namespace App\Controllers;

use App\Models\CChauffeur;
use App\Services\JWTService;

class ChauffeurAuthController
{
    public static function login(): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['code_pin'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Code PIN requis']);
            return;
        }

        $codePin = trim($input['code_pin']);

        // Recherche du chauffeur avec ce code PIN
        $chauffeurs = CChauffeur::getAll();
        foreach ($chauffeurs as $chauffeur) {
            if ($chauffeur->getCodePin() === $codePin) {
                $token = JWTService::encode([
                    'id' => $chauffeur->getId(),
                    'role' => 'chauffeur',
                    'nom' => $chauffeur->getNom()
                ]);

                echo json_encode([
                    'token' => $token,
                    'chauffeur' => $chauffeur->toArray()
                ]);
                return;
            }
        }

        http_response_code(401);
        echo json_encode(['error' => 'Code PIN invalide']);
    }
}
