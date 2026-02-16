<?php

namespace Database\Seeders;

use App\Enums\ExpenseCategoryEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (ExpenseCategoryEnum::all() as $key => $value) {
            DB::table('expense_categories')->updateOrInsert(
                ['id' => $key],
                ['name' => $value]
            );
        }
    }
}
