<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'hero_title',
        'hero_subtitle',
        'hero_note',
        'logo',
        'banner',
        'hero_slides',
        'email',
        'location',
        'footer_description',
        'footer_note',
        'submission_url',
        'member_url',
        'manager_url',
        'journal_shuffle_on_load',
        'journal_auto_shuffle',
        'journal_shuffle_interval_seconds',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'journal_shuffle_on_load' => false,
        'journal_auto_shuffle' => false,
        'journal_shuffle_interval_seconds' => 5,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hero_slides' => 'array',
            'journal_shuffle_on_load' => 'boolean',
            'journal_auto_shuffle' => 'boolean',
            'journal_shuffle_interval_seconds' => 'integer',
        ];
    }

    /**
     * Resolve a bounded auto-shuffle interval in seconds for the public catalog.
     */
    public function journalShuffleIntervalSeconds(): int
    {
        return max(2, min(120, (int) ($this->journal_shuffle_interval_seconds ?? 5)));
    }

    /**
     * Resolve hero background slider URLs with a safe fallback when custom slides are empty.
     *
     * @return list<string>
     */
    public function heroBackgroundUrls(): array
    {
        $slides = collect($this->hero_slides ?? [])
            ->filter(fn (mixed $path): bool => is_string($path) && $path !== '')
            ->map(fn (string $path): string => Storage::disk('public')->url($path))
            ->values()
            ->all();

        if ($slides !== []) {
            return $slides;
        }

        return [
            $this->banner ? Storage::disk('public')->url($this->banner) : asset('images/academic-banner.jpg'),
            asset('images/journal-dummy.jpg'),
        ];
    }
}
