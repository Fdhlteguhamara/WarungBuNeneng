<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@warungku.com'],
            [
                'name' => 'Pemilik Warung',
                'password' => Hash::make('Password201103.'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@warungku.com'],
            [
                'name' => 'Kasir Keluarga',
                'password' => Hash::make('Password201103.'),
                'role' => 'cashier',
                'is_active' => true,
            ]
        );
    }
}
