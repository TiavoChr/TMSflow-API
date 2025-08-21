<?php

namespace App\Controllers;

use App\Models\CLog;
use App\Middleware\AuthMiddleware;

class LogController
{
    public static function getAll(): void
    {
        if (php_sapi_name() !== 'cli') {
            header('Content-Type: application/json');
        }

        $auth = AuthMiddleware::check();
        if (!$auth) return;

        if ($auth['role'] !== 'superadmin') {
            http_response_code(403);
            echo json_encode(['error' => 'Accès réservé au superadmin']);
            return;
        }

        try {
            $logs = CLog::getAll();
            $result = array_map(fn($log) => $log->toArray(), $logs);
            echo json_encode($result);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
