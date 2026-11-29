<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Listrik',
            'Air',
            'Internet',
            'Kemasan',
            'Transportasi',
            'Lainnya',
        ] as $name) {
            ExpenseCategory::firstOrCreate(
                ['name' => $name],
                ['is_active' => true]
            );
        }
    }
}
