<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'adminsmart@gmail.com'],
            [
                'username' => 'admin',
                'email'    => 'adminsmart@gmail.com',
                'password' => Hash::make('adminadmin11'),
                'role'     => 'admin',
            ]
        );
    }
}
