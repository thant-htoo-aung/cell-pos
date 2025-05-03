<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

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

        DB::table('t_currency_rate')->insert([
            'currency_rate_id' => 1,
            'thb_rate' => 1,
            'mmk_rate' => 1,
            'updated_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('t_setting')->insert([
            'setting_id' => 1,
            'shop_name' => 'CellPos',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
