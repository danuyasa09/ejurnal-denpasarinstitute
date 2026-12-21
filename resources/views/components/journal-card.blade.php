@props(['journal', 'isReputablePage' => false])
@php
    $journalIndexLinks = collect($journal->indexingEntries());
    $submitUrl = $journal->submission_url ?: $journal->journal_url ?: $journal->ojs_url;
@endphp
<article class="journal-card" data-category="{{ $journal->category?->name }}" data-indexers="{{ $journalIndexLinks->pluck('key')->implode(' ') }}" data-title="{{ $journal->title }} {{ $journal->code }} {{ $journal->issn }}">
    <div class="journal-top">
        <img src="{{ $journal->cover ? Storage::disk('public')->url($journal->cover) : asset('images/journal-dummy.jpg') }}" alt="Sampul {{ $journal->title }}" class="journal-cover" loading="lazy">
        <div class="journal-info">
            <div class="journal-meta">
                <span>{{ $journal->code }}</span>
                <small>{{ $journal->issn ?: 'OJS Portal' }}</small>
            </div>
            <h2>{{ $journal->title }}</h2>
            <p>{{ $journal->description }}</p>
        </div>
    </div>
    @if ($journalIndexLinks->isNotEmpty())
        <div class="journal-index-links" aria-label="Link pengindeks">
            @foreach ($journalIndexLinks as $entry)
                <a href="{{ $entry['url'] }}" target="_blank" rel="noopener noreferrer">{{ $entry['label'] }}</a>
            @endforeach
        </div>
    @endif
    <div class="journal-actions">
        @if ($journal->journal_url)
            <a class="outline-button" href="{{ $journal->journal_url }}" target="_blank" rel="noopener noreferrer">Link Jurnal</a>
        @else
            <button class="outline-button" data-detail-title="{{ $journal->title }}" data-detail-description="{{ $journal->description }}" data-detail-category="{{ $journal->category?->name }}">Link Jurnal</button>
        @endif
        @if ($journal->ojs_url)
            <a class="solid-button" href="{{ $journal->ojs_url }}" target="_blank" rel="noopener noreferrer">Current Jurnal</a>
        @else
            <button class="solid-button" data-notice="Alamat {{ $isReputablePage ? 'current journal' : 'OJS' }} untuk {{ $journal->code }} belum ditambahkan.">Current Jurnal</button>
        @endif
        @if ($submitUrl)
            <a class="submit-button" href="{{ $submitUrl }}" target="_blank" rel="noopener noreferrer">Submit Jurnal</a>
        @else
            <button type="button" class="submit-button" data-notice="Tautan submit jurnal untuk {{ $journal->code }} belum ditambahkan.">Submit Jurnal</button>
        @endif
    </div>
</article>
