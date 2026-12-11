<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 01. Main Account

        User::firstOrCreate(
            [
                'email' => 'vagefipouya@yahoo.com',
            ],
            [
                'name' => 'Pouya Vaghefi',
                'email_verified_at' => now(),
                'password' => Hash::make(
                    env('ZEITOPS_USER_PASSWORD')
                ),
            ]
        );

        // 02. Demo Account

        User::firstOrCreate(
            [
                'email' => 'info@zeitops.eu',
            ],
            [
                'name' => 'ZeitOps Demo',
                'email_verified_at' => now(),
                'password' => Hash::make('zeitops'),
            ]
        );
    }
}
