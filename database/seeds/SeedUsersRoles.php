<?php
namespace seeds;

use Illuminate\Database\Seeder;

class SeedUsersRoles extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'email' => 'test@gmail.com',
            'password' => bcrypt('1234qwer'),
            'first_name' => str_random(10),
            'last_name' => str_random(10),
        ]);

        DB::table('activations')->insert([
            'user_id' => 1,
            'code' => str_random(10),
            'completed' => true,
        ]);
    }
}
