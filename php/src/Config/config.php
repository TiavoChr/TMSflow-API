<?php

return [
    'db' => [
        'host' => 'tmsflow_mysql',
        'name' => 'tmsflow',
        'user' => 'tmsuser',
        'pass' => 'tmspass',
        'charset' => 'utf8mb4'
    ],
    'jwt' => [
        'secret' => 'super_secret_key_change_this',
        'expire' => 3600
    ],
    'app' => [
        'debug' => true
    ]
];
