<?php

namespace App\Filament\Resources\TeamMembers;

use App\Filament\Resources\TeamMembers\Pages\CreateTeamMember;
use App\Filament\Resources\TeamMembers\Pages\EditTeamMember;
use App\Filament\Resources\TeamMembers\Pages\ListTeamMembers;
use App\Models\TeamMember;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static ?string $modelLabel = 'Editor / Reviewer';

    protected static ?string $pluralModelLabel = 'Editor & Reviewer';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Profil Editor / Reviewer')
                    ->description('Identitas, peran, dan daftar jurnal yang dikelola.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Nama')->required()->maxLength(255),
                        TextInput::make('initials')->label('Inisial')->required()->maxLength(4),
                        Select::make('role')->label('Peran')->options(['Editor' => 'Editor', 'Reviewer' => 'Reviewer'])->required(),
                        TextInput::make('institution')->label('Institusi')->required()->maxLength(255),
                        TextInput::make('journals')->label('Jurnal yang dikelola')->maxLength(255)->columnSpanFull(),
                    ]),
                Section::make('Tautan Akademik')
                    ->description('URL profil akademik editor atau reviewer.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('sinta_url')
                            ->label('Link SINTA')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://sinta.kemdiktisaintek.go.id/authors/profile/...'),
                        TextInput::make('scopus_url')
                            ->label('Link Scopus')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://www.scopus.com/authid/detail.uri?authorId=...'),
                        TextInput::make('orcid_url')
                            ->label('ORCID ID (URL)')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://orcid.org/0000-0000-0000-0000'),
                        TextInput::make('google_scholar_url')
                            ->label('Link Google Scholar')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://scholar.google.com/citations?user=...'),
                        TextInput::make('others_url')
                            ->label('Link Others')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->maxLength(2048)
                            ->placeholder('https://...')
                            ->columnSpanFull(),
                    ]),
                Section::make('Foto & Pengaturan Tampil')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('photo')->label('Foto')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)->disk('public')->directory('team')->visibility('public')->columnSpanFull(),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->minValue(0)->default(0)->required(),
                        Toggle::make('is_published')->label('Tampilkan di portal')->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('role')->label('Peran')->badge(),
                TextColumn::make('institution')->label('Institusi')->wrap(),
                IconColumn::make('is_published')->label('Terbit')->boolean(),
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
            'index' => ListTeamMembers::route('/'),
            'create' => CreateTeamMember::route('/create'),
            'edit' => EditTeamMember::route('/{record}/edit'),
        ];
    }
}
