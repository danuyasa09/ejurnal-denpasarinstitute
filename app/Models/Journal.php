<?php

namespace App\Models;

use App\Models\Concerns\HasIndexingLinks;
use Database\Factories\JournalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Journal extends Model
{
    /** @use HasFactory<JournalFactory> */
    use HasFactory;

    use HasIndexingLinks;

    /**
     * Ordered list of supported journal indexing platforms.
     *
     * @var array<string, string>
     */
    public const INDEXING_OPTIONS = [
        'garuda' => 'Garuda',
        'sinta' => 'SINTA',
        'scopus' => 'Scopus',
        'wos' => 'Web of Science',
        'copernicus' => 'Copernicus',
        'others' => 'Others',
    ];

    protected $fillable = ['category_id', 'code', 'title', 'description', 'issn', 'publisher', 'official_email', 'indexing_links', 'journal_url', 'cover', 'ojs_url', 'submission_url', 'is_reputable', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['indexing_links' => 'array', 'is_reputable' => 'boolean', 'is_published' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
