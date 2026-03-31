<?php

namespace App\Filament\Resources\LoanRepaymentResource\Pages;

use App\Filament\Resources\LoanRepaymentResource;
use Filament\Resources\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\RepaymentsImport;

class ImportRepayments extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = LoanRepaymentResource::class;

    protected static string $view = 'filament.pages.import-repayments';
    
    protected static ?string $title = 'Import Cicilan Massal';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('file')
                    ->label('Pilih File Excel/CSV')
                    ->required()
                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv', 'application/csv']),
            ])
            ->statePath('data');
    }

    public function submit()
    {
        $data = $this->form->getState();
        $file = storage_path('app/public/' . $data['file']);

        try {
            Excel::import(new RepaymentsImport, $file);
            
            Notification::make()
                ->title('Berhasil mengimport data cicilan')
                ->success()
                ->send();

            return redirect(LoanRepaymentResource::getUrl('index'));
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal mengimport data')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
