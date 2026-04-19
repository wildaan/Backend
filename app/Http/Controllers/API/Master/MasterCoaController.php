<?php

namespace App\Http\Controllers\API\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\MsCoa;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MasterCoaController extends Controller
{
    /**
     * List data Master Coa 
     */
    public function listdata(Request $request)
    {
        $query = MsCoa::query()
        ->leftjoin('master.ms_coa_category', 'ms_coa.ms_coa_category_id', '=', 'ms_coa_category.ms_coa_category_id')
        ->select('ms_coa.*', 'ms_coa_category.ms_coa_category_name')
        ->with('category');

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('ms_coa_name', 'ilike', '%' . $request->search . '%')
                  ->orWhere('ms_coa_code', 'ilike', '%' . $request->search . '%')
                  ->orWhere('ms_coa_desc', 'ilike', '%' . $request->search . '%');
            });
        }

        // Sort
        $sortField = $request->get('sort_field', 'ms_coa_created_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = [
            'ms_coa_id', 
            'ms_coa_code', 
            'ms_coa_name', 
            'ms_coa_status', 
            'ms_coa_created_date'
        ];
        
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        if ($request->get('all') === 'true') {
            $data = $query->get();
            return ApiResponse::success($data);
        }

        // Paginate
        $perPage = $request->get('per_page', 10);
        $paginated = $query->paginate($perPage);

        return ApiResponse::paginated($paginated);
    }

    public function create(Request $request){
        try {
            $model = new MsCoa();
            $model->ms_coa_uuid = (string) Str::uuid();
            $model->ms_coa_category_id = $request->ms_coa_category_id;
            $model->ms_coa_code = $request->ms_coa_code;
            $model->ms_coa_name = $request->ms_coa_name;
            $model->ms_coa_type = $request->ms_coa_type;
            $model->ms_coa_desc = $request->ms_coa_desc;
            $model->ms_coa_status = $request->ms_coa_status ?? 1;
            $model->ms_coa_created_date = now();
            $model->ms_coa_updated_date = now();
            $model->save();
            return ApiResponse::success($model);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    public function update(Request $request){
        try {
            $model = MsCoa::where('ms_coa_id', $request->ms_coa_id)->first();
            $model->ms_coa_category_id = $request->ms_coa_category_id;
            $model->ms_coa_code = $request->ms_coa_code;
            $model->ms_coa_name = $request->ms_coa_name;
            $model->ms_coa_type = $request->ms_coa_type;
            $model->ms_coa_desc = $request->ms_coa_desc;
            $model->ms_coa_status = $request->ms_coa_status ?? $model->ms_coa_status;
            $model->ms_coa_updated_date = now();
            $model->save();
            return ApiResponse::success($model);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    public function delete(Request $request){
        try {
            $model = MsCoa::where('ms_coa_id', $request->ms_coa_id)->first();
            $model->delete();
            return ApiResponse::success($model);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    public function detail(Request $request){   
        $model = MsCoa::where('ms_coa_id', $request->ms_coa_id)->with('category')->first();
        return ApiResponse::success($model);
    }

}
