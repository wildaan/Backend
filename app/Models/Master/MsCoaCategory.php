<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;

class MsCoaCategory extends Model
{
    protected $table = 'master.ms_coa_category';
    protected $primaryKey = 'ms_coa_category_id';
    public $timestamps = false;

    protected $fillable = [
        'ms_coa_category_name',
        'ms_coa_category_desc',
        'ms_coa_category_status',
        'ms_coa_category_created_date',
        'ms_coa_category_updated_date',
    ];

    public function coas()
    {
        return $this->hasMany(MsCoa::class, 'ms_coa_category_id', 'ms_coa_category_id');
    }
}
