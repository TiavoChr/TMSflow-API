<?php

require_once __DIR__ . '/vendor/autoload.php';

//  En-têtes CORS et JSON
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Authorization, Content-Type');
    exit(0);
}

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

//  Router principal
require_once __DIR__ . '/routes.php';
