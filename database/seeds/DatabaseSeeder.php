<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //$this->call(UsersTableSeeder::class);
        //$this->call(RoleSeeder::class);
        //$this->call(PermissionSeeder::class);
        $this->call(CommonInfoSeeder::class);

        echo "\e[32mSeeding:\e[0m All Database seed successfully completed.\r\n";
    }
}
