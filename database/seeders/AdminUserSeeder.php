<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Doreene',
            'email' => 'Dee@beautyshop.com',
            'password' => Hash::make('pass123@4'),
            'role' => 'admin',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Omosh',
            'email' => 'omosh@beautyshop.com',
            'password' => Hash::make('pass123@4'),
            'role' => 'manager',
            'is_active' => true
        ]);
    }
}