<?php

namespace App\Filament\Resources\SiteSettings;

use App\Filament\Resources\SiteSettings\Pages\EditSiteSetting;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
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
            ->columns(1)
            ->components([
                Section::make('Identitas Institusi & Branding')
                    ->description('Nama portal, logo utama, dan foto banner bawaan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')->label('Nama institusi')->required()->maxLength(255),
                        TextInput::make('tagline')->label('Tagline')->required()->maxLength(255),
                        FileUpload::make('logo')->label('Logo')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)->disk('public')->directory('branding')->visibility('public'),
                        FileUpload::make('banner')->label('Foto banner utama')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(8192)->disk('public')->directory('branding')->visibility('public')->helperText('Digunakan jika galeri slider hero belum diisi.'),
                    ]),
                Section::make('Teks & Slider Banner Utama (Hero)')
                    ->description('Judul, subjudul, catatan, dan daftar gambar slider pada hero section.')
                    ->columns(1)
                    ->schema([
                        TextInput::make('hero_title')->label('Judul banner')->required()->maxLength(255),
                        TextInput::make('hero_subtitle')->label('Subjudul banner')->required()->maxLength(255),
                        TextInput::make('hero_note')->label('Catatan banner')->required()->maxLength(255),
                        FileUpload::make('hero_slides')
                            ->label('Gambar slider hero')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxFiles(10)
                            ->maxSize(8192)
                            ->disk('public')
                            ->directory('branding/hero-slides')
                            ->visibility('public')
                            ->panelLayout('grid')
                            ->helperText('Unggah beberapa gambar untuk slider latar hero (maksimal 10 gambar). Urutan dapat digeser; jika diisi, gambar-gambar ini menggantikan slider bawaan.'),
                    ]),
                Section::make('Acak Katalog Jurnal')
                    ->description('Atur pengacakan tampilan daftar jurnal pada halaman utama portal.')
                    ->columns(2)
                    ->schema([
                        Toggle::make('journal_shuffle_on_load')
                            ->label('Acak urutan saat halaman dimuat')
                            ->helperText('Jika nonaktif, urutan awal mengikuti Sort Order masing-masing jurnal.')
                            ->default(false),
                        Toggle::make('journal_auto_shuffle')
                            ->label('Acak isi kartu otomatis berkala')
                            ->helperText('Jika aktif, isi kartu jurnal di tiap kotak berganti otomatis tanpa refresh halaman.')
                            ->live()
                            ->default(false),
                        TextInput::make('journal_shuffle_interval_seconds')
                            ->label('Interval acak otomatis')
                            ->numeric()
                            ->integer()
                            ->minValue(2)
                            ->maxValue(120)
                            ->default(5)
                            ->suffix('detik')
                            ->required()
                            ->disabled(fn (Get $get): bool => ! $get('journal_auto_shuffle'))
                            ->dehydrated()
                            ->helperText('Jeda waktu pergantian otomatis isi kartu (2–120 detik).')
                            ->columnSpanFull(),
                    ]),
                Section::make('Kontak & Tautan Portal')
                    ->description('Alamat kontak institusi dan tautan tombol aksi portal.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('email')->label('Email')->email()->required()->maxLength(255),
                        TextInput::make('location')->label('Lokasi')->required()->maxLength(255),
                        TextInput::make('submission_url')->label('URL Kirim Naskah')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                        TextInput::make('member_url')->label('URL Portal Anggota')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048),
                        TextInput::make('manager_url')->label('URL Form Pengelola')->url()->rules(['nullable', 'url:http,https'])->maxLength(2048)->columnSpanFull(),
                    ]),
                Section::make('Konten Footer')
                    ->description('Deskripsi singkat dan catatan hak cipta pada bagian bawah halaman.')
                    ->columns(1)
                    ->schema([
                        Textarea::make('footer_description')->label('Deskripsi footer')->required()->rows(3)->maxLength(5000),
                        Textarea::make('footer_note')->label('Catatan footer')->required()->rows(3)->maxLength(5000),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => EditSiteSetting::route('/'),
        ];
    }
}
