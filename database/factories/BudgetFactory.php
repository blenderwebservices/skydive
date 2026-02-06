<?php

use Faker\Generator as Faker;

$factory->define(App\Budget::class, function (Faker $faker) {
    return [
        //
        'name'          => $faker->name,
        'description'   => $faker->paragraph,
        'oscode'        => $faker->uuid,
        'type'          => rand([1,2]),
        'staff'         => rand([1,2]),
        'agency'        => rand([1,2])
    ];
});
