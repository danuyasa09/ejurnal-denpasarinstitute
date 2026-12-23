<?php

namespace App\Filament\Pages;

use App\Support\BooksCatalog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ManageBooks extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'Buku (Book)';

    protected static ?string $title = 'Manajemen Buku (Book)';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $slug = 'books';

    protected string $view = 'filament.pages.manage-books';

    /**
     * @return array{total: int, published: int, draft: int, categories: int}
     */
    public function getBookStats(): array
    {
        return BooksCatalog::stats();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('open_public_books')
                ->label('Lihat Halaman Book')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('books.index'), shouldOpenInNewTab: true),
            Action::make('create_book')
                ->label('Tambah Buku')
                ->icon(Heroicon::OutlinedPlus)
                ->modalHeading('Tambah Buku Baru')
                ->modalWidth('4xl')
                ->modalSubmitActionLabel('Simpan Buku')
                ->schema($this->bookFormSchema())
                ->action(function (array $data): void {
                    $book = BooksCatalog::create($data);
                    $this->flushCachedTableRecords();

                    Notification::make()
                        ->title('Buku berhasil ditambahkan')
                        ->body("Buku \"{$book['title']}\" telah ditambahkan ke katalog.")
                        ->success()
                        ->send();
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Daftar Katalog Buku')
            ->records(function (?string $search, ?array $filters, int|string $page, int|string $recordsPerPage): LengthAwarePaginator {
                $allBooks = collect(BooksCatalog::all());

                $selectedCategory = $filters['category']['value'] ?? null;
                $selectedStatus = $filters['status']['value'] ?? null;
                $normalizedSearch = mb_strtolower(trim((string) $search));

                $filtered = $allBooks->filter(function (array $book) use ($normalizedSearch, $selectedCategory, $selectedStatus): bool {
                    if (filled($selectedCategory) && ($book['category'] ?? '') !== $selectedCategory) {
                        return false;
                    }

                    $isPublished = ($book['is_published'] ?? true) !== false;
                    if ($selectedStatus === 'published' && ! $isPublished) {
                        return false;
                    }
                    if ($selectedStatus === 'draft' && $isPublished) {
                        return false;
                    }

                    if ($normalizedSearch !== '') {
                        $haystack = mb_strtolower(implode(' ', [
                            (string) ($book['title'] ?? ''),
                            (string) ($book['authors'] ?? ''),
                            (string) ($book['isbn'] ?? ''),
                            (string) ($book['category'] ?? ''),
                            (string) ($book['specs']['Penerbit'] ?? ''),
                        ]));

                        if (! str_contains($haystack, $normalizedSearch)) {
                            return false;
                        }
                    }

                    return true;
                })->values();

                $perPage = is_numeric($recordsPerPage) ? max(1, (int) $recordsPerPage) : max(1, $filtered->count());
                $currentPage = max(1, (int) $page);

                $items = $filtered
                    ->forPage($currentPage, $perPage)
                    ->mapWithKeys(static fn (array $book): array => [
                        (string) ($book['slug'] ?? '') => $book,
                    ]);

                return new LengthAwarePaginator(
                    items: $items,
                    total: $filtered->count(),
                    perPage: $perPage,
                    currentPage: $currentPage,
                    options: ['path' => request()->url()],
                );
            })
            ->columns([
                ImageColumn::make('cover_url')
                    ->label('Sampul')
                    ->defaultImageUrl(asset('images/journal-dummy.jpg'))
                    ->imageHeight(54)
                    ->imageWidth(38),
                TextColumn::make('title')
                    ->label('Judul & Penulis')
                    ->searchable()
                    ->wrap()
                    ->weight('semibold')
                    ->description(function (array $record): string {
                        $parts = array_filter([
                            Str::limit((string) ($record['authors'] ?? ''), 90),
                            filled($record['isbn'] ?? null) ? 'ISBN: '.$record['isbn'] : null,
                        ]);

                        return implode(' · ', $parts);
                    }),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),
                TextColumn::make('price_formatted')
                    ->label('Harga')
                    ->default('Hubungi Kami')
                    ->description(fn (array $record): ?string => filled($record['discount_price_formatted'] ?? null) ? 'Diskon: '.$record['discount_price_formatted'] : null),
                ToggleColumn::make('is_published')
                    ->label('Show / Hide')
                    ->getStateUsing(static fn (array $record): bool => ($record['is_published'] ?? true) !== false)
                    ->updateStateUsing(function (array $record, bool $state): bool {
                        $slug = (string) ($record['slug'] ?? '');
                        $updated = BooksCatalog::togglePublish($slug, $state);
                        $this->flushCachedTableRecords();

                        Notification::make()
                            ->title($updated ? 'Buku ditayangkan' : 'Buku disembunyikan')
                            ->body("Status \"{$record['title']}\" diperbarui.")
                            ->success()
                            ->send();

                        return $updated ?? $state;
                    }),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(fn (): array => BooksCatalog::categoryOptions()),
                SelectFilter::make('status')
                    ->label('Status Tayang')
                    ->options([
                        'published' => 'Show (Tampil)',
                        'draft' => 'Hide (Disembunyikan)',
                    ]),
            ])
            ->recordActions([
                Action::make('view_public')
                    ->label('Detail')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->visible(static fn (array $record): bool => ($record['is_published'] ?? true) !== false && filled($record['slug'] ?? null))
                    ->url(static fn (array $record): string => route('books.show', $record['slug']), shouldOpenInNewTab: true),
                Action::make('edit_book')
                    ->label('Edit')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->modalHeading(static fn (array $record): string => 'Edit Buku: '.Str::limit((string) ($record['title'] ?? ''), 48))
                    ->modalWidth('4xl')
                    ->modalSubmitActionLabel('Simpan Perubahan')
                    ->fillForm(static fn (array $record): array => BooksCatalog::toFormData($record))
                    ->schema($this->bookFormSchema())
                    ->action(function (array $record, array $data): void {
                        $updated = BooksCatalog::update((string) ($record['slug'] ?? ''), $data);
                        $this->flushCachedTableRecords();

                        if ($updated === null) {
                            Notification::make()
                                ->title('Buku tidak ditemukan')
                                ->danger()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('Buku berhasil diperbarui')
                            ->body("Perubahan pada \"{$updated['title']}\" telah disimpan.")
                            ->success()
                            ->send();
                    }),
                Action::make('delete_book')
                    ->label('Hapus')
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Buku?')
                    ->modalDescription(static fn (array $record): string => 'Buku "'.($record['title'] ?? '').'" akan dihapus permanen dari katalog.')
                    ->action(function (array $record): void {
                        $deleted = BooksCatalog::delete((string) ($record['slug'] ?? ''));
                        $this->flushCachedTableRecords();

                        Notification::make()
                            ->title($deleted ? 'Buku dihapus' : 'Buku tidak ditemukan')
                            ->{$deleted ? 'success' : 'danger'}()
                            ->send();
                    }),
            ])
            ->defaultPaginationPageOption(20)
            ->paginationPageOptions([10, 20, 50])
            ->searchable()
            ->searchPlaceholder('Cari judul, penulis, ISBN, atau kategori...')
            ->emptyStateHeading('Belum ada buku yang sesuai')
            ->emptyStateDescription('Coba ubah filter/kata kunci pencarian atau tambahkan buku baru.');
    }

    /**
     * @return list<Section>
     */
    protected function bookFormSchema(): array
    {
        return [
            Section::make('Identitas & Harga Buku')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Judul Buku')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('category')
                        ->label('Kategori')
                        ->default('Buku Ilmiah')
                        ->datalist(array_values(BooksCatalog::categoryOptions()))
                        ->maxLength(120),
                    TextInput::make('availability')
                        ->label('Ketersediaan')
                        ->placeholder('Contoh: Ready Stock / Pre-Order')
                        ->maxLength(120),
                    TextInput::make('price')
                        ->label('Harga')
                        ->placeholder('Contoh: 115000 atau Gratis')
                        ->maxLength(100),
                    TextInput::make('discount_price')
                        ->label('Harga Diskon (opsional)')
                        ->placeholder('Contoh: 95000')
                        ->maxLength(100),
                    TextInput::make('authors')
                        ->label('Penulis')
                        ->maxLength(1000)
                        ->columnSpanFull(),
                    TextInput::make('editor')
                        ->label('Editor')
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di halaman /book (Show)')
                        ->default(true)
                        ->columnSpanFull(),
                ]),
            Section::make('Spesifikasi & Prosiding')
                ->columns(2)
                ->collapsed()
                ->schema([
                    TextInput::make('isbn')->label('ISBN')->maxLength(120),
                    TextInput::make('issn')->label('ISSN')->maxLength(120),
                    TextInput::make('publisher')->label('Penerbit')->default('Denpasar Institute')->maxLength(255),
                    TextInput::make('organizer')->label('Lembaga Penyelenggara')->maxLength(255),
                    TextInput::make('size')->label('Ukuran')->placeholder('Contoh: 15,5 cm x 23 cm')->maxLength(120),
                    TextInput::make('pages')->label('Jumlah Halaman')->maxLength(60),
                    TextInput::make('published_at')->label('Bulan & Tahun Terbit')->placeholder('Contoh: Desember 2026')->maxLength(120)->columnSpanFull(),
                    TextInput::make('proceeding_title')->label('Judul Prosiding')->maxLength(255)->columnSpanFull(),
                    TextInput::make('seminar_title')->label('Judul Seminar / Konferensi')->maxLength(255),
                    TextInput::make('seminar_abbr')->label('Singkatan Seminar')->maxLength(120),
                ]),
            Section::make('Sampul, Daftar Isi & Sinopsis')
                ->columns(2)
                ->schema([
                    TextInput::make('cover_url')
                        ->label('URL Cover Depan')
                        ->placeholder('https://... atau /storage/books/...')
                        ->maxLength(2048),
                    FileUpload::make('cover_file')
                        ->label('Atau Unggah Cover Depan')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)
                        ->disk('public')
                        ->directory('books')
                        ->visibility('public')
                        ->helperText('Jika diunggah, akan menggantikan URL cover depan.'),
                    TextInput::make('cover_back_url')
                        ->label('URL Cover Belakang')
                        ->placeholder('https://... atau /storage/books/...')
                        ->maxLength(2048),
                    FileUpload::make('cover_back_file')
                        ->label('Atau Unggah Cover Belakang')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)
                        ->disk('public')
                        ->directory('books')
                        ->visibility('public'),
                    Textarea::make('synopsis')
                        ->label('Sinopsis / Deskripsi')
                        ->rows(5)
                        ->maxLength(20000)
                        ->columnSpanFull(),
                    Textarea::make('table_of_contents')
                        ->label('Daftar Isi (Teks)')
                        ->rows(4)
                        ->maxLength(20000)
                        ->columnSpanFull(),
                    FileUpload::make('table_of_contents_file')
                        ->label('Unggah File Daftar Isi (PDF/DOC/Gambar)')
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ])
                        ->maxSize(10240)
                        ->disk('public')
                        ->directory('books/toc')
                        ->visibility('public')
                        ->columnSpanFull(),
                ]),
            Section::make('Data Penjual / Pengaju (Opsional)')
                ->columns(2)
                ->collapsed()
                ->schema([
                    TextInput::make('seller_name')->label('Nama Penjual / Pengaju')->maxLength(255),
                    TextInput::make('seller_wa')->label('Nomor WhatsApp')->maxLength(60),
                    TextInput::make('seller_ktp')->label('Nomor KTP')->maxLength(60),
                    TextInput::make('seller_bank_name')->label('Nama Bank')->maxLength(120),
                    TextInput::make('seller_bank_account')->label('Nomor Rekening')->maxLength(120),
                    Textarea::make('seller_address')->label('Alamat')->rows(2)->maxLength(1000)->columnSpanFull(),
                ]),
        ];
    }
}
