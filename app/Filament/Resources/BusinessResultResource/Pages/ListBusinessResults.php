<?php

namespace App\Filament\Resources\BusinessResultResource\Pages;

use App\Filament\Resources\BusinessResultResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBusinessResults extends ListRecords
{
    protected static string $resource = BusinessResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::class::make()->visible(fn() => auth()->user()->is_admin),
        ];
    }
}
