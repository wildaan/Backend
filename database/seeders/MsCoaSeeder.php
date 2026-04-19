<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MsCoaSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID kategori by name
        $getId = fn($name) => DB::table('master.ms_coa_category')
            ->where('ms_coa_category_name', $name)
            ->value('ms_coa_category_id');

        $data = [
            ['code' => '401', 'name' => 'Gaji Karyawan',        'category' => 'Salary'],
            ['code' => '402', 'name' => 'Gaji Ketua MPR',       'category' => 'Salary'],
            ['code' => '403', 'name' => 'Profit Trading',       'category' => 'Other Income'],
            ['code' => '601', 'name' => 'Biaya Sekolah',        'category' => 'Family Expense'],
            ['code' => '602', 'name' => 'Bensin',               'category' => 'Transport Expense'],
            ['code' => '603', 'name' => 'Parkir',               'category' => 'Transport Expense'],
            ['code' => '604', 'name' => 'Makan Siang',          'category' => 'Meal Expense'],
            ['code' => '605', 'name' => 'Makanan Pokok Bulanan','category' => 'Meal Expense'],
        ];

        foreach ($data as $item) {
            DB::table('master.ms_coa')->insert([
                'ms_coa_category_id'   => $getId($item['category']),
                'ms_coa_code'          => $item['code'],
                'ms_coa_name'          => $item['name'],
                'ms_coa_status'        => 1,
                'ms_coa_created_date'  => now(),
                'ms_coa_updated_date'  => now(),
            ]);
        }
    }
}
