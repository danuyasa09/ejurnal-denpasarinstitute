<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Partner;
use App\Models\PortalLink;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class BooksPageController extends Controller
{
    protected function loadBooksCatalog(): Collection
    {
        $catalogPath = database_path('data/ejournal_books.json');
        if (! is_file($catalogPath)) {
            return collect();
        }

        $decoded = json_decode((string) file_get_contents($catalogPath), true);
        if (! is_array($decoded)) {
            return collect();
        }

        return collect($decoded['books'] ?? [])
            ->filter(fn ($book) => ($book['is_published'] ?? true) !== false)
            ->values();
    }

    public function index(): View
    {
        $books = $this->loadBooksCatalog();
        $bookCategories = $books
            ->pluck('category')
            ->filter(fn ($cat) => is_string($cat) && trim($cat) !== '')
            ->unique()
            ->values();

        return view('welcome', [
            'settings' => SiteSetting::findOrFail(1),
            'categories' => Category::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'reputableJournals' => collect(),
            'formJournals' => collect(),
            'members' => collect(),
            'books' => $books,
            'bookCategories' => $bookCategories,
            'partners' => Partner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => PortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'bookPage' => true,
        ]);
    }

    public function show(string $slug): View
    {
        $books = $this->loadBooksCatalog();
        $book = $books->firstWhere('slug', $slug);

        abort_if(! $book, 404);

        $sameCategory = $books->filter(fn ($item) => ($item['slug'] ?? '') !== $slug
            && ($item['category'] ?? '') === ($book['category'] ?? ''));
        $others = $books->filter(fn ($item) => ($item['slug'] ?? '') !== $slug
            && ($item['category'] ?? '') !== ($book['category'] ?? ''));
        $relatedBooks = $sameCategory->concat($others)->take(4)->values();

        return view('welcome', [
            'settings' => SiteSetting::findOrFail(1),
            'categories' => Category::orderBy('sort_order')->orderBy('id')->get(),
            'journals' => collect(),
            'reputableJournals' => collect(),
            'formJournals' => collect(),
            'members' => collect(),
            'books' => collect(),
            'book' => $book,
            'relatedBooks' => $relatedBooks,
            'partners' => Partner::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'links' => PortalLink::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('placement'),
            'showHomePage' => false,
            'bookDetailPage' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('bookSubmission', [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'proceeding_title' => ['nullable', 'string', 'max:255'],
            'seminar_title' => ['nullable', 'string', 'max:255'],
            'seminar_abbr' => ['nullable', 'string', 'max:120'],
            'editor' => ['nullable', 'string', 'max:500'],
            'authors' => ['required', 'string', 'max:1000'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:120'],
            'issn' => ['nullable', 'string', 'max:120'],
            'size' => ['nullable', 'string', 'max:120'],
            'pages' => ['nullable', 'string', 'max:60'],
            'published_at' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:20000'],
            'price' => ['required', 'string', 'max:100'],
            'discount_price' => ['nullable', 'string', 'max:100'],
            'seller_name' => ['required', 'string', 'max:255'],
            'seller_wa' => ['required', 'string', 'max:60'],
            'seller_address' => ['nullable', 'string', 'max:1000'],
            'seller_ktp' => ['nullable', 'string', 'max:60'],
            'seller_bank_name' => ['nullable', 'string', 'max:120'],
            'seller_bank_account' => ['nullable', 'string', 'max:120'],
            'cover_front' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_back' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'table_of_contents_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
            'table_of_contents' => ['nullable', 'string', 'max:20000'],
        ]);

        $title = trim($validated['title']);
        $category = trim((string) ($validated['category'] ?? '')) ?: 'Buku Ilmiah';

        $priceInput = trim($validated['price']);
        $isFree = mb_strtolower($priceInput) === 'gratis' || $priceInput === '0';
        $priceNumeric = 0;
        if (! $isFree) {
            $clean = preg_replace('/,\s*(00|-)$/', '', $priceInput);
            $digits = preg_replace('/\D+/', '', (string) $clean);
            $priceNumeric = $digits !== '' ? (int) $digits : 0;
        }
        $priceFormatted = $isFree
            ? 'Gratis'
            : ($priceNumeric > 0 ? 'Rp ' . number_format($priceNumeric, 0, ',', '.') : $priceInput);

        $discountInput = trim((string) ($validated['discount_price'] ?? ''));
        $discountNumeric = 0;
        $discountFormatted = '';
        if ($discountInput !== '') {
            $cleanD = preg_replace('/,\s*(00|-)$/', '', $discountInput);
            $digitsD = preg_replace('/\D+/', '', (string) $cleanD);
            $discountNumeric = $digitsD !== '' ? (int) $digitsD : 0;
            $discountFormatted = $discountNumeric > 0
                ? 'Rp ' . number_format($discountNumeric, 0, ',', '.')
                : $discountInput;
        }

        $uploadDir = public_path('image/ejournal-books');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $slugBase = Str::slug(mb_substr($title, 0, 60)) ?: 'buku-' . time();
        $coverFrontUrl = '';
        if ($request->hasFile('cover_front')) {
            $f = $request->file('cover_front');
            $fname = $slugBase . '-front-' . time() . '.' . strtolower($f->getClientOriginalExtension() ?: 'jpg');
            $f->move($uploadDir, $fname);
            $coverFrontUrl = asset('image/ejournal-books/' . $fname);
        }

        $coverBackUrl = '';
        if ($request->hasFile('cover_back')) {
            $f = $request->file('cover_back');
            $fname = $slugBase . '-back-' . time() . '.' . strtolower($f->getClientOriginalExtension() ?: 'jpg');
            $f->move($uploadDir, $fname);
            $coverBackUrl = asset('image/ejournal-books/' . $fname);
        }

        $tocFileUrl = '';
        if ($request->hasFile('table_of_contents_file')) {
            $tocDir = public_path('files/ejournal-books');
            if (! is_dir($tocDir)) {
                mkdir($tocDir, 0755, true);
            }
            $f = $request->file('table_of_contents_file');
            $fname = $slugBase . '-daftar-isi-' . time() . '.' . strtolower($f->getClientOriginalExtension() ?: 'pdf');
            $f->move($tocDir, $fname);
            $tocFileUrl = asset('files/ejournal-books/' . $fname);
        }

        $specs = [];
        $addSpec = function (string $label, ?string $value) use (&$specs) {
            $v = trim((string) $value);
            if ($v !== '') {
                $specs[$label] = $v;
            }
        };

        $addSpec('Judul Prosiding', $validated['proceeding_title'] ?? null);
        $addSpec('Judul Seminar / Konferensi', $validated['seminar_title'] ?? null);
        $addSpec('Singkatan Seminar / Konferensi', $validated['seminar_abbr'] ?? null);
        $addSpec('Penulis', $validated['authors']);
        $addSpec('Editor', $validated['editor'] ?? null);
        $addSpec('Penerbit', trim((string) ($validated['publisher'] ?? '')) ?: 'Denpasar Institute');
        $addSpec('Lembaga Penyelenggara', $validated['organizer'] ?? null);
        $addSpec('Kategori', $category);
        $addSpec('ISBN', $validated['isbn'] ?? null);
        $addSpec('ISSN', $validated['issn'] ?? null);
        $addSpec('Ukuran', $validated['size'] ?? null);
        $addSpec('Jumlah Halaman', $validated['pages'] ?? null);
        $addSpec('Bulan & Tahun Terbit', $validated['published_at'] ?? null);

        $descRaw = trim($validated['description']);
        $synopsis = preg_match('/<[a-z][\s\S]*>/i', $descRaw)
            ? [$descRaw]
            : array_values(array_filter(array_map('trim', preg_split('/\R{1,}/u', $descRaw) ?: [])));

        $catalogPath = database_path('data/ejournal_books.json');
        $existingBooks = [];
        if (is_file($catalogPath)) {
            $decoded = json_decode((string) file_get_contents($catalogPath), true);
            if (is_array($decoded)) {
                $existingBooks = array_values($decoded['books'] ?? []);
            }
        }

        $existingSlugs = array_column($existingBooks, 'slug');
        $slug = $slugBase;
        $counter = 2;
        while (in_array($slug, $existingSlugs, true)) {
            $slug = $slugBase . '-' . $counter++;
        }

        $newBook = [
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'price' => $priceNumeric,
            'price_formatted' => $priceFormatted,
            'price_raw' => $priceFormatted,
            'discount_price' => $discountNumeric,
            'discount_price_formatted' => $discountFormatted,
            'cover_url' => $coverFrontUrl,
            'cover_back_url' => $coverBackUrl,
            'table_of_contents' => trim((string) ($validated['table_of_contents'] ?? '')),
            'table_of_contents_file' => $tocFileUrl,
            'authors' => trim($validated['authors']),
            'isbn' => trim((string) ($validated['isbn'] ?? '')),
            'specs' => $specs,
            'synopsis' => $synopsis,
            'seller' => [
                'name' => trim($validated['seller_name']),
                'whatsapp' => trim($validated['seller_wa']),
                'address' => trim((string) ($validated['seller_address'] ?? '')),
                'ktp' => trim((string) ($validated['seller_ktp'] ?? '')),
                'bank_name' => trim((string) ($validated['seller_bank_name'] ?? '')),
                'bank_account' => trim((string) ($validated['seller_bank_account'] ?? '')),
            ],
            'is_published' => false,
            'submitted_at' => now()->toIso8601String(),
        ];

        array_unshift($existingBooks, $newBook);

        if (! is_dir(dirname($catalogPath))) {
            mkdir(dirname($catalogPath), 0755, true);
        }
        file_put_contents($catalogPath, json_encode([
            'synced_at' => now()->toIso8601String(),
            'total' => count($existingBooks),
            'books' => $existingBooks,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return redirect()
            ->route('books.index')
            ->with('book_success', 'Pengajuan katalog buku "' . $title . '" berhasil dikirim dan sedang menunggu peninjauan admin sebelum ditayangkan.');
    }
}
