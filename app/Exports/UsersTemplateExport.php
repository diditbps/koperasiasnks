<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            [
                'Budi Santoso',
                'budi@example.com',
                'password123',
                'active',
            ],
            [
                'Siti Aminah',
                'siti@example.com',
                'password123',
                'active',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'name',
            'email',
            'password',
            'status',
        ];
    }
}
