<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MsCoaCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Salary',
            'Other Income',
            'Family Expense',
            'Transport Expense',
            'Meal Expense',
        ];

        foreach ($categories as $name) {
            DB::table('master.ms_coa_category')->insert([
                'ms_coa_category_name'         => $name,
                'ms_coa_category_status'        => 1,
                'ms_coa_category_created_date'  => now(),
                'ms_coa_category_updated_date'  => now(),
            ]);
        }
    }
}
