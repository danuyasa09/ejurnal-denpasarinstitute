<?php

namespace App\Filament\Resources\SiteSettings;

use App\Filament\Resources\SiteSettings\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $modelLabel = 'Pengaturan Portal';

    protected static ?string $pluralModelLabel = 'Pengaturan Portal';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('site_name')->label('Nama institusi')->required()->maxLength(255),
                TextInput::make('tagline')->label('Tagline')->required()->maxLength(255),
                TextInput::make('hero_title')->label('Judul banner')->required()->maxLength(255),
                TextInput::make('hero_subtitle')->label('Subjudul banner')->required()->maxLength(255),
                TextInput::make('hero_note')->label('Catatan banner')->required()->maxLength(255),
                FileUpload::make('logo')->label('Logo')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)->disk('public')->directory('branding')->visibility('public'),
                FileUpload::make('banner')->label('Foto banner')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(8192)->disk('public')->directory('branding')->visibility('public'),
                TextInput::make('email')->label('Email')->email()->required()->maxLength(255),
                TextInput::make('location')->label('Lokasi')->required()->maxLength(255),
                Textarea::make('footer_description')->label('Deskripsi footer')->required()->maxLength(5000),
                Textarea::make('footer_note')->label('Catatan footer')->required()->maxLength(5000),
                TextInput::make('submission_url')->label('URL Kirim Naskah')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                TextInput::make('member_url')->label('URL Portal Anggota')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                TextInput::make('manager_url')->label('URL Form Pengelola')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('site_name')->label('Portal'),
                TextColumn::make('email')->label('Email'),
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
            'index' => ManageSiteSettings::route('/'),
        ];
    }
}
