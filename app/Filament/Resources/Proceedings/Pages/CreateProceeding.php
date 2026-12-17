<?php

namespace App\Filament\Resources\Proceedings\Pages;

use App\Filament\Resources\Proceedings\ProceedingResource;
use App\Models\Proceeding;
use Filament\Resources\Pages\CreateRecord;

class CreateProceeding extends CreateRecord
{
    protected static string $resource = ProceedingResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['indexing_links'] = Proceeding::repeaterItemsToIndexingLinks($data['indexing_links'] ?? null);

        return $data;
    }
}
