<?php

namespace App\Services;

use App\Models\CLog;
use App\Models\CUtilisateur;

class LogService
{
    /**
     * Enregistre un log en base
     *
     * @param CUtilisateur $utilisateur Utilisateur à l'origine de l'action
     * @param string       $message     Message du log
     * @param string       $type        Type de log : info, action, erreur, etc.
     */
    public static function log(CUtilisateur $utilisateur, string $message, string $type = 'info'): void
    {
        $log = new CLog([
            'id_utilisateur' => $utilisateur->getId(),
            'message' => $message,
            'type' => $type,
            'superadmin' => ($utilisateur->getRole() === 'superadmin')
        ]);

        $log->save();
    }
}
