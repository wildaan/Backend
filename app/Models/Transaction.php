<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Master\MsCoa;

class Transaction extends Model
{
    protected $table = 'transaction.tr_transaction';
    protected $primaryKey = 'tr_transaction_id';
    public $timestamps = false;

    protected $fillable = [
        'tr_transaction_ms_coa_uuid',
        'tr_transaction_date',
        'tr_transaction_desc',
        'tr_transaction_debit',
        'tr_transaction_credit',
        'tr_transaction_status',
        'tr_transaction_created_date',
        'tr_transaction_updated_date',
    ];

    public function coa()
    {
        return $this->belongsTo(MsCoa::class, 'tr_transaction_ms_coa_uuid', 'ms_coa_uuid');
    }
}
