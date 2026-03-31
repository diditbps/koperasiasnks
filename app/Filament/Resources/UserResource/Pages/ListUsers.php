<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::class::make(),
            Actions\Action::make('downloadTemplate')
                ->label('Download Template')
                ->color('gray')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn () => \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\UsersTemplateExport, 'template_anggota.xlsx')),
            Actions\Action::make('importUsers')
                ->label('Import Anggota')
                ->color('info')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    Forms\Components\FileUpload::make('file')
                        ->label('Pilih File Excel')
                        ->required()
                ])
                ->action(function (array $data) {
                    \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\UsersImport, storage_path('app/public/' . $data['file']));
                    \Filament\Notifications\Notification::make()
                        ->title('Anggota berhasil diimport')
                        ->success()
                        ->send();
                }),
        ];
    }
}
