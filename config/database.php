<?php

return [
    'fetch' => PDO::FETCH_CLASS,
    'default' => 'mysql',
    'connections' => [
        'mysql' => [
            // THIS SHOULD BE NEVER PUSHED TO PRODUCTION SERVER
            'driver'    => 'mysql',
            'host'      => 'localhost',
            'database'  => 'skydive_cuautla',
            'username'  => 'root',
            'password'  => '@araque',
            'charset'   => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'port'      => '3306',
            'prefix'    => '',
            'strict'    => false,
        ],
    ],
    'migrations' => 'migrations',
];
