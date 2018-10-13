<?php

return [
    'fetch' => PDO::FETCH_CLASS,
    'default' => 'mysql',
    'connections' => [
        /*
        'mysql' => [
            'driver'    => 'mysql',
            'host'      => 'skd-prod.co2qlrtpeysw.us-east-2.rds.amazonaws.com',
            'database'  => 'skydive_cuautla',
            'username'  => 'araque',
            'password'  => '1q2w3e4rAraque',
            'charset'   => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'port'      => '3306',
            'prefix'    => '',
            'strict'    => false,
        ],
        
        'mysql' => [
            'driver'    => 'mysql',
            'host'      => '35.226.205.234',
            'database'  => 'skydive_cuautla',
            'username'  => 'skd_user',
            'password'  => 'oMm3IJI7FDr70fML',
            'charset'   => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'port'      => '3306',
            'prefix'    => '',
            'strict'    => false,
        ],
        */
        'mysql' => [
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
    'redis' => [

        'cluster' => false,

        'default' => [
            'host'     => env('REDIS_HOST', 'localhost'),
            'password' => env('REDIS_PASSWORD', null),
            'port'     => env('REDIS_PORT', 6379),
            'database' => 0,
        ],

    ],

];
