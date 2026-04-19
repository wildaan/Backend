<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TrTransactionExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    protected $dateFrom;
    protected $dateTo;

    public function __construct($dateFrom = null, $dateTo = null)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function collection()
    {
        $query = Transaction::with('coa.category');
        
        if ($this->dateFrom) {
            $query->whereDate('tr_transaction_date', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('tr_transaction_date', '<=', $this->dateTo);
        }

        return $query->orderBy('tr_transaction_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Date',
            'COA Code',
            'COA Name',
            'Category',
            'Description',
            'Debit',
            'Credit',
            'Status',
            'Created At'
        ];
    }

    public function map($row): array
    {
        return [
            $row->tr_transaction_id,
            $row->tr_transaction_date,
            $row->coa->ms_coa_code ?? '-',
            $row->coa->ms_coa_name ?? '-',
            $row->coa->category->ms_coa_category_name ?? '-',
            $row->tr_transaction_desc,
            $row->tr_transaction_debit,
            $row->tr_transaction_credit,
            $row->tr_transaction_status == 1 ? 'Active' : 'Inactive',
            $row->tr_transaction_created_date,
        ];
    }
}
