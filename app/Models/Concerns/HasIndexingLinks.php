<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasIndexingLinks
{
    /**
     * Ordered list of default indexing platforms.
     *
     * @return array<string, string>
     */
    public static function defaultIndexingOptions(): array
    {
        return [
            'garuda' => 'Garuda',
            'sinta' => 'SINTA',
            'scopus' => 'Scopus',
            'wos' => 'Web of Science',
            'copernicus' => 'Copernicus',
            'others' => 'Others',
        ];
    }

    /**
     * Normalize an indexer label to its canonical storage key when it matches a built-in option.
     */
    public static function normalizeIndexingKey(string $label): string
    {
        $trimmed = trim($label);
        $needle = mb_strtolower($trimmed);

        foreach (self::defaultIndexingOptions() as $key => $optionLabel) {
            if ($needle === $key || $needle === mb_strtolower($optionLabel)) {
                return $key;
            }
        }

        return $trimmed;
    }

    /**
     * Resolve the slug/key used by frontend filter chips and card data attributes.
     */
    public static function indexingFilterKey(string $storageKey): string
    {
        if (array_key_exists($storageKey, self::defaultIndexingOptions())) {
            return $storageKey;
        }

        $slug = Str::slug($storageKey);

        return $slug !== '' ? $slug : 'idx-'.substr(md5(mb_strtolower($storageKey)), 0, 8);
    }

    /**
     * Ordered list of filled indexing link entries for this model.
     *
     * @return list<array{storage_key: string, key: string, label: string, url: string}>
     */
    public function indexingEntries(): array
    {
        return self::entriesFromIndexingLinks($this->indexing_links);
    }

    /**
     * Normalize a stored indexing_links map into ordered entries.
     *
     * @param  array<string, mixed>|null  $indexingLinks
     * @return list<array{storage_key: string, key: string, label: string, url: string}>
     */
    public static function entriesFromIndexingLinks(?array $indexingLinks): array
    {
        $links = $indexingLinks ?? [];
        $entries = [];
        $defaults = self::defaultIndexingOptions();

        foreach ($defaults as $key => $label) {
            $url = $links[$key] ?? null;

            if (filled($url)) {
                $entries[] = [
                    'storage_key' => $key,
                    'key' => $key,
                    'label' => $label,
                    'url' => (string) $url,
                ];
            }
        }

        foreach ($links as $storageKey => $url) {
            if (! is_string($storageKey) || array_key_exists($storageKey, $defaults) || blank($url)) {
                continue;
            }

            $entries[] = [
                'storage_key' => $storageKey,
                'key' => self::indexingFilterKey($storageKey),
                'label' => $storageKey,
                'url' => (string) $url,
            ];
        }

        return $entries;
    }

    /**
     * Convert stored indexing_links into repeater row items for Filament forms.
     *
     * @param  array<string, mixed>|null  $indexingLinks
     * @return list<array{label: string, url: string}>
     */
    public static function indexingLinksToRepeaterItems(?array $indexingLinks): array
    {
        return array_map(
            static fn (array $entry): array => [
                'label' => $entry['label'],
                'url' => $entry['url'],
            ],
            self::entriesFromIndexingLinks($indexingLinks),
        );
    }

    /**
     * Convert Filament repeater row items back into the stored indexing_links map.
     *
     * @param  array<int|string, mixed>|null  $items
     * @return array<string, string>|null
     */
    public static function repeaterItemsToIndexingLinks(?array $items): ?array
    {
        $links = [];

        foreach ($items ?? [] as $item) {
            if (! is_array($item)) {
                continue;
            }

            $label = trim((string) ($item['label'] ?? ''));
            $url = trim((string) ($item['url'] ?? ''));

            if ($label === '' || $url === '') {
                continue;
            }

            $links[self::normalizeIndexingKey($label)] = $url;
        }

        return $links !== [] ? $links : null;
    }

    /**
     * Build ordered indexing filter options combining built-in and custom indexers across records.
     *
     * @param  iterable<int, self>  $records
     * @return array<string, string>
     */
    public static function indexingFilterOptions(iterable $records): array
    {
        $options = self::defaultIndexingOptions();

        foreach ($records as $record) {
            foreach ($record->indexingEntries() as $entry) {
                if (! array_key_exists($entry['key'], $options)) {
                    $options[$entry['key']] = $entry['label'];
                }
            }
        }

        return $options;
    }
}
