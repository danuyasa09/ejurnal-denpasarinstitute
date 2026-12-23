<?php

namespace App\Filament\Resources\PortalLinks;

use App\Filament\Resources\PortalLinks\Pages\CreatePortalLink;
use App\Filament\Resources\PortalLinks\Pages\EditPortalLink;
use App\Filament\Resources\PortalLinks\Pages\ListPortalLinks;
use App\Models\PortalLink;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PortalLinkResource extends Resource
{
    protected static ?string $model = PortalLink::class;

    protected static ?string $modelLabel = 'Tautan';

    protected static ?string $pluralModelLabel = 'Navigasi & Tautan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Detail Tautan Navigasi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('label')->label('Teks tautan')->required()->maxLength(255),
                        Select::make('placement')->label('Posisi')->options(['header' => 'Navigasi utama', 'footer_important' => 'Footer: Tautan Penting', 'footer_navigation' => 'Footer: Navigasi Portal', 'social' => 'Media sosial'])->required(),
                        TextInput::make('url')->label('URL atau anchor')->required()->maxLength(2048)->rules(['regex:~^(https?://[^\s]+|/[a-zA-Z0-9_/-]*|#[a-zA-Z][a-zA-Z0-9_-]*)$~'])->helperText('Gunakan https://, path internal seperti /prosiding atau /book, atau anchor seperti #jurnal.')->columnSpanFull(),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->minValue(0)->default(0)->required(),
                        Toggle::make('is_published')->label('Tampilkan')->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')->label('Teks')->searchable(),
                TextColumn::make('placement')->label('Posisi'),
                TextColumn::make('url')->label('URL')->limit(45),
                ToggleColumn::make('is_published')->label('Aktif'),
            ])
            ->filters([
                //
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
            'index' => ListPortalLinks::route('/'),
            'create' => CreatePortalLink::route('/create'),
            'edit' => EditPortalLink::route('/{record}/edit'),
        ];
    }
}
