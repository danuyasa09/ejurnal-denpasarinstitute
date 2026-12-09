<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalLink extends Model
{
    protected $fillable = ['label', 'url', 'placement', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    /**
     * Determine whether this link targets the dedicated Reputable Journal page.
     */
    public function isReputableLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));

        return in_array($normalizedLabel, ['reputable journal', 'reputable jurnal'], true)
            || $this->url === '#reputable-journal';
    }

    /**
     * Determine whether this link targets the journal management team section.
     */
    public function isManagementLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));

        return in_array($normalizedLabel, ['jurnal manajemen', 'manajemen'], true)
            || $this->url === '#pengelola';
    }

    /**
     * Resolve the destination URL for header and footer navigation links.
     */
    public function resolveNavigationUrl(bool $isReputablePage = false): string
    {
        if ($this->isReputableLink()) {
            return route('reputable-journals.index');
        }

        if ($isReputablePage && str_starts_with($this->url, '#')) {
            return match ($this->url) {
                '#beranda' => route('home'),
                '#kontak' => '#kontak',
                default => route('home').$this->url,
            };
        }

        return $this->url;
    }
}
