<?php

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class SeedBudgets extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $faker = Faker::create();
        for ($i=0; $i < 10; $i++) {
            DB::table('budgets')->insert(array(
                'name' => $faker->name,
                'oscode' => $faker->name,
                'description' => $faker->name,
                'type' => $faker->randomElement(['direct','frequent','staff','agency']),
                'created_at' => date('Y-m-d H:m:s'),
                'updated_at' => date('Y-m-d H:m:s')
            ));
        }
    }
}
