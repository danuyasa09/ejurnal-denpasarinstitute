<?php

namespace App\Filament\Resources\Proceedings;

use App\Filament\Resources\Proceedings\Pages\CreateProceeding;
use App\Filament\Resources\Proceedings\Pages\EditProceeding;
use App\Filament\Resources\Proceedings\Pages\ListProceedings;
use App\Filament\Schemas\IndexingLinksSection;
use App\Models\Proceeding;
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

class ProceedingResource extends Resource
{
    protected static ?string $model = Proceeding::class;

    protected static ?string $modelLabel = 'Prosiding';

    protected static ?string $pluralModelLabel = 'Prosiding';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Identitas Prosiding')
                    ->description('Informasi dasar prosiding seminar atau konferensi yang ditampilkan pada halaman Prosiding.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->label('Judul Prosiding')->required()->maxLength(255)->columnSpanFull(),
                        TextInput::make('code')->label('Singkatan / Kode')->required()->maxLength(255)->unique(ignoreRecord: true),
                        Select::make('category_id')->label('Kategori')->relationship('category', 'name')->searchable()->preload(),
                        TextInput::make('isbn_issn')->label('ISBN / E-ISSN')->maxLength(255),
                        TextInput::make('event_date')->label('Tanggal / Tahun')->maxLength(255)->placeholder('Contoh: 15–16 Oktober 2026'),
                        TextInput::make('organizer')->label('Penyelenggara')->maxLength(255),
                        TextInput::make('location')->label('Lokasi Acara')->maxLength(255)->placeholder('Contoh: Denpasar, Bali / Online'),
                        TextInput::make('publisher')->label('Penerbit')->maxLength(255),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->minValue(0)->default(0)->required(),
                        Toggle::make('is_published')->label('Tampilkan di portal')->default(true)->columnSpanFull(),
                    ]),
                IndexingLinksSection::make('Tambah, ubah, atau hapus tautan profil prosiding pada lembaga pengindex sesuai kebutuhan.'),
                Section::make('Konten & Tautan Prosiding')
                    ->description('Tautan untuk tombol Selengkapnya dan Prosiding Jurnal, deskripsi, serta sampul prosiding.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('detail_url')
                            ->label('Link Info (Button Selengkapnya)')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://...')
                            ->helperText('Opsional; jika kosong akan menampilkan ringkasan prosiding dalam pop-up detail.'),
                        TextInput::make('proceeding_url')
                            ->label('Link Prosiding Jurnal (Button Prosiding Jurnal)')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://...')
                            ->helperText('Dibuka saat tombol Prosiding Jurnal diklik.'),
                        Textarea::make('description')->label('Deskripsi Prosiding')->required()->rows(5)->maxLength(10000)->columnSpanFull(),
                        FileUpload::make('cover')
                            ->label('Unggah cover prosiding')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(4096)
                            ->disk('public')
                            ->directory('proceedings')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kode')->searchable(),
                TextColumn::make('title')->label('Judul')->searchable()->wrap(),
                TextColumn::make('category.name')->label('Kategori'),
                TextColumn::make('event_date')->label('Tahun / Tanggal'),
                IconColumn::make('is_published')->label('Terbit')->boolean(),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->filters([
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
            'index' => ListProceedings::route('/'),
            'create' => CreateProceeding::route('/create'),
            'edit' => EditProceeding::route('/{record}/edit'),
        ];
    }
}
