@props(['journal', 'isReputablePage' => false])
@php
    $indexOrder = $isReputablePage
        ? ['scopus' => 'Scopus', 'wos' => 'Web of Science', 'sinta' => 'SINTA', 'google_scholar' => 'Google Scholar', 'garuda' => 'Garuda']
        : ['sinta' => 'SINTA', 'google_scholar' => 'Google Scholar', 'garuda' => 'Garuda', 'scopus' => 'Scopus', 'wos' => 'Web of Science'];
    $journalIndexLinks = collect($indexOrder)
        ->filter(fn (string $label, string $key): bool => filled($journal->indexing_links[$key] ?? null))
        ->take(3);
@endphp
<article class="journal-card" data-category="{{ $journal->category?->name }}" data-title="{{ $journal->title }} {{ $journal->code }} {{ $journal->issn }}">
    <img src="{{ $journal->cover ? Storage::disk('public')->url($journal->cover) : asset('images/journal-dummy.jpg') }}" alt="Sampul {{ $journal->title }}" class="journal-cover" loading="lazy">
    <div class="journal-info">
        <div class="journal-meta">
            <span>{{ $journal->code }}</span>
            <small>{{ $journal->issn ?: 'OJS Portal' }}</small>
        </div>
        <h2>{{ $journal->title }}</h2>
        <p>{{ $journal->description }}</p>
        @if ($journalIndexLinks->isNotEmpty())
            <div class="journal-index-links" aria-label="Link pengindeks">
                @foreach ($journalIndexLinks as $key => $label)
                    <a href="{{ $journal->indexing_links[$key] }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>
                @endforeach
            </div>
        @endif
        <div class="journal-actions">
            @if ($isReputablePage && $journal->journal_url)
                <a class="outline-button" href="{{ $journal->journal_url }}" target="_blank" rel="noopener noreferrer">Selengkapnya</a>
            @else
                <button class="outline-button" data-detail-title="{{ $journal->title }}" data-detail-description="{{ $journal->description }}" data-detail-category="{{ $journal->category?->name }}">Selengkapnya</button>
            @endif
            @if ($journal->ojs_url)
                <a class="solid-button" href="{{ $journal->ojs_url }}" target="_blank" rel="noopener noreferrer">Kunjungi</a>
            @else
                <button class="solid-button" data-notice="Alamat {{ $isReputablePage ? 'current journal' : 'OJS' }} untuk {{ $journal->code }} belum ditambahkan.">Kunjungi</button>
            @endif
        </div>
    </div>
</article>
