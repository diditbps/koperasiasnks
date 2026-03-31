<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['email'])) {
            return null;
        }

        return User::updateOrCreate(
            ['email' => $row['email']],
            [
                'name' => $row['name'],
                'password' => Hash::make($row['password'] ?? 'koperasi123'),
                'is_admin' => false,
                'status' => $row['status'] ?? 'active',
            ]
        );
    }
}
