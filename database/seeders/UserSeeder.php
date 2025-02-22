<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $users = [
            [
                'name' => 'Admin',
                'user_name' => 'admin',
                'authority_level' => 9,
                'password' => Hash::make('18225@admin'),
            ],
            [
                'name' => 'Supervisor',
                'user_name' => 'supervisor',
                'authority_level' => 1,
                'password' => Hash::make('18225@super'),
            ],
            [
                'name' => 'Cashier',
                'user_name' => 'cashier',
                'authority_level' => 0,
                'password' => Hash::make('18225@staff'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
