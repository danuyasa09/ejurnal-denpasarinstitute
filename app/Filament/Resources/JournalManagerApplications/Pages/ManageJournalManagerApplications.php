<?php

namespace App\Filament\Resources\JournalManagerApplications\Pages;

use App\Filament\Resources\JournalManagerApplications\JournalManagerApplicationResource;
use Filament\Resources\Pages\ManageRecords;

class ManageJournalManagerApplications extends ManageRecords
{
    protected static string $resource = JournalManagerApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
