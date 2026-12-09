<?php

namespace App\Filament\Resources\JournalManagerApplications;

use App\Filament\Resources\JournalManagerApplications\Pages\EditJournalManagerApplication;
use App\Filament\Resources\JournalManagerApplications\Pages\ListJournalManagerApplications;
use App\Filament\Resources\JournalManagerApplications\Pages\ViewJournalManagerApplication;
use App\Models\JournalManagerApplication;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class JournalManagerApplicationResource extends Resource
{
    protected static ?string $model = JournalManagerApplication::class;

    protected static ?string $modelLabel = 'Pendaftar Pengelola';

    protected static ?string $pluralModelLabel = 'Pendaftar Pengelola';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Data Diri & Kontak')
                    ->columns(2)
                    ->schema([
                        TextInput::make('full_name')->label('Nama Lengkap dengan Gelar')->required()->maxLength(255),
                        TextInput::make('whatsapp')->label('HP/ Whatsapp')->required()->maxLength(50),
                        TextInput::make('affiliation')->label('Afiliasi/Institusi')->maxLength(255),
                        TextInput::make('email')->label('E-MAIL')->email()->maxLength(255),
                        TextInput::make('field_of_study')->label('Bidang Ilmu')->maxLength(255)->columnSpanFull(),
                        Textarea::make('address')->label('Alamat')->rows(3)->maxLength(1000)->columnSpanFull(),
                    ]),
                Section::make('Peran & Jurnal Pilihan')
                    ->columns(1)
                    ->schema([
                        Toggle::make('has_editorial_experience')->label('Pengalaman Editor / Reviewer'),
                        CheckboxList::make('roles')
                            ->label('Daftar Sebagai')
                            ->options(array_combine(JournalManagerApplication::ROLE_OPTIONS, JournalManagerApplication::ROLE_OPTIONS))
                            ->columns(2),
                        TagsInput::make('journals')->label('Daftar pada Jurnal'),
                        Textarea::make('short_profile')->label('Profil Singkat')->rows(4)->maxLength(5000),
                        Toggle::make('willing_to_be_listed')->label('Bersedia dicantumkan di website')->required(),
                    ]),
                Section::make('ID Akademik & Pengindex')
                    ->columns(2)
                    ->schema([
                        TextInput::make('orcid_id')->label('ORCID ID')->maxLength(100),
                        TextInput::make('sinta_id')->label('SINTA ID')->maxLength(100),
                        TextInput::make('scopus_id')->label('SCOPUS ID')->maxLength(100),
                        TextInput::make('google_scholar_id')->label('Google Scholar ID')->maxLength(100),
                    ]),
                Section::make('Berkas Unggahan')
                    ->columns(3)
                    ->schema([
                        FileUpload::make('photo_path')
                            ->label('Foto Setengah Badan')
                            ->disk('local')
                            ->directory('manager-applications/photos')
                            ->downloadable()
                            ->openable(),
                        FileUpload::make('statement_letter_path')
                            ->label('Surat Pernyataan')
                            ->disk('local')
                            ->directory('manager-applications/statement-letters')
                            ->downloadable()
                            ->openable(),
                        FileUpload::make('cv_path')
                            ->label('CV')
                            ->disk('local')
                            ->directory('manager-applications/cvs')
                            ->downloadable()
                            ->openable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Nama Lengkap')->searchable()->sortable()->wrap(),
                TextColumn::make('whatsapp')->label('HP/ Whatsapp')->searchable(),
                TextColumn::make('affiliation')->label('Afiliasi')->searchable()->wrap(),
                TextColumn::make('roles')->label('Peran')->badge(),
                TextColumn::make('journals')->label('Jurnal Pilihan')->badge()->limitList(2),
                IconColumn::make('willing_to_be_listed')->label('Bersedia')->boolean(),
                TextColumn::make('created_at')->label('Tanggal Daftar')->dateTime('d M Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('download_photo')
                    ->label('Foto')
                    ->icon(Heroicon::OutlinedPhoto)
                    ->visible(fn (JournalManagerApplication $record): bool => filled($record->photo_path) && Storage::disk('local')->exists($record->photo_path))
                    ->action(fn (JournalManagerApplication $record) => Storage::disk('local')->download($record->photo_path)),
                Action::make('download_statement')
                    ->label('Surat')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->visible(fn (JournalManagerApplication $record): bool => filled($record->statement_letter_path) && Storage::disk('local')->exists($record->statement_letter_path))
                    ->action(fn (JournalManagerApplication $record) => Storage::disk('local')->download($record->statement_letter_path)),
                Action::make('download_cv')
                    ->label('CV')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->visible(fn (JournalManagerApplication $record): bool => filled($record->cv_path) && Storage::disk('local')->exists($record->cv_path))
                    ->action(fn (JournalManagerApplication $record) => Storage::disk('local')->download($record->cv_path)),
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
            'index' => ListJournalManagerApplications::route('/'),
            'view' => ViewJournalManagerApplication::route('/{record}'),
            'edit' => EditJournalManagerApplication::route('/{record}/edit'),
        ];
    }
}
