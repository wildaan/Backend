<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrTransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ms_coa_uuid by code
        $getCoaUuid = fn($code) => DB::table('master.ms_coa')
            ->where('ms_coa_code', $code)
            ->value('ms_coa_uuid');

        $data = [
            [
                'date'    => '2022-01-01',
                'coa'     => '401',
                'desc'    => 'Gaji Di Persuhaan A',
                'debit'   => 0,
                'credit'  => 5000000,
            ],
            [
                'date'    => '2022-01-02',
                'coa'     => '402',
                'desc'    => 'Gaji Ketum',
                'debit'   => 0,
                'credit'  => 7000000,
            ],
            [
                'date'    => '2022-01-10',
                'coa'     => '602',
                'desc'    => 'Bensin Anak',
                'debit'   => 25000,
                'credit'  => 0,
            ],
        ];

        foreach ($data as $item) {
            DB::table('transaction.tr_transaction')->insert([
                'tr_transaction_date'          => $item['date'],
                'tr_transaction_ms_coa_uuid'   => $getCoaUuid($item['coa']),
                'tr_transaction_desc'          => $item['desc'],
                'tr_transaction_debit'         => $item['debit'],
                'tr_transaction_credit'        => $item['credit'],
                'tr_transaction_status'        => 1,
                'tr_transaction_created_date'  => now(),
                'tr_transaction_updated_date'  => now(),
            ]);
        }
    }
}
