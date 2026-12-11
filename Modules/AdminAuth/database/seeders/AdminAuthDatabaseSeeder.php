<?php

namespace Modules\AdminAuth\Database\Seeders;

use Illuminate\Database\Seeder;

class AdminAuthDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
