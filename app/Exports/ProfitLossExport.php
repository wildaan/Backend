<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProfitLossExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    private $data;
    private $dateFrom;
    private $dateTo;

    public function __construct($data, $dateFrom, $dateTo)
    {
        $this->data = $data;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function headings(): array
    {
        $headers = ['Category'];
        foreach ($this->data['months'] as $m) {
            $headers[] = $m;
        }

        $subheaders = ['']; // Empty string under 'Category'
        foreach ($this->data['months'] as $m) {
            $subheaders[] = 'Amount';
        }

        return [
            ['Laporan Profit/Loss'],
            ['Periode:', $this->dateFrom . ' s/d ' . $this->dateTo],
            ['Tanggal Generate:', now()->format('Y-m-d H:i:s')],
            [],
            $headers,
            $subheaders
        ];
    }

    public function array(): array
    {
        $rows = [];
        $months = $this->data['months'];

        // Income Section
        foreach ($this->data['income'] ?? [] as $cat) {
            $row = [$cat['category_name']];
            foreach ($months as $m) $row[] = $cat['amounts'][$m];
            $rows[] = $row;
        }

        $totalIncomeRow = ['Total Income'];
        foreach ($months as $m) $totalIncomeRow[] = $this->data['total_income'][$m];
        $rows[] = $totalIncomeRow;

        // Expense Section
        foreach ($this->data['expense'] ?? [] as $cat) {
            $row = [$cat['category_name']];
            foreach ($months as $m) $row[] = $cat['amounts'][$m];
            $rows[] = $row;
        }

        $totalExpenseRow = ['Total Expense'];
        foreach ($months as $m) $totalExpenseRow[] = $this->data['total_expense'][$m];
        $rows[] = $totalExpenseRow;

        // NET
        $netRow = ['Net Income'];
        foreach ($months as $m) $netRow[] = $this->data['net'][$m];
        $rows[] = $netRow;

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            5 => ['font' => ['bold' => true]],
            6 => ['font' => ['bold' => true]],
        ];
    }
}
