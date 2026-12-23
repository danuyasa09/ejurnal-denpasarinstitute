<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BooksCatalog
{
    /**
     * Common book category presets.
     *
     * @var list<string>
     */
    public const CATEGORY_PRESETS = [
        'Buku Teks',
        'Buku Referensi',
        'Buku Ilmiah',
        'Buku Ajar',
        'Monograf',
        'Book Chapter',
        'Prosiding',
        'Karya Umum',
    ];

    public static function path(): string
    {
        return database_path('data/ejournal_books.json');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function all(): array
    {
        $path = self::path();
        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded)) {
            return [];
        }

        return array_values(array_filter(
            $decoded['books'] ?? [],
            static fn (mixed $item): bool => is_array($item),
        ));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (self::all() as $book) {
            if (($book['slug'] ?? '') === $slug) {
                return $book;
            }
        }

        return null;
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        $fromCatalog = collect(self::all())
            ->pluck('category')
            ->filter(static fn (mixed $cat): bool => is_string($cat) && trim($cat) !== '')
            ->map(static fn (string $cat): string => trim($cat));

        return collect(self::CATEGORY_PRESETS)
            ->concat($fromCatalog)
            ->unique()
            ->sort()
            ->mapWithKeys(static fn (string $cat): array => [$cat => $cat])
            ->all();
    }

    /**
     * @return array{total: int, published: int, draft: int, categories: int}
     */
    public static function stats(): array
    {
        $books = collect(self::all());
        $categories = $books
            ->pluck('category')
            ->filter(static fn (mixed $cat): bool => is_string($cat) && trim($cat) !== '')
            ->unique()
            ->count();

        $published = $books->filter(static fn (array $book): bool => ($book['is_published'] ?? true) !== false)->count();

        return [
            'total' => $books->count(),
            'published' => $published,
            'draft' => $books->count() - $published,
            'categories' => $categories,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $books
     */
    public static function write(array $books): void
    {
        $path = self::path();
        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($path, json_encode([
            'synced_at' => now()->toIso8601String(),
            'total' => count($books),
            'books' => array_values($books),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Map a catalog record into flat form field values for editing.
     *
     * @param  array<string, mixed>  $book
     * @return array<string, mixed>
     */
    public static function toFormData(array $book): array
    {
        $specs = is_array($book['specs'] ?? null) ? $book['specs'] : [];
        $seller = is_array($book['seller'] ?? null) ? $book['seller'] : [];
        $synopsisRaw = $book['synopsis'] ?? [];
        $synopsis = is_array($synopsisRaw)
            ? implode("\n\n", array_filter(array_map('strval', $synopsisRaw)))
            : (string) $synopsisRaw;

        $priceFormatted = (string) ($book['price_formatted'] ?? '');
        $priceValue = $priceFormatted === 'Gratis'
            ? 'Gratis'
            : ((int) ($book['price'] ?? 0) > 0 ? (string) $book['price'] : $priceFormatted);

        $discountValue = (int) ($book['discount_price'] ?? 0) > 0
            ? (string) $book['discount_price']
            : (string) ($book['discount_price_formatted'] ?? '');

        return [
            'title' => (string) ($book['title'] ?? ''),
            'category' => (string) ($book['category'] ?? 'Buku Ilmiah'),
            'proceeding_title' => (string) ($specs['Judul Prosiding'] ?? ''),
            'seminar_title' => (string) ($specs['Judul Seminar / Konferensi'] ?? ''),
            'seminar_abbr' => (string) ($specs['Singkatan Seminar / Konferensi'] ?? ''),
            'price' => $priceValue,
            'discount_price' => $discountValue,
            'authors' => (string) ($book['authors'] ?? ($specs['Penulis'] ?? '')),
            'editor' => (string) ($specs['Editor'] ?? ''),
            'isbn' => (string) ($book['isbn'] ?? ($specs['ISBN'] ?? '')),
            'issn' => (string) ($specs['ISSN'] ?? ''),
            'publisher' => (string) ($specs['Penerbit'] ?? 'Denpasar Institute'),
            'organizer' => (string) ($specs['Lembaga Penyelenggara'] ?? ''),
            'size' => (string) ($specs['Ukuran'] ?? ''),
            'pages' => (string) ($specs['Jumlah Halaman'] ?? ''),
            'published_at' => (string) ($specs['Bulan & Tahun Terbit'] ?? ''),
            'availability' => (string) ($specs['Ketersediaan'] ?? ''),
            'cover_url' => (string) ($book['cover_url'] ?? ''),
            'cover_file' => null,
            'cover_back_url' => (string) ($book['cover_back_url'] ?? ''),
            'cover_back_file' => null,
            'table_of_contents' => (string) ($book['table_of_contents'] ?? ''),
            'table_of_contents_file' => null,
            'synopsis' => $synopsis,
            'seller_name' => (string) ($seller['name'] ?? ''),
            'seller_wa' => (string) ($seller['whatsapp'] ?? ''),
            'seller_address' => (string) ($seller['address'] ?? ''),
            'seller_ktp' => (string) ($seller['ktp'] ?? ''),
            'seller_bank_name' => (string) ($seller['bank_name'] ?? ''),
            'seller_bank_account' => (string) ($seller['bank_account'] ?? ''),
            'is_published' => ($book['is_published'] ?? true) !== false,
        ];
    }

    /**
     * Build a normalized catalog entry from Filament form state.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>|null  $existing
     * @return array<string, mixed>
     */
    public static function buildPayload(array $data, ?array $existing = null): array
    {
        $title = trim((string) ($data['title'] ?? ''));
        $category = trim((string) ($data['category'] ?? '')) ?: 'Buku Ilmiah';

        $priceInput = trim((string) ($data['price'] ?? ''));
        $isFree = mb_strtolower($priceInput) === 'gratis' || $priceInput === '0';
        $price = 0;
        if (! $isFree && $priceInput !== '') {
            $clean = preg_replace('/,\s*(00|-)$/', '', $priceInput);
            $digits = preg_replace('/\D+/', '', (string) $clean);
            $price = $digits !== '' ? (int) $digits : 0;
        }
        $priceFormatted = $isFree
            ? 'Gratis'
            : ($price > 0 ? 'Rp '.number_format($price, 0, ',', '.') : ($priceInput !== '' ? $priceInput : 'Hubungi Kami'));

        $discountInput = trim((string) ($data['discount_price'] ?? ''));
        $discountPrice = 0;
        $discountFormatted = '';
        if ($discountInput !== '') {
            $cleanDiscount = preg_replace('/,\s*(00|-)$/', '', $discountInput);
            $digitsDiscount = preg_replace('/\D+/', '', (string) $cleanDiscount);
            $discountPrice = $digitsDiscount !== '' ? (int) $digitsDiscount : 0;
            $discountFormatted = $discountPrice > 0
                ? 'Rp '.number_format($discountPrice, 0, ',', '.')
                : $discountInput;
        }

        $coverUrl = trim((string) ($data['cover_url'] ?? ($existing['cover_url'] ?? '')));
        if (filled($data['cover_file'] ?? null) && is_string($data['cover_file'])) {
            $coverUrl = Storage::disk('public')->url($data['cover_file']);
        }

        $coverBackUrl = trim((string) ($data['cover_back_url'] ?? ($existing['cover_back_url'] ?? '')));
        if (filled($data['cover_back_file'] ?? null) && is_string($data['cover_back_file'])) {
            $coverBackUrl = Storage::disk('public')->url($data['cover_back_file']);
        }

        $tocFileUrl = (string) ($existing['table_of_contents_file'] ?? '');
        if (filled($data['table_of_contents_file'] ?? null) && is_string($data['table_of_contents_file'])) {
            $tocFileUrl = Storage::disk('public')->url($data['table_of_contents_file']);
        }

        $specs = is_array($existing['specs'] ?? null) ? $existing['specs'] : [];
        $setSpec = static function (string $key, ?string $value) use (&$specs): void {
            $clean = trim((string) $value);
            if ($clean !== '') {
                $specs[$key] = $clean;
            } else {
                unset($specs[$key]);
            }
        };

        $setSpec('Judul Prosiding', $data['proceeding_title'] ?? null);
        $setSpec('Judul Seminar / Konferensi', $data['seminar_title'] ?? null);
        $setSpec('Singkatan Seminar / Konferensi', $data['seminar_abbr'] ?? null);
        $setSpec('Penulis', $data['authors'] ?? null);
        $setSpec('Editor', $data['editor'] ?? null);
        $setSpec('Penerbit', trim((string) ($data['publisher'] ?? '')) ?: 'Denpasar Institute');
        $setSpec('Lembaga Penyelenggara', $data['organizer'] ?? null);
        $setSpec('Kategori', $category);
        $setSpec('ISBN', $data['isbn'] ?? null);
        $setSpec('ISSN', $data['issn'] ?? null);
        $setSpec('Ukuran', $data['size'] ?? null);
        $setSpec('Jumlah Halaman', $data['pages'] ?? null);
        $setSpec('Bulan & Tahun Terbit', $data['published_at'] ?? null);
        $setSpec('Ketersediaan', $data['availability'] ?? null);

        $synopsisRaw = trim((string) ($data['synopsis'] ?? ''));
        if ($synopsisRaw === '') {
            $synopsis = [];
        } elseif (preg_match('/<[a-z][\s\S]*>/i', $synopsisRaw)) {
            $synopsis = [$synopsisRaw];
        } else {
            $synopsis = array_values(array_filter(array_map('trim', preg_split('/\R{1,}/u', $synopsisRaw) ?: [])));
        }

        $existingSeller = is_array($existing['seller'] ?? null) ? $existing['seller'] : [];
        $seller = [
            'name' => trim((string) ($data['seller_name'] ?? ($existingSeller['name'] ?? ''))),
            'whatsapp' => trim((string) ($data['seller_wa'] ?? ($existingSeller['whatsapp'] ?? ''))),
            'address' => trim((string) ($data['seller_address'] ?? ($existingSeller['address'] ?? ''))),
            'ktp' => trim((string) ($data['seller_ktp'] ?? ($existingSeller['ktp'] ?? ''))),
            'bank_name' => trim((string) ($data['seller_bank_name'] ?? ($existingSeller['bank_name'] ?? ''))),
            'bank_account' => trim((string) ($data['seller_bank_account'] ?? ($existingSeller['bank_account'] ?? ''))),
        ];

        $payload = [
            'title' => $title,
            'category' => $category,
            'price' => $price,
            'price_formatted' => $priceFormatted,
            'price_raw' => $priceFormatted,
            'discount_price' => $discountPrice,
            'discount_price_formatted' => $discountFormatted,
            'cover_url' => $coverUrl,
            'cover_back_url' => $coverBackUrl,
            'table_of_contents' => trim((string) ($data['table_of_contents'] ?? ($existing['table_of_contents'] ?? ''))),
            'table_of_contents_file' => $tocFileUrl,
            'authors' => trim((string) ($data['authors'] ?? '')),
            'isbn' => trim((string) ($data['isbn'] ?? '')),
            'specs' => $specs,
            'synopsis' => $synopsis,
            'seller' => $seller,
            'is_published' => (bool) ($data['is_published'] ?? true),
        ];

        if ($existing !== null) {
            $payload['slug'] = (string) ($existing['slug'] ?? '');
            if (isset($existing['detail_url'])) {
                $payload['detail_url'] = $existing['detail_url'];
            }
            if (isset($existing['submitted_at'])) {
                $payload['submitted_at'] = $existing['submitted_at'];
            }
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function create(array $data): array
    {
        $books = self::all();
        $payload = self::buildPayload($data);

        $baseSlug = Str::slug(mb_substr($payload['title'], 0, 80)) ?: 'buku-'.time();
        $slug = $baseSlug;
        $existingSlugs = array_column($books, 'slug');
        $counter = 2;
        while (in_array($slug, $existingSlugs, true)) {
            $slug = $baseSlug.'-'.$counter++;
        }

        $payload['slug'] = $slug;
        array_unshift($books, $payload);
        self::write($books);

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    public static function update(string $slug, array $data): ?array
    {
        $books = self::all();

        foreach ($books as $index => $existing) {
            if (($existing['slug'] ?? '') !== $slug) {
                continue;
            }

            $payload = self::buildPayload($data, $existing);
            $books[$index] = $payload;
            self::write($books);

            return $payload;
        }

        return null;
    }

    public static function togglePublish(string $slug, ?bool $state = null): ?bool
    {
        $books = self::all();

        foreach ($books as $index => $book) {
            if (($book['slug'] ?? '') !== $slug) {
                continue;
            }

            $current = ($book['is_published'] ?? true) !== false;
            $next = $state ?? ! $current;
            $books[$index]['is_published'] = $next;
            self::write($books);

            return $next;
        }

        return null;
    }

    public static function delete(string $slug): bool
    {
        $books = self::all();
        $filtered = array_values(array_filter(
            $books,
            static fn (array $book): bool => ($book['slug'] ?? '') !== $slug,
        ));

        if (count($filtered) === count($books)) {
            return false;
        }

        self::write($filtered);

        return true;
    }
}
