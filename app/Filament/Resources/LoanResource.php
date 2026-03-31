<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanResource\Pages;
use App\Filament\Resources\LoanResource\RelationManagers\RepaymentsRelationManager;
use App\Models\Loan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;

class LoanResource extends Resource
{
    protected static ?string $model = Loan::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $modelLabel = 'Pinjaman';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::class::make('user_id')
                    ->relationship('user', 'name')
                    ->default(auth()->id())
                    ->disabled(!auth()->user()->is_admin)
                    ->dehydrated(true)
                    ->required(),
                Forms\Components\TextInput::class::make('amount')
                    ->numeric()
                    ->prefix('Rp')
                    ->required()
                    ->maxValue(10000000)
                    ->helperText('Maksimal pinjaman Rp 10.000.000'),
                Forms\Components\DatePicker::class::make('date')
                    ->default(now())
                    ->required(),
                Forms\Components\Select::class::make('status')
                    ->options([
                        'pending' => 'Menunggu Persetujuan',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        'disbursed' => 'Dana Cair',
                        'paid' => 'Lunas',
                    ])
                    ->default('pending')
                    ->visible(fn () => auth()->user()->is_admin)
                    ->required(),
                Forms\Components\FileUpload::make('signed_document_path')
                    ->label('Upload Surat Pinjaman Tanda Tangan')
                    ->disk('public')
                    ->directory('loan-documents')
                    ->visibility('public')
                    ->acceptedFileTypes(['application/pdf', 'image/*'])
                    ->openable()
                    ->downloadable()
                    ->previewable()
                    ->visible(fn (Loan $record = null) => $record && ($record->status === 'approved' || $record->status === 'disbursed')),
                Forms\Components\Placeholder::make('sisa_pinjaman')
                    ->label('Sisa Pinjaman')
                    ->content(function (?Loan $record) {
                        if (!$record) return '-';
                        $paid = $record->repayments()->where('status', 'paid')->sum('amount');
                        return 'Rp ' . number_format($record->amount - $paid, 0, ',', '.');
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::class::make('id')
                    ->label('ID Pinjaman')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::class::make('user.name')
                    ->label('Nama Anggota')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::class::make('amount')
                    ->label('Jumlah Pinjaman')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::class::make('sisa_pinjaman')
                    ->label('Sisa Pinjaman')
                    ->money('IDR')
                    ->getStateUsing(function (Loan $record) {
                        $paid = $record->repayments()->where('status', 'paid')->sum('amount');
                        return $record->amount - $paid;
                    }),
                Tables\Columns\TextColumn::class::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'disbursed' => 'info',
                        'paid' => 'info',
                    }),
                Tables\Columns\IconColumn::class::make('signed_document_path')
                    ->label('Doc')
                    ->icon(fn ($state) => $state ? 'heroicon-o-document-check' : 'heroicon-o-document-minus')
                    ->color(fn ($state) => $state ? 'success' : 'gray'),
                Tables\Columns\TextColumn::class::make('date')
                    ->label('Tanggal Pengajuan')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::class::make('status'),
            ])
            ->headerActions([
                ExportAction::make()
            ])
            ->actions([
                Tables\Actions\Action::class::make('approve')
                    ->label('Setujui')
                    ->action(fn (Loan $record) => $record->update(['status' => 'approved', 'approved_by' => auth()->id()]))
                    ->color('success')
                    ->visible(fn (Loan $record) => auth()->user()->is_admin && $record->status === 'pending'),
                Tables\Actions\Action::class::make('reject')
                    ->label('Tolak')
                    ->action(fn (Loan $record) => $record->update(['status' => 'rejected']))
                    ->color('danger')
                    ->visible(fn (Loan $record) => auth()->user()->is_admin && $record->status === 'pending'),
                Tables\Actions\Action::make('downloadLetter')
                    ->label('Unduh Surat')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->visible(fn (Loan $record) => $record->status === 'approved' && !auth()->user()->is_admin && empty($record->signed_document_path))
                    ->action(function (Loan $record) {
                        $filePath = storage_path('app/public/FORMULIR PERMOHONAN PINJAMAN KOPERASI.docx');
                        
                        if (!file_exists($filePath)) {
                            \Filament\Notifications\Notification::make()
                                ->title('Gagal mengunduh')
                                ->body('File template surat belum tersedia di server.')
                                ->danger()
                                ->send();
                            return;
                        }
                        
                        return response()->download($filePath);
                    }),
                Tables\Actions\Action::make('viewDocument')
                    ->label('Lihat Dokumen')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->visible(fn (Loan $record) => $record->signed_document_path)
                    ->url(fn (Loan $record) => asset('storage/' . $record->signed_document_path), shouldOpenInNewTab: true),
                Tables\Actions\ViewAction::class::make(),
                Tables\Actions\EditAction::class::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::class::make([
                    Tables\Actions\DeleteBulkAction::class::make(),
                    ExportBulkAction::make(),
                ])->visible(fn () => auth()->user()->is_admin),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                if (!auth()->user()->is_admin) {
                    return $query->where('user_id', auth()->id());
                }
                return $query;
            });
    }

    public static function getRelations(): array
    {
        return [
            RepaymentsRelationManager::class,
        ];
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        if (auth()->user()->is_admin) {
            return true;
        }

        if (in_array($record->status, ['disbursed', 'paid', 'rejected'])) {
            return false;
        }

        if ($record->status === 'approved' && $record->signed_document_path) {
            return false;
        }

        return true;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLoans::route('/'),
            'create' => Pages\CreateLoan::route('/create'),
            'view' => Pages\ViewLoan::route('/{record}'),
            'edit' => Pages\EditLoan::route('/{record}/edit'),
        ];
    }
}
