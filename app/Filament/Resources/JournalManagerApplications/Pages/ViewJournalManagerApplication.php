<?php

namespace App\Filament\Resources\JournalManagerApplications\Pages;

use App\Filament\Resources\JournalManagerApplications\JournalManagerApplicationResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewJournalManagerApplication extends ViewRecord
{
    protected static string $resource = JournalManagerApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
