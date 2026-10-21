<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['code' => 'pcs', 'name' => 'Buah'],
            ['code' => 'bungkus', 'name' => 'Bungkus'],
            ['code' => 'dus', 'name' => 'Dus'],
            ['code' => 'gram', 'name' => 'Gram'],
            ['code' => 'kg', 'name' => 'Kilogram'],
            ['code' => 'ml', 'name' => 'Mililiter'],
            ['code' => 'liter', 'name' => 'Liter'],
        ];

        foreach ($units as $unit) {
            DB::table('units')->updateOrInsert(
                ['code' => $unit['code']],
                [
                    'name' => $unit['name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
