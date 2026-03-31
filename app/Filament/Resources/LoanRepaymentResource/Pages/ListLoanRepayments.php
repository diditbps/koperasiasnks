<?php

namespace App\Filament\Resources\LoanRepaymentResource\Pages;

use App\Filament\Resources\LoanRepaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;

class ListLoanRepayments extends ListRecords
{
    protected static string $resource = LoanRepaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadTemplate')
                ->label('Download Template Import')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(function () {
                    $csvContent = "loan_id,email_anggota,amount,due_date,paid_date,status\n";
                    $csvContent .= "1,budi@koperasi.com,500000,2026-03-01,,pending\n";
                    $csvContent .= "1,budi@koperasi.com,500000,2026-02-01,2026-02-05,paid\n";
                    
                    return response()->streamDownload(function () use ($csvContent) {
                        echo $csvContent;
                    }, 'template_cicilan.csv');
                }),
            Action::make('import')
                ->label('Import Excel/CSV')
                ->icon('heroicon-o-plus-circle')
                ->color('success')
                ->url(fn (): string => LoanRepaymentResource::getUrl('import')),
            Actions\CreateAction::make(),
        ];
    }
}
