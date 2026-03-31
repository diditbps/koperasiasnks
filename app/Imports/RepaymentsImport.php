<?php

namespace App\Imports;

use App\Models\LoanRepayment;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class RepaymentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Mencoba memformat tanggal jika dalam format Excel (numeric) atau string
        $dueDate = is_numeric($row['due_date']) 
            ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['due_date']) 
            : Carbon::parse($row['due_date']);

        $paidDate = !empty($row['paid_date']) 
            ? (is_numeric($row['paid_date']) 
                ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['paid_date']) 
                : Carbon::parse($row['paid_date'])) 
            : null;

        return new LoanRepayment([
            'loan_id'  => $row['loan_id'],
            'amount'   => $row['amount'],
            'due_date' => $dueDate,
            'paid_date' => $paidDate,
            'status'   => strtolower($row['status'] ?? 'pending'),
        ]);
    }
}
