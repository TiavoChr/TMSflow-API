<?php

use App\Controllers\AuthController;
use App\Controllers\PositionController;
use App\Controllers\VoyageController;
use App\Controllers\FactureController;
use App\Controllers\UtilisateurController;
use App\Controllers\CamionController;
use App\Controllers\ChauffeurController;
use App\Controllers\LogController;
use App\Controllers\ChauffeurAuthController;

// Récupération URI et méthode
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// var_dump($uri, $method);
// exit;


// -------------------- AUTH --------------------
if ($uri === '/login' && $method === 'POST') {
    AuthController::login();
}

// -------------------- AUTH CHAUFFEUR--------------------
elseif ($uri === '/chauffeur/login' && $method === 'POST') {
    ChauffeurAuthController::login();
}

// -------------------- POSITIONS --------------------
elseif ($uri === '/positions' && $method === 'GET') {
    PositionController::getAll();
} elseif ($uri === '/positions' && $method === 'POST') {
    PositionController::create();
} elseif (preg_match('#^/positions/(\\d+)$#', $uri, $m)) {
    $id = (int)$m[1];
    if ($method === 'PUT') {
        PositionController::update($id);
    } elseif ($method === 'DELETE') {
        PositionController::delete($id);
    }
}

// -------------------- VOYAGES --------------------
elseif ($uri === '/voyages' && $method === 'GET') {
    VoyageController::getAll();
} elseif ($uri === '/voyages' && $method === 'POST') {
    VoyageController::create();
} elseif (preg_match('#^/voyages/(\\d+)$#', $uri, $m)) {
    $id = (int)$m[1];
    if ($method === 'PUT') {
        VoyageController::update($id);
    } elseif ($method === 'DELETE') {
        VoyageController::delete($id);
    }
}

// -------------------- FACTURES --------------------
elseif ($uri === '/factures' && $method === 'GET') {
    FactureController::getAll();
} elseif ($uri === '/factures' && $method === 'POST') {
    FactureController::create();
} elseif (preg_match('#^/factures/(\\d+)$#', $uri, $m) && $method === 'PUT') {
    FactureController::update((int)$m[1]);
}

// -------------------- UTILISATEURS --------------------
elseif ($uri === '/utilisateurs' && $method === 'GET') {
    UtilisateurController::getAll();
} elseif ($uri === '/utilisateurs' && $method === 'POST') {
    UtilisateurController::create();
} elseif (preg_match('#^/utilisateurs/(\\d+)$#', $uri, $m)) {
    $id = (int)$m[1];
    if ($method === 'PUT') {
        UtilisateurController::update($id);
    } elseif ($method === 'DELETE') {
        UtilisateurController::delete($id);
    }
}

// -------------------- CAMIONS --------------------
elseif ($uri === '/camions' && $method === 'GET') {
    CamionController::getAll();
} elseif ($uri === '/camions' && $method === 'POST') {
    CamionController::create();
} elseif (preg_match('#^/camions/(\\d+)$#', $uri, $m)) {
    $id = (int)$m[1];
    if ($method === 'PUT') {
        CamionController::update($id);
    } elseif ($method === 'DELETE') {
        CamionController::delete($id);
    }
}

// -------------------- CHAUFFEURS --------------------
elseif ($uri === '/chauffeurs' && $method === 'GET') {
    ChauffeurController::getAll();
} elseif ($uri === '/chauffeurs' && $method === 'POST') {
    ChauffeurController::create();
} elseif (preg_match('#^/chauffeurs/(\\d+)$#', $uri, $m)) {
    $id = (int)$m[1];
    if ($method === 'PUT') {
        ChauffeurController::update($id);
    } elseif ($method === 'DELETE') {
        ChauffeurController::delete($id);
    }
}

// -------------------- LOGS --------------------
elseif ($uri === '/logs' && $method === 'GET') {
    LogController::getAll();
} elseif ($uri === '/me' && $method === 'GET') {
    UtilisateurController::me();
}

// -------------------- ERREUR 404 --------------------
else {
    http_response_code(404);
    echo json_encode(['error' => 'Route non trouvée']);
}