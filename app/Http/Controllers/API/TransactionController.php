<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Helpers\ApiResponse;
use App\Exports\TrTransactionExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    private function formatItem($item)
    {
        $data = $item->toArray();
        if ($item->coa) {
            $data['ms_coa_code'] = $item->coa->ms_coa_code;
            $data['ms_coa_name'] = $item->coa->ms_coa_name;
            
            if ($item->coa->category) {
                $data['ms_coa_category_name'] = $item->coa->category->ms_coa_category_name;
            }
            
            unset($data['coa']);
        }
        return $data;
    }

    /**
     * List data
     */
    public function listdata(Request $request)
    {
        $query = Transaction::with('coa.category');

        // Filters
        if ($request->filled('search')) {
            $query->where('tr_transaction_desc', 'ilike', '%' . $request->search . '%');
        }

        if ($request->filled('coa_uuid')) {
            $query->where('tr_transaction_ms_coa_uuid', $request->coa_uuid);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('tr_transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('tr_transaction_date', '<=', $request->date_to);
        }

        // Sort
        $sortField = $request->get('sort_field', 'tr_transaction_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = [
            'tr_transaction_id', 
            'tr_transaction_date', 
            'tr_transaction_debit', 
            'tr_transaction_credit', 
            'tr_transaction_status', 
            'tr_transaction_created_date'
        ];
        
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        // Paginate
        $perPage = $request->get('per_page', 10);
        $paginated = $query->paginate($perPage);

        $paginated->getCollection()->transform(function ($item) {
            return $this->formatItem($item);
        });

        return ApiResponse::paginated($paginated);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function create(Request $request)
    {
        try {
            $model = new Transaction();
            $model->tr_transaction_ms_coa_uuid = $request->tr_transaction_ms_coa_uuid;
            $model->tr_transaction_date = $request->tr_transaction_date;
            $model->tr_transaction_desc = $request->tr_transaction_desc;
            $model->tr_transaction_debit = (float) ($request->tr_transaction_debit ?? 0);
            $model->tr_transaction_credit = (float) ($request->tr_transaction_credit ?? 0);
            $model->tr_transaction_status = $request->tr_transaction_status ?? 1;
            $model->tr_transaction_created_date = now();
            $model->tr_transaction_updated_date = now();
            $model->save();
            
            $model->load('coa.category');

            return ApiResponse::success($this->formatItem($model));
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function detail(Request $request)
    {
        $model = Transaction::with('coa.category')->where('tr_transaction_id', $request->tr_transaction_id)->first();

        if (!$model) {
            return ApiResponse::error('Transaction not found', 404);
        }

        return ApiResponse::success($this->formatItem($model));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $model = Transaction::where('tr_transaction_id', $request->tr_transaction_id)->first();

            if (!$model) {
                return ApiResponse::error('Transaction not found', 404);
            }

            $checkData = clone $request;
            if (!$request->has('tr_transaction_debit')) {
                $checkData->merge(['tr_transaction_debit' => $model->tr_transaction_debit]);
            }
            if (!$request->has('tr_transaction_credit')) {
                $checkData->merge(['tr_transaction_credit' => $model->tr_transaction_credit]);
            }

            $model->tr_transaction_ms_coa_uuid = $request->tr_transaction_ms_coa_uuid ?? $model->tr_transaction_ms_coa_uuid;
            $model->tr_transaction_date = $request->tr_transaction_date ?? $model->tr_transaction_date;
            $model->tr_transaction_desc = $request->tr_transaction_desc ?? $model->tr_transaction_desc;
            $model->tr_transaction_debit = (float) ($request->tr_transaction_debit ?? $model->tr_transaction_debit);
            $model->tr_transaction_credit = (float) ($request->tr_transaction_credit ?? $model->tr_transaction_credit);
            $model->tr_transaction_status = $request->tr_transaction_status ?? $model->tr_transaction_status;
            $model->tr_transaction_updated_date = now();
            $model->save();

            $model->load('coa.category');

            return ApiResponse::success($this->formatItem($model));
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        try {
            $model = Transaction::where('tr_transaction_id', $request->tr_transaction_id)->first();

            if (!$model) {
                return ApiResponse::error('Transaction not found', 404);
            }

            $model->delete();

            return ApiResponse::success($model);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    /**
     * Download transaction data via Excel
     */
    public function export(Request $request)
    {
        try {
            return Excel::download(
                new TrTransactionExport($request->date_from, $request->date_to), 
                'Transaction_Data_' . time() . '.xlsx'
            );
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }
}
