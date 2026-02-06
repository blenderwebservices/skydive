<?php

return [
    'driver' => 'smtp',
    'host' => 'skydivecuautla.com',
    'port' => 25,
    'from' => ['address' => 'reservationform@skydivecuautla.com', 'name' => 'Reservaciones Cuautla'],
    'encryption' => 'tls',
    'username' => 'reservationform@skydivecuautla.com',
    'password' => '@reservas123',
    'sendmail' => '/usr/sbin/sendmail -bs',
];
