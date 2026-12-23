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
     * Determine whether this link targets the dedicated Proceedings page.
     */
    public function isProceedingLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));

        return in_array($normalizedLabel, ['prosiding', 'prosiding jurnal', 'proceedings', 'croshiding', 'crashiding'], true)
            || in_array($this->url, ['#prosiding', '#croshiding', '/prosiding'], true);
    }

    /**
     * Determine whether this link targets the dedicated Book Catalog page.
     */
    public function isBookLink(): bool
    {
        $normalizedLabel = mb_strtolower(trim($this->label));
        $normalizedUrl = rtrim(mb_strtolower(trim($this->url)), '/');

        return in_array($normalizedLabel, ['book', 'books', 'buku', 'katalog buku'], true)
            || in_array($normalizedUrl, ['/book', '/ejournal/book', 'https://penerbityaguwipa.com/catalog', 'http://penerbityaguwipa.com/catalog'], true);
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
    public function resolveNavigationUrl(bool $isSubPage = false): string
    {
        if ($this->isReputableLink()) {
            return route('reputable-journals.index');
        }

        if ($this->isProceedingLink()) {
            return route('proceedings.index');
        }

        if ($this->isBookLink()) {
            return route('books.index');
        }

        if ($isSubPage && str_starts_with($this->url, '#')) {
            return match ($this->url) {
                '#beranda' => route('home'),
                '#kontak' => '#kontak',
                default => route('home').$this->url,
            };
        }

        return $this->url;
    }
}
