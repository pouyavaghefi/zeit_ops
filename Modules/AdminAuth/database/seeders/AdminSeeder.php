<?php

namespace Modules\AdminAuth\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\AdminAuth\Models\Admin;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('adminauth.initial_password');

        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException(
                'Set a strong ADMIN_INITIAL_PASSWORD first.'
            );
        }

        Admin::firstOrCreate(
            ['uname' => 'admin'],
            [
                'name' => 'Administrator',
                'password' => Hash::make($password),
                'is_active' => true,
            ]
        );
    }
}
