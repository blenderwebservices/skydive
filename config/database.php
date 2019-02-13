<?php

return [
    'fetch' => PDO::FETCH_CLASS,
    'default' => 'mysql',
    'connections' => [
        'mysql' => [
            // THIS SHOULD BE NEVER PUSED TO PRODUCTION SERVER
            'driver'    => 'mysql',
            'host'      => 'localhost',
            'database'  => 'skydive_cuautla',
            'username'  => 'root',
            'password'  => 'rootpass',
            'charset'   => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'port'      => '3306',
            'prefix'    => '',
            'strict'    => false,
        ],
    ],
    'migrations' => 'migrations',
];
