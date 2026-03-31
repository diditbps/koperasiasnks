<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessResultResource\Pages;
use App\Models\BusinessResult;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;

class BusinessResultResource extends Resource
{
    protected static ?string $model = BusinessResult::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $modelLabel = 'Hasil Usaha';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::class::make('period_month')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(12)
                    ->required(),
                Forms\Components\TextInput::class::make('period_year')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::class::make('profit')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                Forms\Components\TextInput::class::make('circulating_funds')
                    ->label('Dana Beredar')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::class::make('period_month')
                    ->label('Bulan'),
                Tables\Columns\TextColumn::class::make('period_year')
                    ->label('Tahun'),
                Tables\Columns\TextColumn::class::make('profit')
                    ->label('Keuntungan')
                    ->money('IDR'),
                Tables\Columns\TextColumn::class::make('circulating_funds')
                    ->label('Dana Beredar')
                    ->money('IDR'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                ExportAction::make()
            ])
            ->actions([
                Tables\Actions\EditAction::class::make()->visible(fn() => auth()->user()->is_admin),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::class::make([
                    Tables\Actions\DeleteBulkAction::class::make(),
                    ExportBulkAction::make(),
                ])->visible(fn() => auth()->user()->is_admin),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBusinessResults::route('/'),
        ];
    }
    
    public static function canCreate(): bool
    {
        return auth()->user()->is_admin;
    }
}
