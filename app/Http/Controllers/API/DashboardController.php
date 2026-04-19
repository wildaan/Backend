<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Master\MsCoaCategory;
use App\Models\Master\MsCoa;
use App\Models\Transaction;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getdata()
    {
        try {
            $totalTransactions = Transaction::count();
            $totalCategories = MsCoaCategory::count();
            $totalCoa = MsCoa::count();

            $latestTransactions = Transaction::with('coa')
                ->orderBy('tr_transaction_date', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->tr_transaction_id,
                        'date' => $item->tr_transaction_date,
                        'coa_name' => $item->coa->ms_coa_name ?? '-',
                        'desc' => $item->tr_transaction_desc,
                        'debit' => $item->tr_transaction_debit,
                        'credit' => $item->tr_transaction_credit,
                    ];
                });

            return ApiResponse::success([
                'stats' => [
                    'total_transactions' => $totalTransactions,
                    'total_categories' => $totalCategories,
                    'total_coa' => $totalCoa,
                ],
                'latest_transactions' => $latestTransactions
            ]);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }
}
