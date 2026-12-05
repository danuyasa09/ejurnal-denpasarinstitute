<?php

namespace App\Filament\Resources\PortalLinks\Pages;

use App\Filament\Resources\PortalLinks\PortalLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePortalLinks extends ManageRecords
{
    protected static string $resource = PortalLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
