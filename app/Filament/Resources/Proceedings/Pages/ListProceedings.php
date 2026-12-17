<?php

namespace App\Filament\Resources\Proceedings\Pages;

use App\Filament\Resources\Proceedings\ProceedingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProceedings extends ListRecords
{
    protected static string $resource = ProceedingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
