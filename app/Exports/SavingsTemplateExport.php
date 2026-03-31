<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SavingsTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            [
                'member@koperasi.com',
                'wajib',
                '100000',
                date('Y-m-d'),
            ],
            [
                'member@koperasi.com',
                'sukarela',
                '50000',
                date('Y-m-d'),
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'email',
            'type',
            'amount',
            'date',
        ];
    }
}
