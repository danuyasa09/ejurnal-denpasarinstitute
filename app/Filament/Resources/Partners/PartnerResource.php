<?php

namespace App\Filament\Resources\Partners;

use App\Filament\Resources\Partners\Pages\CreatePartner;
use App\Filament\Resources\Partners\Pages\EditPartner;
use App\Filament\Resources\Partners\Pages\ListPartners;
use App\Models\Partner;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static ?string $modelLabel = 'Mitra Partnership';

    protected static ?string $pluralModelLabel = 'Partnership Program';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Identitas Mitra')
                    ->description('Nama, kategori, dan tautan website mitra yang ditampilkan pada Partnership Program.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Mitra')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('category')
                            ->label('Jenis / Label Mitra')
                            ->required()
                            ->default('MITRA INDUSTRI')
                            ->datalist(array_values(Partner::CATEGORY_OPTIONS))
                            ->maxLength(255)
                            ->placeholder('Contoh: MITRA INDUSTRI, MITRA AKADEMIK, MITRA INTERNASIONAL'),
                        TextInput::make('url')
                            ->label('Link Website Mitra')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://...')
                            ->helperText('Opsional. Jika diisi, kartu mitra dapat diklik untuk membuka halaman mitra.')
                            ->columnSpanFull(),
                    ]),
                Section::make('Logo & Pengaturan Tampil')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo Mitra')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                            ->maxSize(4096)
                            ->disk('public')
                            ->directory('partners')
                            ->visibility('public')
                            ->helperText('Opsional. Jika kosong, sistem menampilkan ikon gedung bawaan.')
                            ->columnSpanFull(),
                        Select::make('row_number')
                            ->label('Baris Marquee')
                            ->options([
                                1 => 'Baris 1 (Gerak ke Kiri)',
                                2 => 'Baris 2 (Gerak ke Kanan)',
                            ])
                            ->default(1)
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Toggle::make('is_published')
                            ->label('Tampilkan di portal')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('logo')->label('Logo')->disk('public')->circular(),
                TextColumn::make('name')->label('Nama Mitra')->searchable()->sortable(),
                TextColumn::make('category')->label('Jenis Mitra')->badge()->searchable(),
                TextColumn::make('row_number')
                    ->label('Baris')
                    ->formatStateUsing(fn (int $state): string => $state === 2 ? 'Baris 2' : 'Baris 1')
                    ->sortable(),
                IconColumn::make('is_published')->label('Terbit')->boolean(),
                TextColumn::make('sort_order')->label('Urutan')->sortable(),
            ])
            ->filters([
                SelectFilter::make('row_number')
                    ->label('Baris Marquee')
                    ->options([
                        1 => 'Baris 1',
                        2 => 'Baris 2',
                    ]),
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
            'index' => ListPartners::route('/'),
            'create' => CreatePartner::route('/create'),
            'edit' => EditPartner::route('/{record}/edit'),
        ];
    }
}
