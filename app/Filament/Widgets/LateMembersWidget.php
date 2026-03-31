<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;

class LateMembersWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Daftar Anggota Telat Bayar (> 3 Bulan)';
    
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::whereHas('loans.repayments', function ($query) {
                    $query->where('status', 'pending')
                        ->where('due_date', '<', now()->subMonths(3));
                })
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Anggota'),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email'),
            ]);
    }
}
