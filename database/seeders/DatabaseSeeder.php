<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\AdminAuth\Database\Seeders\AdminAuthDatabaseSeeder;
use Modules\AdminCMS\Database\Seeders\AdminCMSDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AdminAuthDatabaseSeeder::class,
            AdminCMSDatabaseSeeder::class,
        ]);
    }
}
