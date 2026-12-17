@props(['proceeding'])
@php
    $proceedingIndexLinks = collect($proceeding->indexingEntries());
    $hasDetails = filled($proceeding->organizer)
        || filled($proceeding->isbn_issn)
        || filled($proceeding->publisher)
        || filled($proceeding->event_date)
        || filled($proceeding->location)
        || filled($proceeding->detail_url);
@endphp
<article class="journal-card proceeding-card" data-category="{{ $proceeding->category?->name }}" data-indexers="{{ $proceedingIndexLinks->pluck('key')->implode(' ') }}" data-title="{{ $proceeding->title }} {{ $proceeding->code }} {{ $proceeding->isbn_issn }} {{ $proceeding->publisher }} {{ $proceeding->organizer }} {{ $proceeding->event_date }} {{ $proceeding->location }}">
    <div class="journal-top">
        <img src="{{ $proceeding->cover ? Storage::disk('public')->url($proceeding->cover) : asset('images/journal-dummy.jpg') }}" alt="Sampul {{ $proceeding->title }}" class="journal-cover" loading="lazy">
        <div class="journal-info">
            <div class="journal-meta">
                <span>{{ $proceeding->code }}</span>
                @if ($proceeding->isbn_issn)
                    <small>e-ISBN: {{ $proceeding->isbn_issn }}</small>
                @else
                    <small>{{ $proceeding->event_date ?: 'Prosiding' }}</small>
                @endif
            </div>
            <h2 class="proceeding-title">{{ $proceeding->title }}</h2>
            @if ($proceeding->publisher)
                <p class="proceeding-publisher"><strong>Publisher:</strong> {{ $proceeding->publisher }}</p>
            @endif
            <p class="proceeding-description">{{ $proceeding->description }}</p>
        </div>
    </div>
    @if ($hasDetails)
        <dl class="proceeding-details" hidden>
            @if ($proceeding->organizer)
                <dt data-detail-key="conference">Penyelenggara</dt>
                <dd>{{ $proceeding->organizer }}</dd>
            @endif
            @if ($proceeding->isbn_issn)
                <dt data-detail-key="isbn">e-ISBN</dt>
                <dd>{{ $proceeding->isbn_issn }}</dd>
            @endif
            @if ($proceeding->publisher)
                <dt data-detail-key="publisher">Publisher</dt>
                <dd>{{ $proceeding->publisher }}</dd>
            @endif
            @if ($proceeding->event_date)
                <dt data-detail-key="date">Tanggal</dt>
                <dd>{{ $proceeding->event_date }}</dd>
            @endif
            @if ($proceeding->location)
                <dt data-detail-key="location">Lokasi</dt>
                <dd>{{ $proceeding->location }}</dd>
            @endif
            @if ($proceeding->detail_url)
                <dt data-detail-key="info">Tautan</dt>
                <dd><a href="{{ $proceeding->detail_url }}" target="_blank" rel="noopener noreferrer">Halaman Info Konferensi</a></dd>
            @endif
        </dl>
    @endif
    @if ($proceedingIndexLinks->isNotEmpty())
        <div class="journal-index-links" aria-label="Link pengindeks">
            @foreach ($proceedingIndexLinks as $entry)
                <a href="{{ $entry['url'] }}" target="_blank" rel="noopener noreferrer">{{ $entry['label'] }}</a>
            @endforeach
        </div>
    @endif
    <div class="journal-actions">
        <button type="button" class="outline-button" data-proceeding-toggle aria-expanded="false">Selengkapnya</button>
        @if ($proceeding->proceeding_url)
            <a class="solid-button" href="{{ $proceeding->proceeding_url }}" target="_blank" rel="noopener noreferrer">Prosiding Jurnal</a>
        @else
            <button class="solid-button" data-notice="Tautan prosiding jurnal untuk {{ $proceeding->code }} belum ditambahkan.">Prosiding Jurnal</button>
        @endif
    </div>
</article>
