<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::unguarded(function () {
            User::updateOrCreate(
                ['email' => 'admin@diskominfo.test'],
                [
                    'name'      => 'Admin Diskominfo',
                    'password'  => Hash::make('password123'),
                    'role'      => 'admin',
                    'is_active' => true,
                ]
            );
        });
    }
}