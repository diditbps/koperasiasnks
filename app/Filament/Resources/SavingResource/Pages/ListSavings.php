<?php

namespace App\Filament\Resources\SavingResource\Pages;

use App\Filament\Resources\SavingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSavings extends ListRecords
{
    protected static string $resource = SavingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::class::make()->visible(fn() => auth()->user()->is_admin),
            Actions\Action::make('downloadTemplate')
                ->label('Download Template')
                ->color('gray')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn () => \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SavingsTemplateExport, 'template_simpanan.xlsx'))
                ->visible(fn() => auth()->user()->is_admin),
            Actions\Action::make('importSavings')
                ->label('Import Simpanan')
                ->form([
                    \Filament\Forms\Components\FileUpload::make('file')
                        ->required(),
                ])
                ->action(function (array $data) {
                    \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\SavingsImport, storage_path('app/public/' . $data['file']));
                    \Filament\Notifications\Notification::make()
                        ->title('Simpanan berhasil diimport')
                        ->success()
                        ->send();
                })
                ->visible(fn() => auth()->user()->is_admin),
        ];
    }
}
