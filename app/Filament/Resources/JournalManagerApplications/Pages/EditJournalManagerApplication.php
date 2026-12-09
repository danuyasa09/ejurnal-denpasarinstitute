<?php

namespace App\Filament\Resources\JournalManagerApplications\Pages;

use App\Filament\Resources\JournalManagerApplications\JournalManagerApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditJournalManagerApplication extends EditRecord
{
    protected static string $resource = JournalManagerApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
