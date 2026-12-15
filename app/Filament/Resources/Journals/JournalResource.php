<?php

namespace App\Filament\Resources\Journals;

use App\Filament\Resources\Journals\Pages\CreateJournal;
use App\Filament\Resources\Journals\Pages\EditJournal;
use App\Filament\Resources\Journals\Pages\ListJournals;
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
use Filament\Schemas\Components\Section;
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
            ->columns(1)
            ->components([
                Section::make('Identitas Jurnal')
                    ->description('Informasi dasar jurnal yang ditampilkan pada katalog portal.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->label('Judul')->required()->maxLength(255)->columnSpanFull(),
                        TextInput::make('code')->label('Singkatan')->required()->maxLength(255)->unique(ignoreRecord: true),
                        Select::make('category_id')->label('Kategori')->relationship('category', 'name')->searchable()->preload(),
                        TextInput::make('issn')->label('E-ISSN')->maxLength(255),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->minValue(0)->default(0)->required(),
                        Toggle::make('is_published')->label('Tampilkan di portal')->default(true),
                        Toggle::make('is_reputable')->label('Reputable Journal')->default(false)->live(),
                    ]),
                Section::make('Informasi Reputable Journal')
                    ->description('Data tambahan khusus untuk jurnal pada halaman Reputable Journal.')
                    ->columns(2)
                    ->visible(fn ($get): bool => (bool) $get('is_reputable'))
                    ->schema([
                        TextInput::make('publisher')->label('Penerbit')->maxLength(255),
                        TextInput::make('official_email')->label('Email resmi')->email()->maxLength(255),
                    ]),
                Section::make('Tautan Pengindex')
                    ->description('Alamat profil jurnal pada masing-masing lembaga pengindex.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('indexing_links.garuda')->label('Link Garuda')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                        TextInput::make('indexing_links.sinta')->label('Link SINTA')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                        TextInput::make('indexing_links.scopus')->label('Link Scopus')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                        TextInput::make('indexing_links.wos')->label('Link Web of Science')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                        TextInput::make('indexing_links.copernicus')->label('Link Copernicus')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                        TextInput::make('indexing_links.others')->label('Link Others')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                    ]),
                Section::make('Konten & Tautan Jurnal')
                    ->description('Tautan untuk tombol Selengkapnya, Kunjungi, dan Kirim Naskah, deskripsi, serta sampul jurnal.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('journal_url')
                            ->label('Link Jurnal (Button Selengkapnya)')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://ejournal.../index.php/kode')
                            ->helperText('Dibuka saat tombol Selengkapnya diklik.'),
                        TextInput::make('ojs_url')
                            ->label('Link Current Jurnal (Button Kunjungi)')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://ejournal.../issue/current')
                            ->helperText('Dibuka saat tombol Kunjungi diklik.'),
                        TextInput::make('submission_url')
                            ->label('Link Kirim Naskah')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://ejournal.../about/submissions')
                            ->helperText('Dibuka saat jurnal dipilih dari modal Kirim Naskah (opsional; jika kosong akan memakai Link Jurnal / Link Current Jurnal).')
                            ->columnSpanFull(),
                        Textarea::make('description')->label('Deskripsi Jurnal')->required()->rows(5)->maxLength(10000)->columnSpanFull(),
                        FileUpload::make('cover')->label('Unggah cover jurnal')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)->disk('public')->directory('journals')->visibility('public')->columnSpanFull(),
                    ]),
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
            'index' => ListJournals::route('/'),
            'create' => CreateJournal::route('/create'),
            'edit' => EditJournal::route('/{record}/edit'),
        ];
    }
}
