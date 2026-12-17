<?php

namespace App\Filament\Resources\Proceedings\Pages;

use App\Filament\Resources\Proceedings\ProceedingResource;
use App\Models\Proceeding;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProceeding extends EditRecord
{
    protected static string $resource = ProceedingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['indexing_links'] = Proceeding::indexingLinksToRepeaterItems($data['indexing_links'] ?? null);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['indexing_links'] = Proceeding::repeaterItemsToIndexingLinks($data['indexing_links'] ?? null);

        return $data;
    }
}
