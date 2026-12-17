@use('Filament\Support\Icons\Heroicon')

<x-filament::button
    tag="a"
    :href="route('home')"
    target="_blank"
    rel="noopener noreferrer"
    color="gray"
    outlined
    size="sm"
    labeled-from="sm"
    :icon="Heroicon::OutlinedGlobeAlt"
    tooltip="Lihat Portal Publik"
>
    Lihat Portal Publik
</x-filament::button>
