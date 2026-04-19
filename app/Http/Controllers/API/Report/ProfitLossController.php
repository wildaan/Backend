<?php

namespace App\Http\Controllers\API\Report;

use App\Http\Controllers\Controller;
use App\Models\Transaction as TrTransaction;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ProfitLossController extends Controller
{
    private $incomeCategories = ['Salary', 'Other Income'];

    /**
     * Generate the structured report data.
     */
    private function generateReportData($dateFrom, $dateTo)
    {
        $transactions = TrTransaction::with('coa.category')
            ->whereDate('tr_transaction_date', '>=', $dateFrom)
            ->whereDate('tr_transaction_date', '<=', $dateTo)
            ->get();

        $start = \Carbon\Carbon::parse($dateFrom)->startOfMonth();
        $end = \Carbon\Carbon::parse($dateTo)->startOfMonth();

        $months = [];
        for ($date = $start->copy(); $date->lte($end); $date->addMonth()) {
            $months[] = $date->format('Y-m');
        }

        $zeroMatrix = [];
        foreach ($months as $m) $zeroMatrix[$m] = 0;

        $structured = [
            'months' => $months,
            'income' => [],
            'expense' => [],
            'total_income' => $zeroMatrix,
            'total_expense' => $zeroMatrix,
            'net' => $zeroMatrix
        ];

        $tempGroups = [
            'income' => [],
            'expense' => []
        ];

        // Aggregate by COA and Category
        foreach ($transactions as $trx) {
            if (!$trx->coa || !$trx->coa->category) continue;

            $catName = $trx->coa->category->ms_coa_category_name;
            $catType = in_array($catName, $this->incomeCategories) ? 'income' : 'expense';
            $trxMonth = \Carbon\Carbon::parse($trx->tr_transaction_date)->format('Y-m');

            if (!in_array($trxMonth, $months)) continue;

            if (!isset($tempGroups[$catType][$catName])) {
                $tempGroups[$catType][$catName] = [
                    'category_name' => $catName,
                    'amounts' => $zeroMatrix
                ];
            }

            $debit = (float) $trx->tr_transaction_debit;
            $credit = (float) $trx->tr_transaction_credit;

            // Define logic: Income = Credit - Debit, Expense = Debit - Credit
            if ($catType === 'income') {
                $netCoa = $credit - $debit;
                $structured['total_income'][$trxMonth] += $netCoa;
            } else {
                $netCoa = $debit - $credit;
                $structured['total_expense'][$trxMonth] += $netCoa;
            }
            $tempGroups[$catType][$catName]['amounts'][$trxMonth] += $netCoa;
        }

        $grandTotalIncome = 0;
        $grandTotalExpense = 0;
        $grandNet = 0;

        foreach ($months as $m) {
            $structured['net'][$m] = $structured['total_income'][$m] - $structured['total_expense'][$m];
            $grandTotalIncome += $structured['total_income'][$m];
            $grandTotalExpense += $structured['total_expense'][$m];
            $grandNet += $structured['net'][$m];
        }

        // Format into indexed arrays
        $structured['income'] = array_values($tempGroups['income']);
        $structured['expense'] = array_values($tempGroups['expense']);
        $structured['grand_total_income'] = $grandTotalIncome;
        $structured['grand_total_expense'] = $grandTotalExpense;
        $structured['grand_net'] = $grandNet;

        return $structured;
    }

    /**
     * Get Profit/Loss Report (JSON)
     */
    public function listdata(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $data = $this->generateReportData($request->date_from, $request->date_to);

        return ApiResponse::success($data);
    }

    /**
     * Download Profit/Loss Report via Excel
     */
    public function export(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        $data = $this->generateReportData($request->date_from, $request->date_to);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Titles
        $sheet->setCellValue('A1', 'Laporan Profit/Loss');
        $sheet->setCellValue('A2', 'Periode: ' . $request->date_from . ' s/d ' . $request->date_to);
        $sheet->setCellValue('A3', 'Tanggal Generate: ' . now()->format('Y-m-d H:i:s'));

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:A3')->getFont()->setBold(true);

        // Headers
        $colIndex = 1; // A
        $sheet->setCellValue([$colIndex, 5], 'Category');
        
        $colIndex++; // B
        foreach ($data['months'] as $m) {
            $sheet->setCellValue([$colIndex, 5], $m);
            $sheet->setCellValue([$colIndex, 6], 'Amount');
            $colIndex++;
        }

        // Data Body
        $row = 7;
        
        // Income Section
        foreach ($data['income'] as $cat) {
            $colIndex = 1;
            $sheet->setCellValue([$colIndex++, $row], $cat['category_name']);
            foreach ($data['months'] as $m) {
                $sheet->setCellValue([$colIndex++, $row], $cat['amounts'][$m]);
            }
            $row++;
        }
        
        // Total Income
        $colIndex = 1;
        $sheet->setCellValue([$colIndex++, $row], 'Total Income');
        foreach ($data['months'] as $m) {
            $sheet->setCellValue([$colIndex++, $row], $data['total_income'][$m]);
        }
        
        $lastColStr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($data['months']) + 1);

        // Styling Income Total
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getFont()->setBold(true);
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8F9FA');
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
        $row += 2;

        // Expense Section
        foreach ($data['expense'] as $cat) {
            $colIndex = 1;
            $sheet->setCellValue([$colIndex++, $row], $cat['category_name']);
            foreach ($data['months'] as $m) {
                $sheet->setCellValue([$colIndex++, $row], $cat['amounts'][$m]);
            }
            $row++;
        }
        
        // Total Expense
        $colIndex = 1;
        $sheet->setCellValue([$colIndex++, $row], 'Total Expense');
        foreach ($data['months'] as $m) {
            $sheet->setCellValue([$colIndex++, $row], $data['total_expense'][$m]);
        }
        
        // Styling Expense Total
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getFont()->setBold(true);
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF8F9FA');
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
        $row += 2;

        // Net Net
        $colIndex = 1;
        $sheet->setCellValue([$colIndex++, $row], 'Net Income');
        foreach ($data['months'] as $m) {
            $sheet->setCellValue([$colIndex++, $row], $data['net'][$m]);
        }
        
        // Styling Net Total
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getFont()->setBold(true);
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_DOUBLE);
        $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->getBorders()->getTop()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // General formatting layout
        $sheet->mergeCells('A5:A6');
        $sheet->getStyle('A5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        
        // Headers Styling
        $sheet->getStyle("A5:{$lastColStr}6")->getFont()->setBold(true);
        $sheet->getStyle("A5:{$lastColStr}6")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0F2F5');
        $sheet->getStyle("A5:{$lastColStr}6")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle("B5:{$lastColStr}6")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Standardize number formatting for all amount columns
        $sheet->getStyle("B7:{$lastColStr}{$row}")->getNumberFormat()->setFormatCode('#,##0');

        // Auto-size columns
        for ($i = 1; $i <= count($data['months']) + 1; $i++) {
            $sheet->getColumnDimensionByColumn($i)->setAutoSize(true);
        }

        $fileName = 'Profit_Loss_Report_' . time() . '.xlsx';

        return response()->streamDownload(function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
