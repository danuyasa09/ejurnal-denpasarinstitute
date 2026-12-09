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
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hero_slides' => 'array',
        ];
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
