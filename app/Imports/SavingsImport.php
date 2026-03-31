<?php

namespace App\Imports;

use App\Models\Saving;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SavingsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // row structure expected: email, type, amount, date
        $user = User::where('email', $row['email'])->first();

        if (!$user) {
            return null;
        }

        return new Saving([
            'user_id' => $user->id,
            'type'    => $row['type'], // pokok, wajib, sukarela
            'amount'  => $row['amount'],
            'date'    => $row['date'] ?? now(),
        ]);
    }
}
