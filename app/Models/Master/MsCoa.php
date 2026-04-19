<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;

class MsCoa extends Model
{
    protected $table = 'master.ms_coa';
    protected $primaryKey = 'ms_coa_id';
    public $timestamps = false;

    protected $fillable = [
        'ms_coa_category_id',
        'ms_coa_code',
        'ms_coa_name',
        'ms_coa_type',
        'ms_coa_desc',
        'ms_coa_status',
        'ms_coa_created_date',
        'ms_coa_updated_date',
    ];

    public function category()
    {
        return $this->belongsTo(MsCoaCategory::class, 'ms_coa_category_id', 'ms_coa_category_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'tr_transaction_ms_coa_uuid', 'ms_coa_uuid');
    }
}
