<?php

namespace App\Filament\Resources\Journals;

use App\Filament\Resources\Journals\Pages\ManageJournals;
use App\Models\Journal;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class JournalResource extends Resource
{
    protected static ?string $model = Journal::class;

    protected static ?string $modelLabel = 'Jurnal';

    protected static ?string $pluralModelLabel = 'Jurnal';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label('Judul')->required()->maxLength(255),
                TextInput::make('code')->label('Singkatan')->required()->maxLength(255)->unique(ignoreRecord: true),
                Select::make('category_id')->label('Kategori')->relationship('category', 'name')->searchable()->preload(),
                Toggle::make('is_reputable')->label('Reputable Journal')->default(false)->live(),
                TextInput::make('issn')->label('E-ISSN')->maxLength(255),
                TextInput::make('publisher')->label('Penerbit')->maxLength(255)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                TextInput::make('official_email')->label('Email resmi')->email()->maxLength(255)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                TextInput::make('indexing_links.scopus')->label('Link Scopus')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                TextInput::make('indexing_links.sinta')->label('Link SINTA')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                TextInput::make('indexing_links.wos')->label('Link Web of Science')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                TextInput::make('indexing_links.google_scholar')->label('Link Google Scholar')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                TextInput::make('indexing_links.garuda')->label('Link Garuda')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                TextInput::make('journal_url')->label('Link Selengkapnya')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)->visible(fn ($get): bool => (bool) $get('is_reputable')),
                Textarea::make('description')->label('Deskripsi Jurnal')->required()->maxLength(10000)->columnSpanFull(),
                FileUpload::make('cover')->label('Unggah cover jurnal')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)->disk('public')->directory('journals')->visibility('public'),
                TextInput::make('ojs_url')->label('Link current journal')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                TextInput::make('sort_order')->label('Urutan')->numeric()->minValue(0)->default(0)->required(),
                Toggle::make('is_published')->label('Tampilkan di portal')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Singkatan')->searchable(),
                TextColumn::make('title')->label('Judul')->searchable()->wrap(),
                TextColumn::make('category.name')->label('Kategori'),
                IconColumn::make('is_reputable')->label('Reputable')->boolean(),
                IconColumn::make('is_published')->label('Terbit')->boolean(),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_reputable')->label('Reputable Journal'),
                TernaryFilter::make('is_published')->label('Status Terbit'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageJournals::route('/'),
        ];
    }
}
