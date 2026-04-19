<?php

namespace App\Http\Controllers\API\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\MsCoaCategory;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MasterCoaCategoryController extends Controller
{
    /**
     * List data Master Coa Category 
     */
    public function listdata(Request $request)
    {
        $query = MsCoaCategory::query();

        // Search
        if ($request->filled('search')) {
            $query->where('ms_coa_category_name', 'ilike', '%' . $request->search . '%')
                  ->orWhere('ms_coa_category_desc', 'ilike', '%' . $request->search . '%');
        }

        // Sort
        $sortField = $request->get('sort_field', 'ms_coa_category_created_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = [
            'ms_coa_category_id', 
            'ms_coa_category_name', 
            'ms_coa_category_status', 
            'ms_coa_category_created_date'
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
            $model = new MsCoaCategory();
            $model->ms_coa_category_uuid = (string) Str::uuid();
            $model->ms_coa_category_name = $request->ms_coa_category_name;
            $model->ms_coa_category_desc = $request->ms_coa_category_desc;
            $model->ms_coa_category_status = $request->ms_coa_category_status ?? 1;
            $model->ms_coa_category_created_date = now();
            $model->ms_coa_category_updated_date = now();
            $model->save();
            return ApiResponse::success($model);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    public function update(Request $request){
        try {
            $model = MsCoaCategory::where('ms_coa_category_id', $request->ms_coa_category_id)->first();
            $model->ms_coa_category_name = $request->ms_coa_category_name;
            $model->ms_coa_category_desc = $request->ms_coa_category_desc;
            $model->ms_coa_category_status = $request->ms_coa_category_status ?? $model->ms_coa_category_status;
            $model->ms_coa_category_updated_date = now();
            $model->save();
            return ApiResponse::success($model);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    public function delete(Request $request){
        try {
            $model = MsCoaCategory::where('ms_coa_category_id', $request->ms_coa_category_id)->first();
            $model->delete();
            return ApiResponse::success($model);
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    public function detail(Request $request){   
        $model = MsCoaCategory::where('ms_coa_category_id', $request->ms_coa_category_id)->first();
        return ApiResponse::success($model);
    }

}
