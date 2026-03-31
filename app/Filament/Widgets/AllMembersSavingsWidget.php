<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class AllMembersSavingsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Daftar Simpanan Seluruh Anggota';
    
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::query()
                    ->where('is_admin', false)
                    ->withSum(['savings as total_wajib' => function (Builder $query) {
                        $query->where('type', 'wajib');
                    }], 'amount')
                    ->withSum(['savings as total_sukarela' => function (Builder $query) {
                        $query->where('type', 'sukarela');
                    }], 'amount')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Anggota')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_wajib')
                    ->label('Total Wajib')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_sukarela')
                    ->label('Total Sukarela')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_simpanan')
                    ->label('Total Simpanan')
                    ->money('IDR')
                    ->getStateUsing(fn (User $record): float => ($record->total_wajib ?? 0) + ($record->total_sukarela ?? 0))
                    ->sortable(),
            ])
            ->headerActions([
                ExportAction::make()
            ]);
    }

    public static function canView(): bool
    {
        // Viewable by everyone (Member & Admin) as per transparency requirement
        return true;
    }
}
