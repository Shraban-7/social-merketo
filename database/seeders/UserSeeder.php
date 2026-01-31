<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Advertiser',
                'user_type' => UserType::ADVERTISER->value,
                'email' => 'advertiser@example.com',
            ],
            [
                'name' => 'Publisher',
                'user_type' => UserType::PUBLISHER->value,
                'email' => 'publisher@example.com',
            ],
        ];

        if (! app()->isProduction()) {
            foreach ($users as $user) {
                $user['username'] = strtolower($user['name']);
                $user['password'] = Hash::make('password');
                User::create($user);
            }
            
        }
        
        $admin = User::create([
            'name' => 'Super Admin',
            'username' => 'super_admin',
            'user_type' => UserType::ADMIN->value,
            'email' => 'admin@socialplus.com',
            'password' => Hash::make('admin@socialplus'),
        ]);

        $admin->assignRole(AdminRole::SUPER_ADMIN->value);
    }
}
