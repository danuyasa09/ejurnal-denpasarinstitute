<?php

namespace App\Filament\Schemas;

use App\Models\Journal;
use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class IndexingLinksSection
{
    /**
     * Build the reusable dynamic indexing links repeater section.
     */
    public static function make(string $description): Section
    {
        return Section::make('Tautan Pengindex')
            ->description($description)
            ->columns(1)
            ->schema([
                Repeater::make('indexing_links')
                    ->hiddenLabel()
                    ->compact()
                    ->table([
                        TableColumn::make('Nama Pengindex')
                            ->markAsRequired()
                            ->width('34%'),
                        TableColumn::make('Link / URL')
                            ->markAsRequired()
                            ->width('66%'),
                    ])
                    ->defaultItems(0)
                    ->addActionLabel('Tambah Pengindex')
                    ->reorderable(false)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('label')
                            ->label('Nama Pengindex')
                            ->hiddenLabel()
                            ->placeholder('Contoh: Garuda, SINTA, DOAJ, Google Scholar')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('url')
                            ->label('Link / URL')
                            ->hiddenLabel()
                            ->placeholder('https://...')
                            ->url()
                            ->rules(['required', 'url:http,https'])
                            ->maxLength(2048),
                    ])
                    ->rule(static function (): Closure {
                        return static function (string $attribute, mixed $value, Closure $fail): void {
                            if (! is_array($value)) {
                                return;
                            }

                            $seen = [];

                            foreach ($value as $item) {
                                if (! is_array($item)) {
                                    continue;
                                }

                                $label = trim((string) ($item['label'] ?? ''));

                                if ($label === '') {
                                    continue;
                                }

                                $key = mb_strtolower(Journal::normalizeIndexingKey($label));

                                if (isset($seen[$key])) {
                                    $fail('Nama pengindex "'.$label.'" tidak boleh duplikat.');

                                    return;
                                }

                                $seen[$key] = true;
                            }
                        };
                    }),
            ]);
    }
}
