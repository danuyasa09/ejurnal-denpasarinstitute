<?php

namespace App\Models;

use App\Models\Concerns\HasIndexingLinks;
use Database\Factories\ProceedingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proceeding extends Model
{
    /** @use HasFactory<ProceedingFactory> */
    use HasFactory;

    use HasIndexingLinks;

    protected $fillable = [
        'category_id',
        'code',
        'title',
        'description',
        'isbn_issn',
        'organizer',
        'event_date',
        'location',
        'publisher',
        'indexing_links',
        'detail_url',
        'proceeding_url',
        'cover',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'indexing_links' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
